<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Mail\VerificationMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Exception;

class EmailVerificationController extends Controller
{
    public function sendEmail(Request $request)
    {
        DB::beginTransaction();
        try {
            // Get authenticated user's email
            $email = DB::table('users')->where('id', Auth::id())->value('email');
            if (!$email) {
                return response()->json(['error' => 'Email not found'], 404);
            }
            
            $token = $this->generateUniqueToken();
            
            // Store the token in the email_verification table
            DB::table('email_verification')->insert([
                'user_id' => Auth::id(),
                'token' => $token,
                'created_at' => now()
            ]);
            
            // Send email
            Mail::to($email)->send(new VerificationMail($token));
            
            DB::commit();
            return response()->json(['message' => 'Verification email sent successfully.']);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Failed to send verification email', 'details' => $e->getMessage()], 500);
        }
    }
    
    private function generateUniqueToken()
    {
        do {
            $token = Str::random(64);
            $exists = DB::table('email_verification')->where('token', $token)->exists();
        } while ($exists);

        return $token;
    }
    
    public function verifyToken(Request $request)
    {
        DB::beginTransaction();
        try {
            $verification = DB::table('email_verification')->where('token', $request->token)->first();
            if (!$verification) {
                return response()->json(['error' => 'Invalid token'], 400);
            }
            
            // Update the user's email_verified_at
            DB::table('users')->where('id', $verification->user_id)->update(['email_verified_at' => now()]);
            
            // Delete the token after verification
            DB::table('email_verification')->where('token', $request->token)->delete();
            
            DB::commit();
          return redirect()->to('/user/dashboard')->with('success', 'Email verified successfully!');

        } catch (Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Failed to verify email', 'details' => $e->getMessage()], 500);
        }
    }
}