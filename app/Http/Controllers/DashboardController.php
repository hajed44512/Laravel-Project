<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class DashboardController extends Controller
{
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = auth()->user();

        if (!$user) {
            abort(403, 'You must be logged in');
        }

        $month = now()->startOfMonth();

        $categories = $user->categories()
            ->where('month', $month)
            ->withSum(['expenses' => function ($q) use ($month) {
                $q->whereMonth('expense_date', $month->month)
                  ->whereYear('expense_date', $month->year);
            }], 'amount')
            ->get();

        return view('dashboard', compact('categories'));
    }
}
