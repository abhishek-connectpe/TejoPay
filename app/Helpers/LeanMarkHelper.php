<?php

namespace App\Helpers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Exception;

class LeanMarkHelper
{
    /**
     * Handle Lean Mark Balance with primary Wallet
     *
     * @param object $data Transaction data
     * @return mixed True on success, error message on failure
     */
    public function handleLeanBalance($data)
    {
        try {
            // Log start of the process
            $this->log('success', 'Starting handleLeanBalance process', [
                'transaction_id' => $data->id,
                'user_id' => $data->user_id,
                'amount' => $data->amount,
                'txn_type' => $data->txn_type ?? 'unknown'
            ]);

            // Validate record exists and is pending
            if (!$this->isValidRecord($data)) {
                $this->log('error', 'Invalid record, data not found', [
                    'transaction_id' => $data->id,
                    'user_id' => $data->user_id
                ]);
                return "Invalid record, data not found";
            }

            // For credit transactions, check if there's enough balance
            if ($data->txn_type === 'cr') {
                $remainingBalance = $this->calculateRemainingLeanBalance($data->user_id);
                
                $this->log('success', 'Lean balance calculated', [
                    'user_id' => $data->user_id,
                    'remaining_balance' => $remainingBalance
                ]);
                
                if ($remainingBalance === false) {
                    $this->log('error', 'No Lean Balance found', [
                        'user_id' => $data->user_id
                    ]);
                    return ResponseHelper::failed("No Lean Balance found.");
                }
                
                if (abs($data->amount) > $remainingBalance) {
                    $this->log('error', 'Lean Amount Balance is less than releasing amount', [
                        'user_id' => $data->user_id,
                        'requested_amount' => abs($data->amount),
                        'available_balance' => $remainingBalance
                    ]);
                    return "Lean Amount Balance is less than releasing amount";
                }
            }

            // Get opening balance
            $openingBalance = $this->getUserBalance($data->user_id);
            $account = $this->getUserAccountNumber($data->user_id);
            
            $this->log('success', 'User account details retrieved', [
                'user_id' => $data->user_id,
                'opening_balance' => $openingBalance,
                'account_number' => $account
            ]);
            
            // Execute stored procedure to handle lean balance
            $this->log('success', 'Calling LeanMarkBalanceJob stored procedure', [
                'transaction_id' => $data->id,
                'user_id' => $data->user_id,
                'amount' => $data->amount
            ]);
            
            DB::select("CALL LeanMarkBalanceJob($data->id, $data->user_id, $data->amount, @outData)");
            
            // Get result from stored procedure
            $results = DB::select('select @outData as outData');
            
            $this->log('success', 'Stored procedure executed', [
                'result' => $results[0]->outData ?? 'No result'
            ]);
            
            // Get closing balance after transaction
            $closingBalance = $this->getUserBalance($data->user_id);
            
            $this->log('success', 'Balance updated', [
                'user_id' => $data->user_id,
                'opening_balance' => $openingBalance,
                'closing_balance' => $closingBalance,
                'difference' => $closingBalance - $openingBalance
            ]);
            
            // Record the transaction
            $this->recordTransaction($data, $openingBalance, $closingBalance, $account);
            
            $this->log('success', 'Lean balance transaction completed successfully', [
                'transaction_id' => $data->id,
                'user_id' => $data->user_id
            ]);
            
            return true;
            
        } catch (Exception $e) {
            // Log error to checkoutlogs table
            $this->log('error', 'Exception in handleLeanBalance', [
                'exception' => $e->getMessage(),
                'data' => json_encode($data),
                'trace' => $e->getTraceAsString()
            ]);
            return "An error occurred: " . $e->getMessage();
        }
    }
    
    /**
     * Check if record exists and is valid
     *
     * @param object $data Transaction data
     * @return bool
     */
    private function isValidRecord($data)
    {
        try {
            $this->log('success', 'Validating transaction record', [
                'transaction_id' => $data->id
            ]);
            
            $count = DB::table('lean_mark_transactions')
                ->where('id', $data->id)
                ->where('status', '0')
                ->count('id');
                
            $valid = $count > 0;
            
            if (!$valid) {
                $this->log('error', 'Record validation failed', [
                    'transaction_id' => $data->id,
                    'reason' => 'Record not found or status is not pending'
                ]);
            }
            
            return $valid;
        } catch (Exception $e) {
            $this->log('error', 'Exception in isValidRecord', [
                'exception' => $e->getMessage(),
                'transaction_id' => $data->id,
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }
    
    /**
     * Calculate remaining lean balance for user
     *
     * @param int $userId
     * @return float|bool Remaining balance or false if no balance found
     */
    private function calculateRemainingLeanBalance($userId)
    {
        try {
            $this->log('success', 'Calculating remaining lean balance', [
                'user_id' => $userId
            ]);
            
            $balances = DB::table('lean_mark_transactions')
                ->select(
                    DB::raw("`user_id`, `txn_type`, sum(`amount`) as amt")
                )
                ->where('user_id', $userId)
                ->where('status', '1')
                ->groupBy('txn_type')
                ->get();
                
            if ($balances->isEmpty()) {
                $this->log('error', 'No balance records found', [
                    'user_id' => $userId
                ]);
                return false;
            }
            
            $drBal = 0;
            $crBal = 0;
            
            foreach ($balances as $row) {
                if ($row->txn_type == "dr") {
                    $drBal = round($row->amt, 2);
                } else if ($row->txn_type == "cr") {
                    $crBal = round($row->amt, 2);
                    $crBal = abs($crBal);
                }
            }
            
            $remainingBalance = round($drBal - $crBal, 2);
            
            $this->log('success', 'Lean balance calculation completed', [
                'user_id' => $userId,
                'dr_total' => $drBal,
                'cr_total' => $crBal,
                'remaining_balance' => $remainingBalance
            ]);
            
            return $remainingBalance;
        } catch (Exception $e) {
            $this->log('error', 'Exception in calculateRemainingLeanBalance', [
                'exception' => $e->getMessage(),
                'user_id' => $userId,
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }
    
    /**
     * Get user's current balance
     *
     * @param int $userId
     * @return float
     */
    private function getUserBalance($userId)
    {
        try {
            $this->log('success', 'Retrieving user balance', [
                'user_id' => $userId
            ]);
            
            $balance = DB::table('users')->where('id', $userId)->value('transaction_amount');
            
            $this->log('success', 'User balance retrieved', [
                'user_id' => $userId,
                'balance' => $balance
            ]);
            
            return $balance;
        } catch (Exception $e) {
            $this->log('error', 'Exception in getUserBalance', [
                'exception' => $e->getMessage(),
                'user_id' => $userId,
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }
    
    /**
     * Get user's account number
     *
     * @param int $userId
     * @return string
     */
    private function getUserAccountNumber($userId)
    {
        try {
            $this->log('success', 'Retrieving user account number', [
                'user_id' => $userId
            ]);
            
            $accountNumber = DB::table('users')->where('id', $userId)->value('account_number');
            
            $this->log('success', 'User account number retrieved', [
                'user_id' => $userId,
                'account_number' => $accountNumber
            ]);
            
            return $accountNumber;
        } catch (Exception $e) {
            $this->log('error', 'Exception in getUserAccountNumber', [
                'exception' => $e->getMessage(),
                'user_id' => $userId,
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }
    
    /**
     * Record transaction in transactions table
     *
     * @param object $data Transaction data
     * @param float $openingBalance
     * @param float $closingBalance
     * @param string $account
     * @return void
     */
  private function recordTransaction($data, $openingBalance, $closingBalance, $account)
{
    try {
        $this->log('success', 'Starting transaction recording', [
            'user_id' => $data->user_id,
            'transaction_id' => $data->id
        ]);

        $txnId = $this->generateUniqueTransactionId();
        $leanData = DB::table('lean_mark_transactions')->where('id', $data->id)->first();

        if (!$leanData) {
            throw new Exception('Lean transaction not found for ID: ' . $data->id);
        }

        $txnData = [
            'user_id' => $data->user_id,
            'txn_id' => $txnId,
            'tr_amount' => $leanData->amount,
            'opening_balance' => $openingBalance,
            'closing_balance' => $closingBalance,
            'remarks' => 'Lean Amount Deduction',
            'tr_narration' => $leanData->amount . ' debited against ' . $txnId,
            'tr_type' => 'dr',
            'tr_date' => now(),
            'tr_total_amount' => -abs($leanData->amount),
            'account_number' => $account,
            'created_at' => now(),
        ];

        DB::table('transactions')->insert($txnData);

        $this->log('success', 'Transaction recorded successfully', [
            'user_id' => $data->user_id,
            'transaction_id' => $txnId,
            'amount' => $leanData->amount,
            'balance_change' => $closingBalance - $openingBalance
        ]);

        Log::info('Transaction recorded', ['txn_id' => $txnId]);
    } catch (Exception $e) {
        $this->log('error', 'Exception in recordTransaction', [
            'exception' => $e->getMessage(),
            'data' => json_encode($data),
            'trace' => $e->getTraceAsString()
        ]);
        throw $e;
    }
}

    
    /**
     * Generate a unique transaction ID
     *
     * @return string
     */
    public function generateUniqueTransactionId()
    {
        try {
            $this->log('success', 'Generating unique transaction ID');
            
            $attempts = 0;
            do {
                $txnId = 'LEAN' . strtoupper(Str::random(10));
                $exists = DB::table('transactions')->where('txn_id', $txnId)->exists();
                $attempts++;
                
                if ($attempts > 5) {
                    $this->log('error', 'Multiple attempts needed to generate unique transaction ID', [
                        'attempts' => $attempts
                    ]);
                }
            } while ($exists && $attempts < 10);
            
            if ($attempts >= 10) {
                throw new Exception("Failed to generate unique transaction ID after 10 attempts");
            }
            
            $this->log('success', 'Unique transaction ID generated', [
                'txn_id' => $txnId,
                'attempts' => $attempts
            ]);
            
            return $txnId;
        } catch (Exception $e) {
            $this->log('error', 'Exception in generateUniqueTransactionId', [
                'exception' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }
    
    /**
     * Log to checkoutlogs table with proper event type
     *
     * @param string $eventType 'success' or 'error'
     * @param string $message Description of the event
     * @param array $context Additional contextual data
     * @return void
     */
    private function log($eventType, $message, $context = [])
    {
        try {
            // Ensure event type is valid for the enum
            $eventType = in_array($eventType, ['success', 'error']) ? $eventType : 'error';
            
            $logData = [
                'event_type' => $eventType,
                'message' => $message,
                'context' => !empty($context) ? json_encode($context) : null,
                'created_at' => now()
            ];
            
            DB::table('checkoutlogs')->insert($logData);
            
            // Also log to Laravel's default logger for visibility in application logs
            if ($eventType === 'error') {
                Log::error($message, $context);
            } else {
                Log::info($message, $context);
            }
        } catch (Exception $e) {
            // If we can't even log the error, we'll at least output it for debugging
            // This would typically be caught by Laravel's error handler
            error_log("Failed to log to checkoutlogs: " . $e->getMessage());
            Log::critical("Failed to log to checkoutlogs", [
                'exception' => $e->getMessage(),
                'original_message' => $message,
                'original_context' => $context
            ]);
        }
    }
}