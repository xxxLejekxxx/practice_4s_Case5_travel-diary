<?php

namespace App\Http\Controllers;

use App\Models\Travel;

class PublicTravelController extends Controller
{
    public function index()
    {
        $travels = Travel::with('user')->latest()->paginate(12);
        return view('public.index', compact('travels'));
    }

    public function show(Travel $travel)
    {
        $travel->load('user');
        return view('public.show', compact('travel'));
    }
}
