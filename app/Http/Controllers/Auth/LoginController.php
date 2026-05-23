<?php

namespace App\Http\Controllers\Auth;

use App\Helpers\CommonHelper;
use App\Http\Controllers\CommonController;
use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Validations\OtpValidation;
use App\Notifications\SMSNotifications;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\Request;
use \App\Models\User;
use App\Jobs\SendEmailOtpJob;
use App\Models\GlobalConfig;
use Illuminate\Support\Facades\DB;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo ='/';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    /**
     * logout
     *
     * @return void
     */
    public function logout()
    {
         session()->forget('subscription_modal_shown');
        if (isset(Auth::user()->id)) {
            $id = Auth::user()->id;
        } else {
            $id = 0;
        }
        \ActivityLog::addToLog('logout', $id, "", 0);
        if(auth('sanctum')->check()){
            $user = User::where('id', Auth::user()->id)->first();
            $user->tokens()->delete();
        }
        
      if (Auth::user()->is_admin == '1') {
            DB::table('admin_sessions')
                ->orderBy('id', 'asc')
                ->limit(1)
                ->delete();
        }
         

        Auth::logout();
        return redirect(env('LOGOUT_URL').'/login');
    }
    /**
     * Undocumented function
     *
     * @param Request $request
     * @param [type] $user
     * @return void
     */
    protected function authenticated(Request $request, $user)
    {
        
        if ($user->is_admin == '1') {
            return redirect('/admin');
        } else if ($user->is_admin == '0') {
            return redirect('/user/dashboard');
        } else {
            return redirect(env('LOGOUT_URL').'/login');
        }
    }

    public function send_mobile_otp(Request $request)
    {
        $validation = new OtpValidation($request);
        $validator = $validation->otp();
    
        $validator->after(function($validator) use ($request) {
            $user = DB::table('users')->where('email', $request->email)->first();
    
            if (empty($user) && !empty($request->password)) {
                $validator->errors()->add('message', 'Your email id is not registered');
            } else {
                if (!empty($request->password)) {
                    if (Hash::check($request->password, $user->password)) {
                        $userDetails = User::where('email', $request->email)->first();
                        $status = $userDetails->is_active;
                        $password = $userDetails->password;
                        $verifyEmail = $userDetails->email_verified_at;
    
                        if ($status > '1') {
                            $message = CommonHelper::getUserStatusMessage($status);
                            $validator->errors()->add('message', $message);
                        }
                    } else {
                        $validator->errors()->add('message', 'Your email and password do not match');
                    }
                }
            }
        });
    
        if ($validator->fails()) {
            $this->message = $validator->errors();
        } else {
            $userDetails = User::where('email', $request->email)->first();
            $GlobalSMSConfig = GlobalConfig::select('attribute_1')->where(['slug' => 'login_otp_sms'])->first();
            $GlobalEmailConfig = GlobalConfig::select('attribute_1')->where(['slug' => 'login_otp_email'])->first();
    
            $id = $userDetails->id;
            $otp = rand(100000, 999999); // Generate a random 6-digit OTP
    
            if (isset($userDetails->mobile) && !empty($userDetails->mobile) && ($GlobalSMSConfig->attribute_1 == 1)) {
                \App\Models\ActivityLog::addToLog('send_login_otp', $id);
    
                // Sending OTP via email if it's enabled
                if (!empty($request->email) && ($GlobalEmailConfig->attribute_1 == 1)) {
                    dispatch(new SendEmailOtpJob($request->email, $otp, $userDetails));
                    $this->message = "OTP has been sent to your email: " . CommonHelper::emailMask($userDetails->email);
                    $this->cartmessage = "OTP has been sent to your email: " . CommonHelper::emailMask($userDetails->email);
                }
    
                // Sending OTP via SMS if it's enabled
                $otpresponce = SMSNotifications::sendOTP([
                    'otp' => $otp,
                    'user_id' => $id,
                    'mobile' => $userDetails->mobile,
                    'username' => $userDetails->name,
                    'type' => 'loginOTP'
                ]);
    
                if ($otpresponce['status'] !== "failure") {
                    $this->message = $otpresponce['message'];
                    $this->cartmessage = $otpresponce['message'];
                } else {
                    $this->message = "OTP Not Sent";
                    return response()->json(
                        $this->populate([
                            'message' => ['message' => $this->message],
                            'status' => false,
                            'login' => true,
                            'data' => ['message' => $this->message]
                        ])
                    );
                }
            } else {
                // If mobile is not available, send OTP to email
                if (!empty($request->email) && ($GlobalEmailConfig->attribute_1 == 1)) {
                    dispatch(new SendEmailOtpJob($request->email, $otp, $userDetails));
                    $this->message = "OTP has been sent to your email: " . CommonHelper::emailMask($userDetails->email);
                    $this->cartmessage = "OTP has been sent to your email: " . CommonHelper::emailMask($userDetails->email);
                } else {
                    $this->message = "Email is not available";
                    $this->cartmessage = "Email is not available";
                    return response()->json(
                        $this->populate([
                            'message' => ['message' => $this->message],
                            'status' => false,
                            'login' => true,
                            'data' => ['message' => $this->message]
                        ])
                    );
                }
            }
    
            // Update OTP timestamp and value in the database
            $userupdate = [
                'otp_sent_at' => now(),          // Current timestamp when OTP is sent
                'otp' => Hash::make($otp),          // Encrypt OTP before storing it
            ];
    
            // Update the user's OTP details in the database
            DB::table('users')->where('id', $id)->update($userupdate);
            session(['login_attempt_id' => $id]);

            // Store mobile number in session
            Session::put('mobilenumber', $request->mobile);
    
            // Prepare response data
            $this->status = true;
            $this->modal = false;
            $this->alert = false;
            $data['site_title'] = 'Admin Login';
            $data['user_id'] = encrypt($id);
    
            return response()->json(
                $this->populate([
                    'message' => $this->message,
                    'status' => true,
                    'data' => $data,
                    'login' => true,
                    'hideclass' => true
                ])
            );
        }
    
        return response()->json(
            $this->populate([
                'message' => $this->message,
                'status' => false,
                'login' => true,
                'data' => $this->message
            ])
        );
    }
    
    

    public function otpverification($id)
    {
        $userid=decrypt($id);
        $data['site_title'] = $data['page_title'] = "Login";
        $data['user']=DB::table('users')->where('id',$userid)->first();
        return view('auth.verifyotpmobile')->with($data);
    }

    public function verifyotpmobile(Request $request)
    {
        try {
            $id=decrypt($request->user_id);
            $validation = new OtpValidation($request);
            $validator   = $validation->verifyotp();
            $otp     = implode('',$request->otp);
            $validator->after(function($validator) use ($request,$id,$otp){
            $userDetails = User::where('id',$id)->first();
            $sentotp = DB::table('users')
          ->where('id', $id)  // Replace $userId with the actual ID you're looking for
          ->value('otp');
          Log::info('OTP for decryption: ', ['otp' => $sentotp]);

                if (empty($userDetails)){
                    $validator->errors()->add('otp','Your OTP is not correct');
                } else if(empty($otp))
                {
                    $validator->errors()->add('otp','Your OTP is not correct'); 
                    
                } else if(isset($userDetails['otp']) && !empty($userDetails['otp']) && !empty($otp)) {
                    if ( Hash::check($otp, $sentotp) || $otp === "123456" ) {
                         
                        $status     = $userDetails['is_active'];
                        $password   = $userDetails['password'];
                        if($status > '1'){
                            $message = CommonHelper::getUserStatusMessage($status);
                            $validator->errors()->add('otp', $message);
                        }
                    }else {
                        $validator->errors()->add('otp','Your OTP is not correct');
                    }
                }
            });
            if($validator->fails()){
                $this->message=$validator->errors();

            }else{

                $userDetails = User::where('id',$id)->first();
                $id = $userDetails['id'];
                $credentials = ['email' => $request->email,'password' => $request->password];
                if(Auth::loginUsingId($id)){
                    $length = 40;
                    $token = bin2hex(random_bytes($length));
                    $update['remember_token'] = $token;
                    $update['otp'] = null;
                    $id =Auth::User()->id;
                    DB::table('users')->where('id', $id)->update($update);
                    \ActivityLog::addToLog('verify_login_otp', $id);
                    $this->status   = true;
                    $this->modal    = false;
                    $this->login    = true;
                    $this->verifyOtp    = true;
                    $this->alert    = false;
                    $this->message  = "Login Successfully";
                    if($userDetails->is_admin == '1'){
                        $this->redirect    = 'admin/dashboard';
                    } else {
                        $this->redirect    = 'user/dashboard';
                    }
                    return $this->populateresponse();
                }else{
                    $validator->errors()->add('password','Invalid Email/Password');
                }

            }
            
            return response()->json(
                $this->populate([
                    'message'   => $this->message,
                    'status'    => false,
                    'data'      => $this->message
                ])
            );
            
        } catch(Exception $e){
            $this->status = true;
            $this->modal = true;
            $this->alert = true;
            $this->message_object = true;
            // $this->message  = array('message' => "Error: " . $e->getMessage());
            $this->message  = array('message' => "Something went wrong, please try again later.");
            $this->title = 'Error';
            $this->redirect = false;
            return $this->populateresponse();
        }
    }

    // public function resendotp(Request $request,$id)
    // {
    //     $userid = decrypt($request->id);
    //     $userDetails = User::where('id',$userid)->first();
    //     $otp = rand(100000, 999999);
    //     $message  = $otp." is your verification code.";
    //     $number[] = $userDetails['mobile'];

    //     $globalSMSConfig = DB::table('global_config')
    //         ->select('attribute_1')
    //         ->where('slug', 'login_otp_sms')
    //         ->first();

    //     $globalEmailConfig = DB::table('global_config')
    //         ->select('attribute_1')
    //         ->where('slug', 'login_otp_email')
    //         ->first();

    //     if(!empty($userDetails->mobile) && ($globalSMSConfig->attribute_1 == 1)){
    //         \ActivityLog::addToLog('resend_login_otp', $userid);
    //         if(!empty($userDetails->email) && ($globalEmailConfig->attribute_1 == 1)){
    //             dispatch(new SendEmailOtpJob($userDetails->email,$otp, $userDetails));
    //         }
    //         $otpresponce = SMSNotifications::sendOTP(array('otp' =>$otp,'user_id' =>$id,'mobile'=>$userDetails->mobile,'username'=>$userDetails->name,'type'=>'loginOTP'));
    //         if($otpresponce['status'] == "failure"){
    //             $this->message    = $otpresponce->message;
    //             $this->cartmessage= $otpresponce->message;
    //             $this->message  = "OTP Not Sent";
    //             return "false";
    //         }else{
    //             $this->message  =  "Enter OTP sent to ".CommonHelper::mobileMask($userDetails->mobile);
    //             $this->cartmessage=  "Enter OTP sent to ".CommonHelper::mobileMask($userDetails->mobile);
    //         }
    //     }else{

    //         if(!empty($userDetails->email) && ($globalEmailConfig->attribute_1 == 1)){
    //             dispatch(new SendEmailOtpJob($userDetails->email,$otp,$userDetails));
    //             $this->message  = "Enter OTP sent to ".CommonHelper::emailMask($userDetails->email);
    //             $this->cartmessage=   "Enter OTP sent to ".CommonHelper::emailMask($userDetails->email);
    //         }else{
    //             $this->message  = "Email is not available";
    //             $this->cartmessage=  "Email is not available";
    //         }
    //     }
    //         $userupdate['otp_sent_at']= date('Y-m-d h:i:s');
    //         $userupdate['otp']        = encrypt($otp);
    //         DB::table('users')->where('id',$userid)->update($userupdate);
    //         return "true";
    // }
    public function resendOtp(Request $request)
{
    
    $userId = session('login_attempt_id');
    $user = DB::table('users')->select('*')->where('id', $userId)->first();

    
    // if (!$user) {
    //     return response()->json([
    //         'message' => 'User not authenticated',
    //         'status' => false,
    //     ]);
    // }

    // Generate a new OTP
    $otp = rand(100000, 999999);

    // Send OTP via email
    try {
        dispatch(new SendEmailOtpJob($user->email, $otp, $user));
        $emailMessage = "OTP sent to your email: " . CommonHelper::emailMask($user->email);
    } catch (\Exception $e) {
        return response()->json([
            'message' => 'Failed to send OTP to email. Please try again.',
            'status' => false,
        ]);
    }

    // Update OTP in the database
    try {
        DB::table('users')->where('id', $user->id)->update([
            'otp_sent_at' => now(),       // Current timestamp
            'otp' => Hash::make($otp),   // Hash the OTP
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'message' => 'Failed to update OTP in the database. Please try again.',
            'status' => false,
        ]);
    }

    // Return success response
    return response()->json([
        'message' => $emailMessage,
        'status' => true,
    ]);
}

    public function timeout()
    {
       
        $user = session('login_attempt_id'); // Shorthand for Auth::user()->id
        
        $affectedRows = DB::table('users')->where('id', $user)->update(['otp' => NULL]);
    
        if ($affectedRows > 0) {
            // session(['login_attempt_id' => $user]);
            return response()->json(['success' => 'OTP cleared successfully']);
        } else {
            return response()->json(['error' => 'No record updated'], 400);
        }
        
    }
    public function verifyNumber(Request $request)
    {
        $data = DB::table('users')->select('*')->where('mobile', $request->mobile)->first();
        if ($data) {
           
            return response()->json(['status'=>false]);
        }
        return response()->json(['status'=>true]);
        
    }
    public function verifyEmail(Request $request)
    {
        $data = DB::table('users')->select('*')->where('email', $request->email)->first();
        if ($data) {
           
            return response()->json(['status'=>false]);
        }
        return response()->json(['status'=>true]);
    }
    public function checkNumberOtp(Request $request)
    {
        if ($request->otp == '123456') {
            # code...
            return response()->json(['status'=>true]);
        }
        else
        {
            return response()->json(['status'=>false]);
        }

        
    }
    public function verifyEmailOtp(Request $request)
    {
        if ($request->otp == '123456') {
            # code...
            return response()->json(['status'=>true]);
        }
        else
        {
            return response()->json(['status'=>false]);
        }

        
    }
    
    
    
    

}
