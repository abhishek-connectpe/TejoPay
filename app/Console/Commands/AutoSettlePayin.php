<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Jobs\PrimaryFundCredit;
use Illuminate\Support\Str;

class AutoSettlePayin extends Command
{
    protected $signature = 'autosettlement:payin';
    protected $description = 'Auto settlement Payin Orders';

    public function handle()
    {
        $this->info('Auto Settlement Started...');
        
        \Log::info("Auto Settlement started");
        
        // dd(1);


        try {
            $time = 30; 
            $eligibleUsers = DB::table('kavach_payins')
            ->select('user_id')
            ->where('is_auto_settlement', '0')
            ->where('status', 'SUCCESS')
            ->where('user_id', '!=', '')
            // ->whereDate('created_at', '<', today())
            ->where('created_at', '<', now()->subHours(4))
            ->distinct()
            ->get();
            
            // dd($eligibleUsers);
            $count = 0;

            if ($eligibleUsers->isEmpty()) {
                $this->info('No pending settlements found.');
                return 0;
            }
            // dd($eligibleUsers);

            foreach ($eligibleUsers as $user) {
                // dd($user);
                $userId = $user->user_id;
                $cutoffTime = Carbon::now()->subMinutes($time);

                
                $alreadySettled = DB::table('user_settlements')
                    ->where('user_id', $userId)
                    ->where('created_at', '>', $cutoffTime)
                    ->exists();

                if ($alreadySettled) {
                    continue;
                }

                
                    $totalAmount = DB::table('kavach_payins')
                    ->where('user_id', $userId)
                    ->where('status', 'SUCCESS')
                    ->where('is_auto_settlement', '0')
                    //  ->whereDate('created_at', '<', today())
                    ->where('created_at', '<', now()->subHours(4))
                    ->sum('net_amount');

                    $totalPaidAmount = DB::table('kavach_payins')
                    ->where('user_id', $userId)
                    ->where('status', 'SUCCESS')
                    ->where('is_auto_settlement', '0')
                    //  ->whereDate('created_at', '<', today())
                    ->where('created_at', '<', now()->subHours(4))
                    ->sum('amount');

                    // dd($totalAmount);
                    $fee = DB::table('kavach_payins')
                    ->where('user_id', $userId)
                    ->where('status', 'SUCCESS')
                    ->where('is_auto_settlement', '0')
                    //  ->whereDate('created_at', '<', today())
                    ->where('created_at', '<', now()->subHours(4))
                    ->sum('fee');
                    
                    $tax = DB::table('kavach_payins')
                    ->where('user_id', $userId)
                    ->where('status', 'SUCCESS')
                    ->where('is_auto_settlement', '0')
                    // ->whereDate('created_at', '<', today())
                    ->where('created_at', '<', now()->subHours(4))
                    ->sum('tax');
                    
                // dd($totalAmount);

                if ($totalAmount <= 0) {
                    continue;
                }

               
                $user = DB::table('users')->where('id', $userId)->first();
                
                if (!$user) {
                    continue;
                }

               
                DB::beginTransaction();
                try {
                   
                    
                //   $schemeId = DB::table('user_config')
                //     ->select('scheme_id')
                //     ->where('user_id', $userId)
                //     ->first();
                
                // if ($schemeId) {
                //     $scheme = DB::table('scheme_rules')
                //         ->where('service_id', 'srv_162607709190')
                //         ->where('scheme_id', (int) $schemeId->scheme_id)
                //         ->where('is_active', '1')
                //         ->where('start_value', '<=', $totalAmount)
                //         ->where('end_value', '>=', $totalAmount)
                //         ->orderBy('id', 'desc')
                //         ->first();
                
                //     // dd($scheme);
                // } else {
                //     return response()->json([
                //         'message' => 'scheme is not defined yet for user id'. $userId,
                        
                //     ]);
                // }
                
                 
                    // $feePercent = $scheme->fee;
                
                    // $taxPercent = 18; 
                    
                    
                    
                    // if(!$scheme->fee){
                    //     return response()->json([
                            
                    //         'message'=>'fee not dedected'
                            
                    //     ]);
                    // }
                    // $fee = 0;
                    // $tax = 0;
                    // $netAmount = 0;
                    
                    // if($scheme->type == 'percent'){
                    //     $fee = ($totalAmount * $feePercent) / 100;
                    //     $tax = ($fee * $taxPercent) / 100;
                    //     $netAmount = $totalAmount - ($fee + $tax);
                    // }else if($scheme->type == 'fixed'){
                    //     $fee = $feePercent;
                    //     $taxPercentcal = $totalAmount - $fee;
                    //     $tax = ($taxPercentcal * $taxPercent) / 100;
                    //     $netAmount = $totalAmount - ($fee + $tax);


                    // }else{
                    //     return response()->json([
                    //         'message' => 'scheme type is not defined',
                    //         'status' => false,
                    //     ]);
                    // }
                    
                    
                    // dd($netAmount);
                
                   
                    $newPayingBalance = $user->paying_wallet_amount - $totalAmount;
                    // dd($newPayingBalance);
                    if ($newPayingBalance < 0) $newPayingBalance = 0;
                
                    
                    $newPrimaryBalance = $user->transaction_amount + $totalAmount;
                    // dd($newPrimaryBalance);
                
                
                    DB::table('users')->where('id', $userId)->update([
                        'paying_wallet_amount' => '0',
                        'transaction_amount' => $newPrimaryBalance,
                        'updated_at' => now(),
                    ]);

                    DB::table('kavach_payins')
                        ->where('user_id', $userId)
                        ->where('status', 'SUCCESS')
                        ->where('is_auto_settlement', '0')
                        //  ->whereDate('created_at', '<', today())
                        ->where('created_at', '<', now()->subHours(4))
                        
                        ->update([
                            'is_auto_settlement' => '1',
                            'updated_at' => now(),
                        ]);
                
                   
                    $settleID = 'TXN' . time() . rand(10000, 99999);
                    DB::table('user_settlements')->insert([
                        'user_id' => $userId,
                        'settlement_ref_id' => $settleID,
                        'tax' => $tax,
                        'status' => 'processed',
                        'fee' => $fee,
                        'amount' => $totalPaidAmount,
                        'net_amount' => $totalAmount,
                        'from_wallet' => 'paying_wallet',
                        'to_wallet' => 'primary_wallet',
                        
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                    
                    
                    
                    $transaction_id = $this->generateUniqueTxnId();
                    
                    // dd($transaction_id);
                    
                    DB::table('transactions')->insert([
                        'txn_id' => $transaction_id,
                        'user_id' => $userId,
                        'account_number' => $settleID,
                        'tr_total_amount' => '+'.$totalAmount,
                        'tr_amount' =>  $totalAmount,
                        'tr_type' => 'cr',
                        'tr_date' => now(),
                        'tr_identifiers' => 'data_transfer_credit',
                        'tr_narration' => $totalAmount . ' credited against '. $user->transaction_amount,
                        'opening_balance' => $user->transaction_amount,
                        'closing_balance' => $newPrimaryBalance,
                        'remarks' => 'amount settled successfully',
                       
                    ]);
                    
                //   \Log::info("Amount Settle For this userId".[$user]);
                
                    DB::commit();
                    $count++;
                } catch (\Exception $e) {
                    DB::rollBack();
                    $this->error("Error settling user {$userId}: " . $e->getMessage());
                }

            }
            
            \Log::info("$count} user(s) settled successfully.");

            $this->info("$count} user(s) settled successfully.");
            return 0;

        } catch (\Exception $e) {
            $this->error("Auto Settlement Fail: " . $e->getMessage());
            return 1;
        }
    }
    
     private function generateUniqueTxnId(): string
    {
        do {
            $txnId = 'TXN' . strtoupper(Str::random(8)).time();
        } while (
            DB::table('transactions')->where('txn_id', $txnId)->exists() ||
            DB::table('transactions')->where('txn_ref_id', $txnId)->exists()
        );

        return $txnId;
    }
}
