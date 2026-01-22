<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\Category;

class AIController extends Controller
{
    public function optimize()
    {
        $user = auth()->user();
        if (!$user) {
            abort(403, 'You must be logged in to optimize your budget');
        }

        /** @var \App\Models\User $user */
        $categories = $user->categories()
            ->where('month', now()->startOfMonth())
            ->withSum('expenses', 'amount')
            ->get();

        $prompt = "You are a financial assistant. Optimize this user's monthly budget:\n";
        foreach ($categories as $cat) {
            $spent = $cat->expenses_sum_amount ?? 0;
            $expected = $cat->expected_amount ?? 0;
            $prompt .= "{$cat->name}: expected {$expected}, spent {$spent}\n";
        }
        $prompt .= "\nPlease provide a suggested adjusted budget for each category.";

        try {
            $response = Http::withToken(env('OPENAI_API_KEY'))
                ->post('https://api.openai.com/v1/chat/completions', [
                    'model' => 'gpt-3.5-turbo',
                    'messages' => [
                        ['role' => 'user', 'content' => $prompt]
                    ],
                    'temperature' => 0.7, 
                ]);

            $suggestions = $response['choices'][0]['message']['content'] ?? 'No suggestions received';

        } catch (\Exception $e) {
            $suggestions = 'Error contacting OpenAI API: ' . $e->getMessage();
        }

        return view('ai.index.blade.php', compact('suggestions'));
    }
}

