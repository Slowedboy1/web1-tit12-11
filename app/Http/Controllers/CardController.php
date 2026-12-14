<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CardController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {

        if ($request->filled('to')) {
            return redirect()->route('card.show', array_filter([
                'to' => $request->to,
                'from' => $request->from,
                'wish' => $request->wish,
            ]));
        }

        return view('card.index');
    }

    public function show(string $to, string $from, string $wish): View
    {
        return view('card.show', compact('to', 'from', 'wish'));
    }
}
