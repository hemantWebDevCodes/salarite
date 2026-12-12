<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class NewsletterController extends Controller
{
    /**
     * Footer newsletter form (band + footer column dono yahi post karte hain).
     */
    public function subscribe(Request $request): RedirectResponse
    {
        $source = $request->input('source') === 'footer' ? 'footer' : 'band';

        // Honeypot: bots hidden "website" field bhar dete hain. Chupchap success dikha do.
        if ($request->filled('website')) {
            return $this->done($source, 'Thanks for subscribing!');
        }

        $validator = Validator::make(
            $request->only('email'),
            ['email' => ['required', 'string', 'email:rfc', 'max:190']],
            [
                'email.required' => 'Please enter your email address.',
                'email.email'    => 'Please enter a valid email address.',
                'email.max'      => 'That email address is too long.',
            ]
        );

        if ($validator->fails()) {
            return back()
                ->withErrors($validator, 'newsletter')
                ->withInput($request->only('email', 'source'))
                ->with('newsletter_source', $source);
        }

        $email = mb_strtolower($validator->validated()['email']);

        // NOTE: persistence / email-service (Mailchimp, Brevo ...) ka hook yahin lagega.
        // Abhi subscriber application log me jaata hai taaki koi signup lost na ho.
        Log::info('newsletter.subscribed', ['email' => $email, 'source' => $source]);

        return $this->done($source, 'Thanks for subscribing!');
    }

    private function done(string $source, string $message): RedirectResponse
    {
        return back()
            ->with('newsletter_status', $message)
            ->with('newsletter_source', $source);
    }
}
