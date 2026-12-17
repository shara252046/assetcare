<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class AssetDetailController extends Controller
{
    public function show(Asset $asset)
    {
        $asset->loadSum(['tickets as repair_cost' => fn ($q) => $q->where('status', 'Resolved')], 'cost');

        return view('asset-details', [
            'asset' => $asset->load('vendor'),
            'vendors' => Vendor::orderBy('name')->get(),
            'logs' => $asset->statusLogs()->latest()->get(),
        ]);
    }

    public function update(Request $request, Asset $asset)
    {
        $data = $request->validate([
            'brand' => 'nullable|string|max:50',
            'serial_number' => ['nullable', 'string', 'max:80', Rule::unique('assets', 'serial_number')->ignore($asset->id)],
            'location' => 'nullable|string|max:100',
            'purchase_date' => 'nullable|date|before_or_equal:today',
            'purchase_price' => 'nullable|numeric|min:0|max:999999999',
            'useful_life_years' => 'nullable|integer|min:1|max:50',
            'salvage_value' => 'nullable|numeric|min:0|max:999999999',
            'vendor_id' => 'nullable|exists:vendors,id',
        ]);

        $data['salvage_value'] = $data['salvage_value'] ?? 0;

        if (! empty($data['purchase_price']) && $data['salvage_value'] > $data['purchase_price']) {
            return back()->withErrors(['salvage_value' => 'Salvage value cannot be higher than the purchase price.'])->withInput();
        }

        $asset->update($data);

        return back()->with('ok', "{$asset->code} details saved");
    }

    public function status(Request $request, Asset $asset)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(Asset::STATUSES)],
            'note' => 'nullable|string|max:255',
        ]);

        if (in_array($data['status'], Asset::INACTIVE, true)
            && $asset->tickets()->where('status', '!=', 'Resolved')->exists()) {
            return back()->withErrors(['status' => 'Resolve all open tickets before retiring or disposing this asset.']);
        }

        $asset->changeStatus($data['status'], $data['note'] ?? null, Auth::user()?->name);

        return back()->with('ok', "{$asset->code} is now {$data['status']}");
    }
}