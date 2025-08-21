<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ContactController extends Controller
{
    /**
     * Show the contact us page.
     *
     * @return \Illuminate\View\View
     */
    public function show()
    {
        $companies = [];
        return view('contactus.contactus', compact('companies'));
    }

    public function about()
    {
        return view('aboutus');
    }

    /**
     * Handle the contact us form submission.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function send(Request $request)
    {
        // Validate the request
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        try {
            // Create and save the message
            $message = new ContactMessage();
            $message->user_id = auth()->id(); // null if guest
            $message->name = $validated['name'];
            $message->email = $validated['email'];
            $message->phone = $validated['phone'];
            $message->subject = $validated['subject'];
            $message->message = $validated['message'];
            $message->save();

            return redirect()->back()->with('success', 'Your message has been sent!');
        } catch (\Exception $e) {
            \Log::error('Contact form error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to send message. Please try again.');
        }
    }
}
