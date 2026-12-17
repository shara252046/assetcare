<?php

namespace App\Http\Controllers;

use App\Models\Vendor;
use Illuminate\Http\Request;

class VendorController extends Controller
{
    private function rules(): array
    {
        return [
            'name' => 'required|string|max:80',
            'company' => 'nullable|string|max:100',
            'trade' => 'nullable|string|max:50',
            'phone' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:100',
            'address' => 'nullable|string|max:255',
            'agreement_note' => 'nullable|string|max:1000',
            'agreement_end' => 'nullable|date',
        ];
    }

    public function index()
    {
        return view('vendors.index', [
            'vendors' => Vendor::withCount(['assets', 'tickets'])->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $vendor = Vendor::create($request->validate($this->rules()));

        return back()->with('ok', "Vendor {$vendor->name} added");
    }

    public function show(Vendor $vendor)
    {
        return view('vendors.show', [
            'vendor' => $vendor,
            'assets' => $vendor->assets()->orderBy('code')->get(),
            'tickets' => $vendor->tickets()->with('asset')->latest()->get(),
        ]);
    }

    public function update(Request $request, Vendor $vendor)
    {
        $vendor->update($request->validate($this->rules()));

        return back()->with('ok', 'Vendor updated');
    }

    public function destroy(Vendor $vendor)
    {
        $vendor->delete();

        return redirect()->route('vendors.index')->with('ok', 'Vendor deleted');
    }
}