<?php

namespace App\Http\Controllers;

use App\Models\Technician;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash; 
use Illuminate\Validation\Rule;      

class TechnicianController extends Controller
{
    public function index()
    {
        return view('technicians', [
            'technicians' => Technician::withCount([
                'tickets as open_count' => fn ($q) => $q->where('status', '!=', 'Resolved'),
            ])->orderBy('name')->get(),
        ]);
    }

    // Notun Technician add korar somoy email ar password add korte hobe
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:60',
            'phone' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:100|unique:technicians,email|required_with:password',
            'password' => 'nullable|string|min:6|max:100',
        ]);

        // Password ta Hash kore save korte hobe
        $data['password'] = ! empty($data['password']) ? Hash::make($data['password']) : null;

        Technician::create($data);  //Database e notun row create kore.


        return back()->with('ok', 'Technician has been added');
    }

    //  Admin page theke Technician er password change korte pare
    public function credentials(Request $request, Technician $technician)
    {
        $data = $request->validate([
            'email' => ['required', 'email', 'max:100', Rule::unique('technicians', 'email')->ignore($technician->id)],
            'password' => 'required|string|min:6|max:100',
        ]);

        $technician->update([
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        return back()->with('ok', $technician->name . '-Login information has been updated');
    }

    public function destroy(Technician $technician)
    {
        // delete korle tar Ticket- Unassigned hoye jai, Ticket delete hoye jai na
        Ticket::where('technician_id', $technician->id)->update(['technician_id' => null]);
        $technician->delete();

        return back()->with('ok', 'Technician has been deleted');
    }
}