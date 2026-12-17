<?php

namespace App\Http\Controllers;

use App\Models\Budget;
use App\Services\BudgetService;
use Illuminate\Http\Request;

class BudgetController extends Controller
{
    public function index(Request $request, BudgetService $service)
    {
        $year = max(2000, min(2100, (int) $request->query('year', today()->year)));

        return view('budget', ['s' => $service->summary($year)]);
    }

    public function save(Request $request)
    {
        $data = $request->validate([
            'year' => 'required|integer|min:2000|max:2100',
            'monthly_amount' => 'required|numeric|min:0|max:999999999',
        ]);

        Budget::updateOrCreate(['year' => $data['year']], ['monthly_amount' => $data['monthly_amount']]);

        return redirect()->route('budget.index', ['year' => $data['year']])->with('ok', 'Budget saved');
    }
}