<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Quote;

class QouteController extends Controller
{
    public function index()
    {
        return view('home');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'  => 'required|string|max:100',
            'email' => 'required|email',
            'age'   => 'required|integer|min:18',
        ]);

        Quote::create($request->all());

        return back()->with('success', 'Your request has been submitted successfully!');
    }
}