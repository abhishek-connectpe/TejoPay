<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TransferData;
use App\Models\User;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use DataTables;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class TransferDataController extends Controller
{
    /**
     * Display transfer and return data view
     */
    public function index()
    {
        return view('admin.reports.transfer_return');
    }

    /**
     * Fetch transfer and return data for DataTables
     */
    public function fetch(Request $request)
    {
        $data = TransferData::with(['fromUser', 'toUser', 'service'])->select('transfer_data.*');

        // Apply filters
        if ($request->filled('searchText')) {
            $searchText = $request->searchText;
            $data->where(function($query) use ($searchText) {
                $query->whereHas('fromUser', function($q) use ($searchText) {
                    $q->where('name', 'like', "%{$searchText}%")
                      ->orWhere('email', 'like', "%{$searchText}%");
                })
                ->orWhereHas('toUser', function($q) use ($searchText) {
                    $q->where('name', 'like', "%{$searchText}%")
                      ->orWhere('email', 'like', "%{$searchText}%");
                });
            });
        }

        if ($request->filled('from')) {
            $data->whereDate('created_at', '>=', $request->from);
        }

        if ($request->filled('to')) {
            $data->whereDate('created_at', '<=', $request->to);
        }

        if ($request->filled('status')) {
            $data->where('status', $request->status);
        }

        if ($request->filled('transaction_type')) {
            $data->where('transaction_type', $request->transaction_type);
        }

        return DataTables::of($data)
            ->addIndexColumn()
            ->make(true);
    }

    /**
     * Create a new transfer
     */
    public function createTransfer(Request $request)
    {
        // dd($request->all());

        // Validate request
        $validated = $request->validate([
            'to_user_id' => 'required|exists:users,id',
            'data_amount' => 'required|numeric|min:1',
            
            'reason' => 'nullable|string|max:500',
        ]);
        
        if($request->transfer_method === 'mw'){
            try {
            DB::beginTransaction();
            
            // Get user info and validate the service is available for this user
            $userName = DB::table('users')->where('id', $validated['to_user_id'])->value('name');
           
            
            // Fetch opening balance
            $userService = DB::table('users')
                ->where('id', $validated['to_user_id']) 
                ->first();
                
            if (!$userService) {
                throw new \Exception('User does not have an active service account');
            }
            
            $openingBalance = $userService->transaction_amount;

            // Create transfer record
            $transfer = new TransferData();
            $transfer->transaction_type = 'transfer';
            $transfer->user_id = $validated['to_user_id'];
            $transfer->user_name = $userName;
            $transfer->amount = $validated['data_amount'];
            $transfer->service_id = 'Primary Wallet';
            $transfer->remark = $validated['reason'];
            $transfer->status = 'approved';
            $transfer->save();

            // Update transaction_amount in user_services table
            $increment = DB::table('users')
                ->where('id', $validated['to_user_id'])
                ->increment('transaction_amount', $validated['data_amount']);
                
            // Get closing balance after update
            $closingBalance = DB::table('users')->where('id' , $validated['to_user_id'])
                ->value('transaction_amount');

            // Add transaction record
            if ($increment) {
                $transaction_id = $this->generateUniqueTxnId();
                DB::table('transactions')->insert([
                    'txn_id' => $transaction_id,
                    'user_id' => $validated['to_user_id'],
                    'account_number' => $userService->account_number,
                    'tr_total_amount' => $validated['data_amount'],
                    'tr_amount' => $validated['data_amount'],
                    'tr_fee' => 0,
                    'tr_tax' => 0,
                    'tr_type' => 'cr',
                    'tr_date' => now(),
                    'tr_identifiers' => 'data_transfer_credit',
                    'tr_narration' => $validated['data_amount'] . ' credited against '. $transaction_id,
                    'opening_balance' => $openingBalance,
                    'closing_balance' => $closingBalance,
                    'remarks' => $validated['reason'],
               
                    'fee_rate' => 0,
                ]);
                
                DB::commit();
                return response()->json([
                    'status' => 'success',
                    'message' => 'Data transfer has been successfully processed!',
                    'data' => $transfer
                ]);
            } else {
                throw new \Exception('Unable to update transaction amount');
            }
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Transfer creation failed: ' . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'An error occurred while processing the transfer: ' . $e->getMessage(),
            ], 500);
        }
            
            
            
            
        }else if($request->transfer_method === 'pw') {
            
            //here are the code for the transfer from the payout wallet
            
            // dd('pw');
            
            
            
            
            
            try {
            DB::beginTransaction();
            
            // Get user info and validate the service is available for this user
            $userName = DB::table('users')->where('id', $validated['to_user_id'])->value('name');
           
            
            // Fetch opening balance
            $userService = DB::table('user_services')
                ->where('user_id', $validated['to_user_id']) 
                ->where('is_api_enable','1')
                ->first();
                
            if (!$userService) {
                throw new \Exception('User does not have an active service account');
            }
            
            $openingBalance = $userService->transaction_amount;

            // Create transfer record
            $transfer = new TransferData();
            $transfer->transaction_type = 'transfer';
            $transfer->user_id = $validated['to_user_id'];
            $transfer->user_name = $userName;
            $transfer->amount = $validated['data_amount'];
            $transfer->service_id = 'Payout Wallet';
            $transfer->remark = $validated['reason'];
            $transfer->status = 'approved';
            $transfer->save();

            // Update transaction_amount in user_services table
            $increment = DB::table('user_services')
                ->where('user_id', $validated['to_user_id'])
                ->where('is_api_enable','1')
                ->increment('transaction_amount', $validated['data_amount']);
                
            // Get closing balance after update
            $closingBalance = DB::table('user_services')->where('user_id' , $validated['to_user_id'])->where('is_api_enable','1')
                ->value('transaction_amount');

            // Add transaction record
            if ($increment) {
                $transaction_id = $this->generateUniqueTxnId();
                DB::table('transactions')->insert([
                    'txn_id' => $transaction_id,
                    'user_id' => $validated['to_user_id'],
                    'account_number' => $userService->service_account_number,
                    'tr_total_amount' => $validated['data_amount'],
                    'tr_amount' => $validated['data_amount'],
                    'tr_fee' => 0,
                    'tr_tax' => 0,
                    'tr_type' => 'cr',
                    'tr_date' => now(),
                    'tr_identifiers' => 'data_transfer_credit_in_payout',
                    'tr_narration' => $validated['data_amount'] . ' credited against '. $transaction_id,
                    'opening_balance' => $openingBalance,
                    'closing_balance' => $closingBalance,
                    'remarks' => $validated['reason'],
               
                    'fee_rate' => 0,
                ]);
                
                DB::commit();
                return response()->json([
                    'status' => 'success',
                    'message' => 'Data transfer has been successfully processed!',
                    'data' => $transfer
                ]);
            } else {
                throw new \Exception('Unable to update transaction amount');
            }
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Transfer creation failed: ' . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'An error occurred while processing the transfer: ' . $e->getMessage(),
            ], 500);
        }
        
        
            
        }else{
            return response()->json([
                'message'=>'Please select the transfer method',
                
                ]);
        }

        
    }

    /**
     * Create a new return
     */
    public function createReturn(Request $request)
    {
        // dd($request->all());
        // Validate request
        $validated = $request->validate([
            'to_user_id' => 'required|exists:users,id',
            'data_amount' => 'required|numeric|min:1',
         
            'reason' => 'nullable|string|max:500',
        ]);

        if($request->transfer_method === 'mw'){
             try {
            DB::beginTransaction();

            // Get user info
            $userName = DB::table('users')->where('id', $validated['to_user_id'])->value('name');
            $accountNumber = DB::table('users')->where('id', $validated['to_user_id'])->value('account_number');

            // Fetch opening balance and validate the service
            $userService = DB::table('users')
                ->where('id', $validated['to_user_id'])
                ->first();
                
            if (!$userService) {
                throw new \Exception('User does not have an active service account');
            }
            
            $openingBalance = $userService->transaction_amount;
            
            // Check if sufficient balance exists
            // if ($openingBalance < $validated['data_amount']) {
            //     throw new \Exception('Insufficient balance for return operation');
            // }

            // Create return record
            $return = new TransferData();
            $return->transaction_type = 'return';
            $return->user_id = $validated['to_user_id'];
            $return->user_name = $userName;
            $return->amount = $validated['data_amount'];
            $return->service_id = 'Primary Balance';
            $return->remark = $validated['reason'];
            $return->status = 'approved';
            $return->save();

            $transaction_id = $this->generateUniqueTxnId();
            
            // Update balance
            $decrement = DB::table('users')
                ->where('id', $validated['to_user_id'])
               
                ->decrement('transaction_amount', $validated['data_amount']);

            // Get closing balance
            $closingBalance = DB::table('users')
                ->where('id', $validated['to_user_id'])
           
                ->value('transaction_amount');

            // Add transaction record
            if ($decrement) {
                DB::table('transactions')->insert([
                    'txn_id' => $transaction_id,
                    'user_id' => $validated['to_user_id'],
                    'account_number' => $accountNumber,
                    'tr_total_amount' => '-'.$validated['data_amount'],
                    'tr_amount' => $validated['data_amount'],
                    'tr_fee' => 0,
                    'tr_tax' => 0,
                    'tr_type' => 'dr',
                    'tr_date' => now(),
                    'tr_identifiers' => 'return_data_deduction',
                    'tr_narration' => $validated['data_amount'] . ' debited against '. $transaction_id,
                    'opening_balance' => $openingBalance,
                    'closing_balance' => $closingBalance,
                    'remarks' => $validated['reason'],
                   
                    'fee_rate' => 0,
                ]);
                
                DB::commit();
                return response()->json([
                    'status' => 'success',
                    'message' => 'Data return has been successfully processed!',
                    'data' => $return
                ]);
            } else {
                throw new \Exception('Unable to update transaction amount');
            }
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Return creation failed: ' . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'An error occurred while processing the return: ' . $e->getMessage(),
            ], 500);
        }
            
        }else if($request->transfer_method === 'pw'){
            // here are the code for the payout wallet
            // dd('pauout wallet');
            
            
            
            
            
            
            
            
             try {
            DB::beginTransaction();
            
            // dd($validated['data_amount']);

            // Get user info
            $userName = DB::table('users')->where('id', $validated['to_user_id'])->value('name');
            $accountNumber = DB::table('users')->where('id', $validated['to_user_id'])->value('account_number');

            // Fetch opening balance and validate the service
            // dd($validated['to_user_id']);
            $userService = DB::table('user_services')
                ->where('user_id', $validated['to_user_id'])
                ->where('is_api_enable','1')
                ->first();
                
            if (!$userService) {
                throw new \Exception('User does not have an active service account');
            }
            
            $openingBalance = $userService->transaction_amount;
            
            // Check if sufficient balance exists
            // if ($openingBalance < $validated['data_amount']) {
            //     throw new \Exception('Insufficient balance for return operation');
            // }

            // Create return record
            $return = new TransferData();
            $return->transaction_type = 'return';
            $return->user_id = $validated['to_user_id'];
            $return->user_name = $userName;
            $return->amount = $validated['data_amount'];
            $return->service_id = 'Primary Balance';
            $return->remark = $validated['reason'];
            $return->status = 'approved';
            $return->save();

            $transaction_id = $this->generateUniqueTxnId();
            
            // Update balance
            $decrement = DB::table('user_services')
                ->where('user_id', $validated['to_user_id'])
                ->where('is_api_enable','1')
               
                ->decrement('transaction_amount', $validated['data_amount']);

            // Get closing balance
            $closingBalance = DB::table('user_services')
                ->where('user_id', $validated['to_user_id'])
                ->where('is_api_enable','1')
           
                ->value('transaction_amount');

            // Add transaction record
            if ($decrement) {
                DB::table('transactions')->insert([
                    'txn_id' => $transaction_id,
                    'user_id' => $validated['to_user_id'],
                    'account_number' => $accountNumber,
                    'tr_total_amount' => '-'.$validated['data_amount'],
                    'tr_amount' => $validated['data_amount'],
                    'tr_fee' => 0,
                    'tr_tax' => 0,
                    'tr_type' => 'dr',
                    'tr_date' => now(),
                    'tr_identifiers' => 'return_data_deduction',
                    'tr_narration' => $validated['data_amount'] . ' debited against '. $transaction_id,
                    'opening_balance' => $openingBalance,
                    'closing_balance' => $closingBalance,
                    'remarks' => $validated['reason'],
                   
                    'fee_rate' => 0,
                ]);
                
                DB::commit();
                return response()->json([
                    'status' => 'success',
                    'message' => 'Data return has been successfully processed!',
                    'data' => $return
                ]);
            } else {
                throw new \Exception('Unable to update transaction amount');
            }
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Return creation failed: ' . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'An error occurred while processing the return: ' . $e->getMessage(),
            ], 500);
        }
            
            
            
            
            
            
            
            
            
            
            
            
        }else{
            return response()->json([
                'message'=>'Please select the transfer return method',
                ]);
        }
    }

    /**
     * Get transaction details
     */
    public function getDetails($id)
    {
        try {
            $transaction = TransferData::with(['fromUser', 'toUser', 'service'])
                ->findOrFail($id);
            
            return response()->json([
                'status' => 'success',
                'data' => $transaction
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Transaction not found.'
            ], 404);
        }
    }

    /**
     * Retry a failed transaction
     */
    public function retryTransaction($id)
    {
        try {
            DB::beginTransaction();

            $transaction = TransferData::findOrFail($id);
            
            if ($transaction->status !== 'failed') {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Only failed transactions can be retried.'
                ], 400);
            }

            // Update transaction status
            $transaction->status = 'completed';
            $transaction->save();

            // Logic to retry would depend on transaction type
            // Implementation would go here
            
            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Transaction has been successfully retried!',
                'data' => $transaction
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Transaction retry failed: ' . $e->getMessage());
            
            return response()->json([
                'status' => 'error',
                'message' => 'An error occurred while retrying the transaction: ' . $e->getMessage(),
            ], 500);
        }
    }
    
    /**
     * Get active users
     */
    public function Users()
    {
        $users = DB::table('users')
           ->select('id', 'name', 'email', 'mobile' , 'transaction_amount')
            ->where('is_active', 1)
            ->get();

        return response()->json($users);
    }

    /**
     * Get available services
     */

    /**
     * Generate a unique transaction ID
     */
    private function generateUniqueTxnId(): string
    {
        do {
            $txnId = 'TXN' . strtoupper(Str::random(8));
        } while (
            DB::table('transactions')->where('txn_id', $txnId)->exists() ||
            DB::table('transactions')->where('txn_ref_id', $txnId)->exists()
        );

        return $txnId;
    }
}