<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Message;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactReply;

class AdminContactsController extends Controller
{
    public function index()
    {
        return view('admin.contacts');
    }

    public function edit(Request $request, Message $message)
    {
        $action = $request->get('action', 'view');
        return view('admin.contacts.edit', compact('message', 'action'));
    }

    public function reply(Request $request, Message $message)
    {
        $request->validate([
            'to' => 'required|array',
            'to.*' => 'email',
            'subject' => 'required|string',
            'body' => 'required|string',
        ]);

        $emails = $request->to;
        $subject = $request->subject;
        $body = $request->body;

        // Send email to each recipient
        foreach ($emails as $email) {
            Mail::to($email)->send(new ContactReply($subject, $body, $message));
        }

        // Mark message as read if not already
        if ($message->statut !== 'lu') {
            $message->update(['statut' => 'lu']);
        }

        return redirect()->route('admin.contacts')->with('message', 'Réponse envoyée avec succès.');
    }
}
