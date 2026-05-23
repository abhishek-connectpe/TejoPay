<?php

namespace App\Http\Controllers;

use App\Helpers\GroscopeHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class RafiFinTechController extends Controller
{
    /**
     * Create an order in the Rafi system
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function createOrder(Request $request)
    {
        // Validate request data
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|integer',
            'order_ref_id' => 'required|string',
            'contact_id' => 'required|string',
            'amount' => 'required|numeric',
            'mode' => 'sometimes|string|in:IMPS,NEFT,RTGS',
            'client_ref_id' => 'sometimes|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        // Prepare order data
        $orderData = [
            'user_id' => $request->input('user_id'),
            'order_ref_id' => $request->input('order_ref_id'),
            'contact_id' => $request->input('contact_id'),
            'amount' => $request->input('amount'),
            'mode' => $request->input('mode', 'IMPS'),
            'client_ref_id' => $request->input('client_ref_id', uniqid('ref_')),
        ];

        // Create purpose object if it's sent as separate field
        if ($request->has('purpose')) {
            $orderData['amount'] = [
                'amount' => $orderData['amount'],
                'purpose' => $request->input('purpose', 'OTHERS')
            ];
        } else {
            // If purpose is not separate, wrap amount in object
            $orderData['amount'] = [
                'amount' => $orderData['amount'],
                'purpose' => 'OTHERS'
            ];
        }

        // Create order using RafiHelper
        $rafiHelper = new RafiHelper();
        $response = $rafiHelper->createOrder($orderData);

        // Return the response
        return response()->json($response);
    }
}