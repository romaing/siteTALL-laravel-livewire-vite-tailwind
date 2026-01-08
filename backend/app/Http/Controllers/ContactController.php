<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;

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

        // Sauvegarder le message en base de données
        Contact::create([
            'name' => $validated['nom'],
            'email' => $validated['email'],
            'phone' => $validated['telephone'],
            'message' => $validated['message'],
            'read' => false,
        ]);

        // Logique d'envoi d'email peut être ajoutée plus tard si nécessaire

        return redirect()->route('contact')->with('success', 'Message envoyé avec succès ! Nous vous répondrons dans les plus brefs délais.');
    }
}
