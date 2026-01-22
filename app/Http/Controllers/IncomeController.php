<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Income;

class IncomeController extends Controller
{
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = auth()->user();

        if (!$user) {
            abort(403, 'You must be logged in');
        }

        $month = now()->startOfMonth();

        $incomes = $user->incomes()
            ->where('month', $month)
            ->get();

        return view('incomes.index.blade.index', compact('incomes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'source' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0'
        ]);

        /** @var \App\Models\User $user */
        $user = auth()->user();

        if (!$user) {
            abort(403, 'You must be logged in');
        }

        $user->incomes()->create([
            'source' => $request->source,
            'amount' => $request->amount,
            'month' => now()->startOfMonth()
        ]);

        return back()->with('success', 'Income added successfully.');
    }
}
