<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BusinessInfo;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Exception;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{
    /**
     * Handle user login
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function login(Request $request)
    {
        // dd($request->all());
        try {
            // Validate request data
            $validator = Validator::make($request->all(), [
                'email' => 'required|email',
                'password' => 'required',
                'remember' => 'boolean',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => $validator->errors()->first(),
                    'errors' => $validator->errors()
                ], 422);
            }

            // Check if user exists
            $user = User::where('email', $request->email)->first();
            
            if (!$user) {
                return response()->json([
                    'status' => false,
                    'message' => 'You are not registered' 
                ],404);
            }
            
            // dd($user->is_admin == '1');
            // if($user->is_admin == '1'){
            //     return response()->json([
            //         'status' => false,
            //         'message' => 'This is protected route for users',
                    
            //     ],403);
            // }

            // Check password
            if (!Hash::check($request->password, $user->password)) {
                return response()->json([
                    'status' => false,
                    'message' => 'Your password do not match'
                ], 400);
            }

            // Check user status
            if ($user->is_active > 1) {
                $message = $this->getUserStatusMessage($user->is_active);
                return response()->json([
                    'status' => false,
                    'message' => $message
                ], 400);
            }
            
            
             
            
             // Only apply limit for admin users
            if ($user && $user->is_admin == '1') {
                // Count active admin sessions
                $roleId = DB::table('users_roles')->select('role_id')->where('user_id',$user->id)->first();
                
                if($roleId->role_id == '1'){
                      // Delete admin_sessions older than 1 hours
                    DB::table('admin_sessions')
                            ->where('login_at', '<', now()->subHours(4))
                            ->where('role_id',$roleId->role_id)
                            ->delete();
                    $activeAdmins = DB::table('admin_sessions')->where('user_id',$user->id)->count();
                    if ($activeAdmins >= 3) {
                        return response()->json([
                            'status' => false,
                            'message' => '2 admin users are already logged in. Please try again later.'
                        ], 403);
                    }
                    
                }else{
                    DB::table('admin_sessions')
                            ->where('login_at', '<', now()->subHours(4))
                            ->where('role_id',$roleId->role_id)
                            ->delete();
                    $activeAdmins = DB::table('admin_sessions')->where('user_id',$user->id)->count();
                    if ($activeAdmins >= 1) {
                        return response()->json([
                            'status' => false,
                            'message' => 'One users are already logged in. Please try again later.'
                        ], 403);
                    }
                    
                    
                }
               
            }
            
           

            // Begin transaction for login updates
            DB::beginTransaction();
            try {
                // Login successful - create token and update user
                $remember = $request->has('remember') && $request->remember == true;
                Auth::login($user, $remember);

                // Log successful login
                \ActivityLog::addToLog('login', $user->id);

                // Update last login timestamp
                DB::table('users')->where('id', $user->id)->update([
                    'last_login_at' => now(),
                ]);
                
                if ($user->is_admin == '1') {
                    $ip = $request->ip();
                    $location = $this->getLocationFromIp($ip); 
                    $roleId = DB::table('users_roles')->select('role_id')->where('user_id',$user->id)->first();
                    DB::table('admin_sessions')->insert([
                        'user_id' => $user->id,
                        'session_id' => session()->getId(),
                        'ip_address' => $ip,
                        'location' => $location,
                        'role_id' => $roleId->role_id,
                        'login_at' => now(),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                // Generate token for API authentication if using Sanctum
                $token = null;
                if (class_exists('\Laravel\Sanctum\PersonalAccessToken')) {
                    $token = $user->createToken('auth_token')->plainTextToken;
                }
                
                DB::commit();
                
                // Prepare response data
                $data = [
                    'user_id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'is_admin' => $user->is_admin == '1',
                    'last_login_at' => $user->last_login_at
                ];

                // Determine redirect path (for frontend routing, not actual redirect)
                $redirectPath = $user->is_admin == '1' ? '/admin/dashboard' : '/user/dashboard';

                return response()->json([
                    'status' => true,
                    'message' => 'Login successful! Welcome back, ' . $user->name,
                    'data' => $data,
                    'redirect' => $redirectPath,
                    'token' => $token
                ], 200);
            } catch (Exception $e) {
                DB::rollBack();
                Log::error('Login transaction failed: ' . $e->getMessage());
                throw $e;
            }
        } catch (Exception $e) {
            Log::error('Login error: ' . $e->getMessage());
            return response()->json([
                'status' => false,
                'message' => 'An error occurred during login. Please try again'.$e->getMessage()
            ], 500);
        }
    }
    
    
    // show admin login form 
    
    
    public function showadminloginform(){
        return view('auth.adminlogin');
    }
    
    
    public function adminlogin(Request $request)
    {
        // dd($request->all());
        try {
            // Validate request data
            $validator = Validator::make($request->all(), [
                'email' => 'required',
                'password' => 'required',
                'remember' => 'boolean',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => $validator->errors()->first(),
                    'errors' => $validator->errors()
                ], 422);
            }

            // Check if user exists
            $user = User::where('email', $request->email)->first();

            if (!$user) {
                return response()->json([
                    'status' => false,
                    'message' => 'Your email is not registered'
                ], 404);
            }
            
            if($user->is_admin !== '1'){
                return response()->json([
                    'status' => false,
                    'message' => 'You are not admin. Only admin can login',
                
                ],403);
            }

            // Check password
            if (!Hash::check($request->password, $user->password)) {
                return response()->json([
                    'status' => false,
                    'message' => 'Your password do not match'
                ], 400);
            }

            // Check user status
            if ($user->is_active > 1) {
                $message = $this->getUserStatusMessage($user->is_active);
                return response()->json([
                    'status' => false,
                    'message' => $message
                ], 400);
            }
            
            
             
            
             // Only apply limit for admin users
            if ($user && $user->is_admin == '1') {
                // Count active admin sessions
                
                 // Delete admin_sessions older than 1 hours
                    DB::table('admin_sessions')
                        ->where('login_at', '<', now()->subHours(4))
                        ->delete();
                $activeAdmins = DB::table('admin_sessions')->count();
                if ($activeAdmins >= 4) {
                    return response()->json([
                        'status' => false,
                        'message' => '4 admin users are already logged in. Please try again later.'
                    ], 403);
                }
            }
            
           

            // Begin transaction for login updates
            DB::beginTransaction();
            try {
                // Login successful - create token and update user
                $remember = $request->has('remember') && $request->remember == true;
                Auth::login($user, $remember);

                // Log successful login
                \ActivityLog::addToLog('login', $user->id);

                // Update last login timestamp
                DB::table('users')->where('id', $user->id)->update([
                    'last_login_at' => now(),
                ]);
                
                if ($user->is_admin == '1') {
                    $ip = $request->ip();
                    $location = $this->getLocationFromIp($ip); // You can implement this with a geoip package or API
                    DB::table('admin_sessions')->insert([
                        'user_id' => $user->id,
                        'session_id' => session()->getId(),
                        'ip_address' => $ip,
                        'location' => $location,
                        'login_at' => now(),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                // Generate token for API authentication if using Sanctum
                $token = null;
                if (class_exists('\Laravel\Sanctum\PersonalAccessToken')) {
                    $token = $user->createToken('auth_token')->plainTextToken;
                }
                
                DB::commit();
                
                // Prepare response data
                $data = [
                    'user_id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'is_admin' => $user->is_admin == '1',
                    'last_login_at' => $user->last_login_at
                ];

                // Determine redirect path (for frontend routing, not actual redirect)
                $redirectPath = $user->is_admin == '1' ? '/admin/dashboard' : '/admin/dashboard';

                return response()->json([
                    'status' => true,
                    'message' => 'Login successful! Welcome back, ' . $user->name,
                    'data' => $data,
                    'redirect' => $redirectPath,
                    'token' => $token
                ], 200);
            } catch (Exception $e) {
                DB::rollBack();
                Log::error('Login transaction failed: ' . $e->getMessage());
                throw $e;
            }
        } catch (Exception $e) {
            Log::error('Login error: ' . $e->getMessage());
            return response()->json([
                'status' => false,
                'message' => 'An error occurred during login. Please try again'.$e->getMessage()
            ], 500);
        }
    }

    /**
     * Handle user registration
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function signup(Request $request)
    {
        try {
            // Validate input
            $validator = Validator::make($request->all(), [
                'full_name' => 'required|string|max:255',
                'email' => 'required|string|email|max:255|unique:users,email',
                'password' => 'required|string|min:6',
            ], [
                'email.unique' => 'This email is already registered. Please login instead.'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => $validator->errors()->first(),
                    'errors' => $validator->errors()
                ], 422);
            }

            // Begin transaction for user creation
            DB::beginTransaction();
            try {
                // Create the user
                $user = User::create([
                    'name' => $request->full_name,
                    'email' => $request->email,
                    'password' => Hash::make($request->password),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                
                DB::commit();

                // Log the user in automatically
                $loginRequest = new Request([
                    'email' => $request->email,
                    'password' => $request->password,
                    'remember' => $request->has('remember') ? $request->remember : false
                ]);

                return $this->login($loginRequest);
            } catch (Exception $e) {
                DB::rollBack();
                Log::error('Signup transaction failed: ' . $e->getMessage());
                throw $e;
            }
        } catch (Exception $e) {
            Log::error('Signup error: ' . $e->getMessage());
            return response()->json([
                'status' => false,
                'message' => 'An error occurred during registration. Please try again.'
            ], 500);
        }
    }

    /**
     * Get a message for different user statuses
     *
     * @param int $status
     * @return string
     */
    private function getUserStatusMessage($status)
    {
        switch ($status) {
            case 2:
                return 'Your account has been suspended. Please contact support.';
            case 3:
                return 'Your account is pending verification. Please check your email.';
            case 4:
                return 'Your account has been deactivated. Please contact support.';
            default:
                return 'Your account is not active. Please contact support.';
        }
    }

    /**
     * Handle user logout
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function logout(Request $request)
    {
        try {
            // Log the user's logout action
            $currentSessionId = session()->getId();
            dd($currentSessionId);
            if (Auth::check()) {
                \ActivityLog::addToLog('logout', Auth::id());
                
                // Revoke tokens if using Sanctum
                if (class_exists('\Laravel\Sanctum\PersonalAccessToken')) {
                    $request->user()->tokens()->delete();
                }
            }
            
            $adminSession = DB::table('admin_sessions')
        ->where('user_id', Auth::id())
        ->where(function($q) use ($currentSessionId) {
            $q->where('session_id', $currentSessionId)
              ->orWhereNull('session_id'); // fallback
        })
        
        ->orderBy('login_at', 'asc') // optional: oldest first
        ->first();

    // Delete that record if it exists
    if ($adminSession) {
        DB::table('admin_sessions')->where('id', $adminSession->id)->where('user_id', Auth::id())->delete();
    }
            
            // Logout the user
            Auth::logout();
            
            // Clear session data
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            
            return response()->json([
                'status' => true,
                'message' => 'You have been successfully logged out.'
            ]);
        } catch (Exception $e) {
            Log::error('Logout error: ' . $e->getMessage());
            return response()->json([
                'status' => false,
                'message' => 'An error occurred during logout. Please try again.'
            ], 500);
        }
    }
    
    private function getLocationFromIp($ip)
    {
        try {
            $response = @file_get_contents("https://ipinfo.io/{$ip}/json");
            if ($response) {
                $data = json_decode($response, true);
                $city = $data['city'] ?? '';
                $region = $data['region'] ?? '';
                $country = $data['country'] ?? '';
                $loc = $data['loc'] ?? '';
                $org = $data['org'] ?? '';
                return trim("$city, $region, $country ($org) [$loc]");
            }
        } catch (\Exception $e) {}
        return $ip;
    }
}