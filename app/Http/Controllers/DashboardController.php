<?php

namespace App\Http\Controllers;

use App\Services\DashboardSummary;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $summary = DashboardSummary::forMonth($request->user(), $request->query('month'));

        return view('dashboard', [
            'month' => $summary->month(),
            'totalBalance' => $summary->totalBalance(),
            'totals' => $summary->totals(),
            'byCategory' => $summary->expensesByCategory(),
            'evolution' => $summary->monthlyEvolution(),
            'recent' => $summary->recent(),
        ]);
    }
}
