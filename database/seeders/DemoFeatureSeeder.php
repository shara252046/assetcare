<?php

namespace Database\Seeders;

use App\Models\Asset;
use App\Models\Budget;
use App\Models\Ticket;
use App\Models\Vendor;
use Illuminate\Database\Seeder;

class DemoFeatureSeeder extends Seeder
{
    public function run(): void
    {
        $cool = Vendor::updateOrCreate(['name' => 'Cool Air Services'], [
            'company' => 'Cool Air Ltd', 'trade' => 'AC', 'phone' => '01711000001',
            'email' => 'info@coolair.test', 'address' => 'Rajshahi',
            'agreement_end' => today()->addMonths(8)->toDateString(),
            'agreement_note' => 'Quarterly AC service',
        ]);

        $tech = Vendor::updateOrCreate(['name' => 'Tech Fix Solutions'], [
            'company' => 'Tech Fix', 'trade' => 'IT / Computer', 'phone' => '01811000002',
            'email' => 'support@techfix.test', 'address' => 'Dhaka',
            'agreement_end' => today()->addDays(20)->toDateString(),
        ]);

        Budget::updateOrCreate(['year' => today()->year], ['monthly_amount' => 30000]);

        $details = [
            'AC-01' => ['Gree', 'Room 101', 85000, 4, 5, 5000, $cool->id],
            'PC-01' => ['Dell', 'Accounts', 60000, 3, 4, 6000, $tech->id],
            'PR-01' => ['HP', 'Front Desk', 25000, 5, 4, 2000, $tech->id],
            'PR-02' => ['HP', 'Store', 22000, 1, 4, 2000, $tech->id],
            'VH-01' => ['Toyota', 'Garage', 2500000, 2, 10, 500000, null],
        ];

        foreach ($details as $code => [$brand, $location, $price, $yearsAgo, $life, $salvage, $vendorId]) {
            Asset::where('code', $code)->update([
                'brand' => $brand,
                'location' => $location,
                'purchase_price' => $price,
                'purchase_date' => today()->subYears($yearsAgo)->toDateString(),
                'useful_life_years' => $life,
                'salvage_value' => $salvage,
                'vendor_id' => $vendorId,
            ]);
        }

        $ac = Asset::where('code', 'AC-01')->first();

        if ($ac && ! Ticket::where('asset_id', $ac->id)->where('status', 'Resolved')->exists()) {
            foreach ([['AC gas refill', 6500, 20], ['Compressor repair', 12000, 8], ['Fan motor replaced', 4500, 3]] as [$issue, $cost, $daysAgo]) {
                $t = Ticket::createNumbered([
                    'asset_id' => $ac->id,
                    'issue' => $issue,
                    'reporter' => 'Demo',
                    'priority' => 'High',
                    'status' => 'Resolved',
                    'source' => 'Issue Report',
                    'cost' => $cost,
                    'vendor_id' => $cool->id,
                    'technician_note' => 'Work completed',
                    'resolved_at' => now()->subDays($daysAgo)->addHours(5),
                ]);
                $t->forceFill(['created_at' => now()->subDays($daysAgo)])->save();
            }
        }
    }
}