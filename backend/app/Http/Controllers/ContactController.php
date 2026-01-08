<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        return view('contact');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'telephone' => 'nullable|string|max:20',
            'message' => 'required|string|max:2000',
        ]);

        // Logique d'envoi d'email à implémenter plus tard
        
        return redirect()->route('contact')->with('success', 'Message envoyé avec succès !');
    }
}
