<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function send(Request $request)
    {
        $validated = $request->validate([
            'enquiry' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'order' => 'nullable|string|max:255',
            'comment' => 'required|string|max:1000',
        ]);

        // Example: send email (optional)
        // Mail::to('support@sharks.com')->send(new ContactMail($validated));

        // For now, just simulate saving/sending
        return back()->with('success', '✅ Thank you! Your message has been sent successfully.');
    }
}
