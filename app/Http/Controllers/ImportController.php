<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ImportController extends Controller
{
    private const COLUMNS = [
        'name', 'category', 'brand', 'serial_number', 'location', 'purchase_date', 'purchase_price',
        'useful_life_years', 'salvage_value', 'warranty_end', 'service_interval_days', 'vendor',
    ];

    private const PREFIX = ['AC' => 'AC', 'Computer' => 'PC', 'Printer' => 'PR', 'Vehicle' => 'VH'];
    private const MAX_ROWS = 1000;

    public function index()
    {
        return view('import', ['report' => session('import_report')]);
    }

    public function template()
    {
        return response()->streamDownload(function () {
            $o = fopen('php://output', 'w');
            fwrite($o, "\xEF\xBB\xBF");
            fputcsv($o, self::COLUMNS, ',', '"', '');
            fputcsv($o, ['Dell Laptop', 'Computer', 'Dell', 'SN-1001', 'Accounts', '2024-03-15', '65000', '4', '5000', '2027-03-15', '180', ''], ',', '"', '');
            fputcsv($o, ['Split AC 1.5 Ton', 'AC', 'Gree', 'SN-2002', 'Room 201', '2023-06-01', '85000', '5', '5000', '2026-06-01', '90', ''], ',', '"', '');
            fclose($o);
        }, 'asset-import-template.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function store(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:csv,txt|max:2048',
            'mode' => 'required|in:check,import',
        ]);

        $parsed = $this->parse($request->file('file')->getRealPath());

        if (is_string($parsed)) {
            return back()->withErrors(['file' => $parsed]);
        }

        [$report, $valid] = $this->validateRows($parsed);

        $report['mode'] = $request->input('mode');
        $report['created'] = 0;

        if ($request->input('mode') === 'import' && $valid) {
            $report['created'] = $this->createAssets($valid);
        }

        // Session e shudhu prothom 300 row rakhi
        $report['rows'] = array_slice($report['rows'], 0, 300);

        $back = back()->with('import_report', $report);

        if ($request->input('mode') === 'import') {
            $back->with('ok', $report['created'] . ' asset(s) imported. ' . $report['invalid'] . ' row(s) skipped.');
        }

        return $back;
    }

    /** @return array|string rows, or an error message */
    private function parse(string $path)
    {
        $h = fopen($path, 'r');
        if (! $h) {
            return 'Could not read the file.';
        }

        $first = fgetcsv($h, 0, ',', '"', '');
        if ($first === false || $first === [null]) {
            fclose($h);

            return 'The file is empty.';
        }

        $first[0] = preg_replace('/^\xEF\xBB\xBF/', '', (string) $first[0]); // BOM bad
        $header = array_map(fn ($c) => strtolower(trim((string) $c)), $first);

        $missing = array_diff(['name', 'category'], $header);
        if ($missing) {
            fclose($h);

            return 'Missing required column(s): ' . implode(', ', $missing) . '. Please use the template.';
        }

        $rows = [];
        $line = 1;
        while (($r = fgetcsv($h, 0, ',', '"', '')) !== false) {
            $line++;
            if ($r === [null] || count(array_filter($r, fn ($c) => trim((string) $c) !== '')) === 0) {
                continue; // faka line
            }
            if (count($rows) >= self::MAX_ROWS) {
                fclose($h);

                return 'Too many rows. Maximum is ' . self::MAX_ROWS . ' rows per file.';
            }

            $assoc = [];
            foreach ($header as $i => $col) {
                if ($col !== '') {
                    $assoc[$col] = isset($r[$i]) ? trim((string) $r[$i]) : '';
                }
            }
            $rows[] = ['line' => $line, 'data' => $assoc];
        }
        fclose($h);

        return $rows ?: 'No data rows found in the file.';
    }

    private function validateRows(array $rows): array
    {
        $catMap = collect(array_keys(self::PREFIX))->mapWithKeys(fn ($c) => [mb_strtolower($c) => $c])->all();
        $vendorMap = Vendor::get()->mapWithKeys(fn ($v) => [mb_strtolower($v->name) => $v->id])->all();
        $existingSerials = Asset::whereNotNull('serial_number')->pluck('serial_number')
            ->mapWithKeys(fn ($s) => [mb_strtolower($s) => true])->all();
        $seen = [];

        $report = ['total' => count($rows), 'valid' => 0, 'invalid' => 0, 'rows' => []];
        $valid = [];

        foreach ($rows as $row) {
            $d = $row['data'];
            $errors = [];

            $name = $d['name'] ?? '';
            if ($name === '') {
                $errors[] = 'Name is required';
            } elseif (mb_strlen($name) > 60) {
                $errors[] = 'Name is longer than 60 characters';
            }

            $category = $catMap[mb_strtolower($d['category'] ?? '')] ?? null;
            if (! $category) {
                $errors[] = 'Category must be AC, Computer, Printer or Vehicle';
            }

            foreach (['brand' => 50, 'serial_number' => 80, 'location' => 100] as $f => $max) {
                if (mb_strlen($d[$f] ?? '') > $max) {
                    $errors[] = ucfirst(str_replace('_', ' ', $f)) . " is longer than {$max} characters";
                }
            }

            $serial = ($d['serial_number'] ?? '') !== '' ? mb_strtolower($d['serial_number']) : null;
            if ($serial) {
                if (isset($existingSerials[$serial])) {
                    $errors[] = 'Serial number already exists in the system';
                } elseif (isset($seen[$serial])) {
                    $errors[] = 'Duplicate serial number (same as line ' . $seen[$serial] . ')';
                } else {
                    $seen[$serial] = $row['line'];
                }
            }

            $purchaseDate = $this->date($d['purchase_date'] ?? '', 'Purchase date', true, $errors);
            $warrantyEnd = $this->date($d['warranty_end'] ?? '', 'Warranty end', false, $errors);
            $price = $this->number($d, 'purchase_price', 'Purchase price', 0, 999999999, false, $errors);
            $life = $this->number($d, 'useful_life_years', 'Useful life', 1, 50, true, $errors);
            $salvage = $this->number($d, 'salvage_value', 'Salvage value', 0, 999999999, false, $errors);
            $interval = $this->number($d, 'service_interval_days', 'Service interval', 1, 3650, true, $errors);

            if ($price !== null && $salvage !== null && $salvage > $price) {
                $errors[] = 'Salvage value cannot be higher than the purchase price';
            }

            $vendorId = null;
            if (($d['vendor'] ?? '') !== '') {
                $vendorId = $vendorMap[mb_strtolower($d['vendor'])] ?? null;
                if (! $vendorId) {
                    $errors[] = 'Vendor "' . $d['vendor'] . '" not found. Add it on the Vendors page first';
                }
            }

            if ($errors) {
                $report['invalid']++;
            } else {
                $report['valid']++;
                $valid[] = [
                    'name' => $name,
                    'category' => $category,
                    'brand' => ($d['brand'] ?? '') ?: null,
                    'serial_number' => ($d['serial_number'] ?? '') ?: null,
                    'location' => ($d['location'] ?? '') ?: null,
                    'purchase_date' => $purchaseDate,
                    'purchase_price' => $price,
                    'useful_life_years' => $life,
                    'salvage_value' => $salvage ?? 0,
                    'warranty_end' => $warrantyEnd,
                    'service_interval_days' => $interval,
                    'next_service_date' => $interval ? today()->addDays($interval)->toDateString() : null,
                    'vendor_id' => $vendorId,
                ];
            }

            $report['rows'][] = [
                'line' => $row['line'],
                'name' => $name,
                'category' => $d['category'] ?? '',
                'ok' => ! $errors,
                'messages' => $errors,
            ];
        }

        return [$report, $valid];
    }

    private function createAssets(array $valid): int
    {
        $created = 0;

        DB::transaction(function () use ($valid, &$created) {
            // Prefix onujayi ekhon porjonto sobcheye boro number
            $next = [];
            foreach (self::PREFIX as $prefix) {
                $max = 0;
                foreach (Asset::where('code', 'like', $prefix . '-%')->pluck('code') as $c) {
                    $max = max($max, (int) substr($c, strlen($prefix) + 1));
                }
                $next[$prefix] = $max;
            }

            foreach ($valid as $row) {
                $prefix = self::PREFIX[$row['category']];
                $next[$prefix]++;
                $row['code'] = $prefix . '-' . str_pad((string) $next[$prefix], 2, '0', STR_PAD_LEFT);

                Asset::create($row);
                $created++;
            }
        });

        return $created;
    }

    // YYYY-MM-DD ba dd/mm/yyyy ba dd-mm-yyyy
    private function date(string $v, string $label, bool $notFuture, array &$errors): ?string
    {
        if ($v === '') {
            return null;
        }

        foreach (['Y-m-d', 'd/m/Y', 'd-m-Y'] as $format) {
            $dt = \DateTime::createFromFormat('!' . $format, $v);
            $err = \DateTime::getLastErrors();

            if ($dt && (! $err || ($err['warning_count'] === 0 && $err['error_count'] === 0))) {
                $out = $dt->format('Y-m-d');
                if ($notFuture && $out > today()->toDateString()) {
                    $errors[] = "{$label} cannot be in the future";

                    return null;
                }

                return $out;
            }
        }

        $errors[] = "{$label} is invalid (use YYYY-MM-DD)";

        return null;
    }

    private function number(array $d, string $key, string $label, float $min, float $max, bool $int, array &$errors)
    {
        $v = str_replace(',', '', $d[$key] ?? '');
        if ($v === '') {
            return null;
        }

        if (! is_numeric($v) || ($int && floor((float) $v) != (float) $v) || (float) $v < $min || (float) $v > $max) {
            $errors[] = "{$label} must be " . ($int ? 'a whole number' : 'a number') . " between {$min} and {$max}";

            return null;
        }

        return $int ? (int) $v : (float) $v;
    }
}