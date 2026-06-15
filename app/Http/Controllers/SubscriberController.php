<?php

namespace App\Http\Controllers;

use App\Models\Subscriber;
use Illuminate\Http\Request;

class SubscriberController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|email'
        ]);

        Subscriber::create([
            'email' => $request->email
        ]);

        return back()->with('success', 'Email berhasil disimpan!');
    }
}