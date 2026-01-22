<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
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
            ->with('expenses') 
            ->get();

        return view('categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'expected_amount' => 'required|numeric|min:0'
        ]);

        /** @var \App\Models\User $user */
        $user = auth()->user();

        if (!$user) {
            abort(403, 'You must be logged in');
        }

        
        $user->categories()->create([
            'name' => $request->name,
            'expected_amount' => $request->expected_amount,
            'month' => now()->startOfMonth()
        ]);

        return back()->with('success', 'Category created successfully.');
    }
}
