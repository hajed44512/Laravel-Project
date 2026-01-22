<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Expense;

class ExpenseController extends Controller
{
    public function create()
    {
        /** @var \App\Models\User $user */
        $user = auth()->user();

        if (!$user) {
            abort(403, 'You must be logged in');
        }

        $categories = $user->categories()
            ->where('month', now()->startOfMonth())
            ->get();

        return view('expenses.create.blade.php', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'amount' => 'required|numeric|min:0'
        ]);

        /** @var \App\Models\User $user */
        $user = auth()->user();

        if (!$user) {
            abort(403, 'You must be logged in');
        }

        $user->expenses()->create([
            'category_id' => $request->category_id,
            'amount' => $request->amount,
            'expense_date' => now()
        ]);

        return redirect()->route('categories.index')->with('success', 'Expense added successfully.');
    }
}
