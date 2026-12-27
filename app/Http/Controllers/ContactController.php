<?php

namespace App\Http\Controllers;

use App\Mail\ContactConfirmation;
use App\Mail\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Throwable;

class ContactController extends Controller
{
    public const SUBJECTS = [
        'general' => 'General Inquiry',
        'support' => 'Technical Support',
        'sales' => 'Sales Question',
        'feedback' => 'Feedback',
    ];

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255'],
            'subject' => ['required', 'in:'.implode(',', array_keys(self::SUBJECTS))],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
        ]);
        $data['subject'] = self::SUBJECTS[$data['subject']];

        $to = config('zenithalms.contact.email');

        try {
            if (! $to) {
                throw new \RuntimeException('CONTACT_EMAIL is not configured');
            }
            Mail::to($to)->send(new ContactMessage($data));
        } catch (Throwable $e) {
            report($e);

            // Never claim success for a message nobody will receive.
            return back()->withInput()->withErrors([
                'form' => 'Your message could not be sent. Please try again later.',
            ]);
        }

        try {
            Mail::to($data['email'])->send(new ContactConfirmation($data));
        } catch (Throwable $e) {
            report($e); // the message itself was delivered
        }

        return redirect()->route('contact')->with('status', 'Thank you! Your message has been sent.');
    }
}
