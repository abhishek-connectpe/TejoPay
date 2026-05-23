<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log; // Import the Log facade
use Exception;

class SendEmailOtp extends Mailable
{
    use Queueable, SerializesModels;

    protected $otp;
    protected $user;

    /**
     * Create a new message instance.
     *
     * @param  mixed  $otp
     * @param  \App\Models\User  $user
     * @return void
     */
    public function __construct($otp, $user)
    {
        $this->otp = $otp;
        $this->user = $user; // Store the entire user object
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        try {
            $otp = $this->otp;
            $user = $this->user;

            // Set the "From" address and name
            return $this->from('noreply@rafifintech.in', 'Rafifintech')  // Set the custom "From" email and name
                        ->subject('Login OTP')  // Change the subject to "Login OTP"
                        ->with([
                            'otp' => $otp,
                            'user' => $user,  // Pass the whole user object to the view
                        ]);
        } catch (Exception $e) {
            // Log the error and user data if something goes wrong
            Log::error('Error sending OTP email: ' . $e->getMessage());
            Log::info('User Data: ' . json_encode($this->user));
        }
    }
}
