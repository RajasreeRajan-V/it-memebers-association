<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ContactController extends Controller
{
    public function index()
    {
        return view('home.contact');
    }

    public function store(Request $request)
    {
        // Prevent spam submissions using the hidden honeypot field.
        if ($request->filled('website')) {
            return redirect()
                ->route('contact')
                ->withFragment('network-contact-form');
        }

        // Validate all submitted fields.
        $validator = Validator::make(
            $request->all(),
            [
                // Letters (any language), combining marks, spaces, dots, hyphens, apostrophes. No numbers.
                'name' => ['required', 'string', 'max:120', 'regex:/^[\pL\pM\s\.\'\-]+$/u'],
                'email' => ['required', 'email', 'max:190'],
                'subject' => ['required', 'string', 'max:190'],
                'message' => ['required', 'string', 'max:5000'],
            ],
            [
                'name.required' => 'Please enter your name.',
                'name.max' => 'Your name cannot exceed 120 characters.',
                'name.regex' => 'Your name can only contain letters, spaces, dots, hyphens and apostrophes (no numbers).',
                'email.required' => 'Please enter your email address.',
                'email.email' => 'Please enter a valid email address.',
                'subject.required' => 'Please enter a subject.',
                'message.required' => 'Please enter your message.',
                'message.max' => 'Your message cannot exceed 5000 characters.',
            ]
        );

        // Return to Contact Us and display validation errors.
        if ($validator->fails()) {
            return redirect()
                ->route('contact')
                ->withErrors($validator)
                ->withInput($request->except('website'))
                ->withFragment('network-contact-form');
        }

        $data = $validator->validated();

        // Save the contact message.
        ContactMessage::create($data + [
            'ip_address' => $request->ip(),
            'user_agent' => substr(
                (string) $request->userAgent(),
                0,
                500
            ),
        ]);

        return redirect()
            ->route('contact')
            ->with(
                'contact_success',
                "Thanks! Your message has been sent. We'll get back to you within 24 hours."
            )
            ->withFragment('network-contact-form');
    }
}