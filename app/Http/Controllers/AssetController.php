<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Ticket;
use BaconQrCode\Renderer\Image\SvgImageBackEnd; //BaconQrCode library use kore qr code generate;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use Illuminate\Http\Request;

class AssetController extends Controller
{


//Warning Alert Logic,  asset and ticket secton;.......
        public function index()
    {
        $expiring = Asset::whereBetween('warranty_end', [
            today()->toDateString(),
            today()->addDays(30)->toDateString(),
        ])->count();

        return view('admin', [
            'assets' => Asset::orderBy('code')->get(),
            'tickets' => Ticket::with(['asset', 'technician'])->workOrder()->get(),
            'expiring' => $expiring,
        ]);
    }



//add new asset logic, from asset and ticket section;..........
    public function store(Request $request)
    {
        //Form ta route('assets.store') e POST request pathay
        $data = $request->validate([
            'name' => 'required|string|max:60',
            'category' => 'required|in:AC,Computer,Printer,Vehicle',
            'warranty_end' => 'nullable|date',
        ]);

        //Auto Code Generation- check kore j AC-01 ache kina, thakle AC-02 banay
        $prefix = ['AC' => 'AC', 'Computer' => 'PC', 'Printer' => 'PR', 'Vehicle' => 'VH'][$data['category']];
        $n = 1;
        do {
            $code = $prefix . '-' . str_pad((string) $n, 2, '0', STR_PAD_LEFT);
            $n++;
        } while (Asset::where('code', $code)->exists());
        //Database Save
        Asset::create([
            'code' => $code, 
            'name' => $data['name'], 
            'category' => $data['category'],
            'warranty_end' => $data['warranty_end'] ?? null,
        ]);

        return back()->with('ok', "Asset $code is added");
    }



    //QR Code Generation
    public function qr(Request $request, Asset $asset)
    {
        $base = rtrim(config('assetcare.base_url') ?: $request->getSchemeAndHttpHost(), '/');
        $url = $base . route('report.show', $asset->code, false);

        $renderer = new ImageRenderer(new RendererStyle(240, 2), new SvgImageBackEnd());
        $svg = (new Writer($renderer))->writeString($url);

        return response($svg, 200, ['Content-Type' => 'image/svg+xml']);
    }




    // New update() method added
    public function update(Request $request, Asset $asset)
    {
        $data = $request->validate([
            'name' => 'required|string|max:60',
            'warranty_end' => 'nullable|date',
        ]);

        // Warranty date jodi change hoi, Email Alert abr pathabe
        if (array_key_exists('warranty_end', $data) && $data['warranty_end'] != $asset->warranty_end?->format('Y-m-d')) {
            $asset->warranty_notified_at = null;
        }

        $asset->update($data);

        return back()->with('ok', "Asset {$asset->code} has been updated.");
    }

        public function destroy(Asset $asset)
    {
        // Ticket history thakle delete na kore Retired/Disposed korte bolbo
        if ($asset->tickets()->exists()) {
            return back()->withErrors([
                'delete' => "{$asset->code} has ticket history. Set its status to Retired or Disposed instead of deleting, so the history is kept.",
            ]);
        }

        $code = $asset->code;
        $asset->delete();

        return back()->with('ok', "Asset $code has been deleted");
    }
}