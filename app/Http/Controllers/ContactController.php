<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactController extends Controller
{
    /**
     * Display the contact form.
     */
    public function index()
    {
        return view('contact.index');
    }

    /**
     * Handle the contact form submission.
     */
    public function submit(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|min:10',
        ]);

        // Ici vous pouvez envoyer un email ou sauvegarder dans la base de données
        // Pour l'instant, on retourne juste un message de succès

        return back()->with('success', 'Merci pour votre message ! Nous vous répondrons dans les plus brefs délais.');
    }
}

