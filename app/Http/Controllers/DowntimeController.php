<?php

namespace App\Http\Controllers;

use App\Services\DowntimeService;
use Illuminate\Http\Request;

class DowntimeController extends Controller
{
    public function index(Request $request, DowntimeService $service)
    {
        $days = (int) $request->query('days', 30);
        $days = in_array($days, [7, 30, 90, 365], true) ? $days : 30;

        return view('downtime', ['r' => $service->report($days)]);
    }
}