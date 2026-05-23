<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use App\Models\User;
use Validations\UserValidation;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use CommonHelper;
use Illuminate\Auth\Events\Registered;
use DB;
class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;

    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
    protected $redirectTo = '/home';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
    }


    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return \App\Models\User
     */
    protected function create(array $data)
    {
        return  User::create([
            'name' => $data['first_name'].' '.$data['last_name'],
            'email' => $data['email'],
            'account_number' => CommonHelper::newWalletNumber(),
            'mobile' => $data['mobile'],
            'is_profile_updated' => '1',
            'password' => Hash::make($data['password']),
        ]);
    }

    // public function signUp(Request $request)
    // {
    //     $validation = new UserValidation($request);
    //     $validator   = $validation->signUp();
    //     $validator->after(function($validator) use ($request){
    //         if(!empty($request['g-recaptcha-response'])){
    //             $Return = CommonHelper::getCaptcha($request['g-recaptcha-response']);
    //             if($Return->success == false){
    //                 $validator->errors()->add('message','Your are a robot');
    //             }
    //         }
    //     });
    //     if($validator->fails()){
    //         $this->message=$validator->errors();

    //     }else{
    //         $email = trim($request->email);
    //         $mobile = trim($request->mobile, '-');
    //         $mobile = trim($mobile, '+');
    //         $name = $request->first_name.' '.$request->last_name;
    //         $user = User::create([
    //             'name' => $request->first_name.' '.$request->last_name,
    //             'email' =>  $email,
    //             'account_number' => CommonHelper::newWalletNumber(),
    //             'mobile' => $mobile,
    //             'is_profile_updated' => '1',
    //             'is_active' => '0',
    //             'password' => Hash::make($request->password),
    //         ]);

    //       $insertedUserId = $user->id;
    //         //$user->sendEmailVerificationNotification();
    //         if($user){
    //             //$this->createVan($mobile,$user->id,$name);
    //             \ActivityLog::addToLog('signup' , $user->id);
    //             //event(new Registered($user));

    //             $this->status   = true;
    //             $this->modalStatus = true;
    //             $this->modal    = false;
    //             $this->alert    = false;
    //             $this->message  = "Sign Up Successfully";
    //             $this->redirect    = 'login';
    //             return $this->populateresponse();
    //         }else{
    //             $validator->errors()->add('message','Some Error');
    //         }

    //     }

    //     return response()->json(
    //         $this->populate([
    //             'message'   => $this->message,
    //             'status'    => false,
    //             'data'      => $this->message
    //         ])
    //     );
    // }
    public function signUp(Request $request)
{
    $validation = new UserValidation($request);
    $validator = $validation->signUp();

    if ($validator->fails()) {
        $this->message = $validator->errors();
    } else {
        $email = trim($request->email);
        $mobile = trim($request->mobile, '-');
        $mobile = trim($mobile, '+');
        $name = $request->first_name . ' ' . $request->last_name;

        $user = User::create([
            'name' => $request->first_name . ' ' . $request->last_name,
            'email' => $email,
            'account_number' => CommonHelper::newWalletNumber(),
            'mobile' => $mobile,
            'is_profile_updated' => '1',
            'is_active' => '0',
            'password' => Hash::make($request->password),
        ]);

        $insertedUserId = $user->id;

        if ($user) {
            \ActivityLog::addToLog('signup', $user->id);

            $this->status = true;
            $this->modalStatus = true;
            $this->modal = false;
            $this->alert = false;
            $this->message = "Sign Up Successfully";
            $this->redirect = 'login';
            return $this->populateresponse();
        } else {
            $validator->errors()->add('message', 'Some Error');
        }
    }

    return response()->json(
        $this->populate([
            'message' => $this->message,
            'status' => false,
            'data' => $this->message
        ])
    );
}

    
    public function createVan($user_id){
        
        $data = [
            'method' => 'Van',
            'response' => $user_id
        ];

        DB::table('eko_callbacks')->insert($data);
        
        
        
      $userData = DB::table('users')
            ->where('id', $user_id)
            ->first(['mobile','name']);  
            
      $mobile = @$userData->mobile;
      $name   = @$userData->name;
      $url = 'https://app.payscope.in/api/van/createVan';  
      $parameter['token'] = 'WnDn6yEcOOBc0rcqa8xtDwipKJA4yj';    
      $parameter['vanAccount'] = 'ZGROSC1'.$mobile;    
      $header = array('Content-Type: application/json' );
      $result = CommonHelper::curl($url, "POST", json_encode($parameter), $header, "no");
     
      $response = json_decode($result['response']);
      
         
      
      
      if(isset($response->statuscode) && $response->statuscode == "TXN"){
          
          $insert['user_id']              = $user_id;
          $insert['customer_id']          = 'CUS'.$user_id;
          $insert['account_holder_name']  = $name;
          $insert['account_id']           = $response->data->vanAccount;
          $insert['account_number']       = $response->data->vanAccount;
          $insert['ifsc']                 = $response->data->ifsc;
          $insert['bank_name']             = $response->data->bankName;
          $insert['account_number_prefix'] = 'ZGROSC';
          $insert['status'] = '1';

         \DB::table('user_van_accounts')->insert($insert);
         return response()->json(['status'=>'success', 'message'=> "Van Created Successfully."]); 
      }else{
          
        return response()->json(['status'=>'TXF', 'message'=> "Something went wrong"]);  
      }
      
        
    }
}
