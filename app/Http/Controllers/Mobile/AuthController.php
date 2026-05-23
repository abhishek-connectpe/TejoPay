<?php

namespace App\Http\Controllers\Mobile;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Validations\UserValidation;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
// use Illuminate\Http\Request;
use CommonHelper;
use Illuminate\Auth\Events\Registered;
use DB;
use Illuminate\Support\Facades\DB as FacadesDB;

class AuthController extends Controller
{
     /**
     * Handle the user registration.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function signUp(Request $request)
    {
        // Validate request data
        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'mobile' => 'required|digits_between:10,15|unique:users,mobile',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            // Create user
            $user = User::create([
                'name' => $request->first_name . ' ' . $request->last_name,
                'email' => $request->email,
                'mobile' => $request->mobile,
                'account_number' => $this->generateAccountNumber(),
                'is_profile_updated' => 1,
                'is_active' => 0,
                'password' => Hash::make($request->password),
            ]);

            // Log activity (if applicable)
            // \ActivityLog::addToLog('signup', $user->id);

            return response()->json([
                'status' => true,
                'message' => 'User registered successfully',
                'data' => $user,
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Registration failed',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Generate a new account number.
     *
     * @return string
     */
    private function generateAccountNumber()
    {
        return 'ACC' . uniqid();
    }

    /**
     * Create a Virtual Account Number (VAN).
     *
     * @param int $user_id
     * @return \Illuminate\Http\JsonResponse
     */
    public function createVan($user_id)
    {
        $user = User::find($user_id);

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found',
            ], 404);
        }

        $mobile = $user->mobile;
        $name = $user->name;

        // External API call parameters
        $url = 'https://app.payscope.in/api/van/createVan';
        $parameter = [
            'token' => 'WnDn6yEcOOBc0rcqa8xtDwipKJA4yj',
            'vanAccount' => 'ZGROSC1' . $mobile,
        ];
        $header = ['Content-Type: application/json'];

        // Call external API
        $result = $this->callExternalApi($url, $parameter, $header);
        $response = json_decode($result);

        if (isset($response->statuscode) && $response->statuscode == "TXN") {
            // Insert VAN details into the database
            FacadesDB::table('user_van_accounts')->insert([
                'user_id' => $user_id,
                'customer_id' => 'CUS' . $user_id,
                'account_holder_name' => $name,
                'account_id' => $response->data->vanAccount,
                'account_number' => $response->data->vanAccount,
                'ifsc' => $response->data->ifsc,
                'bank_name' => $response->data->bankName,
                'account_number_prefix' => 'ZGROSC',
                'status' => 1,
            ]);

            return response()->json([
                'status' => true,
                'message' => 'VAN created successfully',
            ], 200);
        }

        return response()->json([
            'status' => false,
            'message' => 'Failed to create VAN',
            'error' => $response->message ?? 'Unknown error',
        ], 500);
    }

    /**
     * Helper method to call external APIs.
     *
     * @param string $url
     * @param array $params
     * @param array $headers
     * @return string
     */
    private function callExternalApi($url, $params, $headers)
    {
        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($params));
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $response = curl_exec($ch);
        curl_close($ch);

        return $response;
    }
}
