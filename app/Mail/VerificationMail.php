<?php

namespace App\Mail;

use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class VerificationMail extends Mailable
{
    use Queueable, SerializesModels;

    protected $token;

    /**
     * Create a new message instance.
     *
     * @param  string  $token
     * @return void
     */
    public function __construct($token)
    {
        $this->token = $token;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        try {
            // Generate verification link
            $verificationUrl = url('/verify-email?token=' . $this->token);

            // Set the "From" address and name
            // return $this->from('noreply@rafifintech.com', 'noreply@rafifintech.com')
            //             ->subject('Email Verification')
            //             ->view('emails.verification_email') // Ensure this view exists
            //             ->with([
            //                 'verificationUrl' => $verificationUrl,
            //             ]);
            return $this->view('emails.verification_email')->subject('Email Verification')->with([
                            'verificationUrl' => $verificationUrl,
                        ]);
        } catch (Exception $e) {
            // Log the error if something goes wrong
            Log::error('Error sending verification email: ' . $e->getMessage());
        }
    }
}
