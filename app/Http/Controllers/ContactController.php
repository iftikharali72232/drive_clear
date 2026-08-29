<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function submit(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'mobile' => ['required', 'string', 'regex:/^(03[0-9]{2}[0-9]{7}|\+923[0-9]{9})$/'],
            'vehicle' => 'required|string|max:255',
            'description' => 'required|string|max:1000',
        ], [
            'mobile.regex' => 'The mobile number must be a valid Pakistani number (e.g. 03001234567 or +923001234567).',
        ]);

        // In a real application, you might save this to a database or send an email.
        // Contact::create($validated);

        return redirect()->back()->with('success', 'Thank you for reaching out! We will contact you soon regarding your ' . $validated['vehicle'] . '.');
    }
}
