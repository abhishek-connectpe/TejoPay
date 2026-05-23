<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Str;

class ManualSettlePayin extends Command
{
    protected $signature = "settlement:manual {user_id} {from} {to}";

    protected $description = "Process manual settlement for a specific user and amount";

public function handle()
{
    $userId = (int) $this->argument("user_id");
    $from   = (float) $this->argument("from"); 
    $to     = (float) $this->argument("to");

    \Log::info("Manual Settlement Triggered", compact('userId','from','to'));

    $rows = DB::table("kavach_payins")
        ->where("user_id", $userId)
        ->whereBetween("amount", [$from, $to])
        ->where("status", "SUCCESS")
        ->where("is_auto_settlement", "0")
        ->orderBy("id", "asc")
        ->get();
    
        // dd($rows);
    if ($rows->isEmpty()) {
        $this->error("No transactions available for settlement.");
        return Command::FAILURE;
    }
    // dd($rows);
    $availableAmount = $rows->sum("amount");
    $settleAmount    = $availableAmount; 
    // dd($settleAmount);
    $user = DB::table("users")->where("id", $userId)->first();
    if (!$user) {
        $this->error("User not found.");
        return Command::FAILURE;
    }

    DB::beginTransaction();

    try {

       
        $remaining = $settleAmount;

        foreach ($rows as $row) {

            if ($remaining <= 0) break;

           
            if ($row->amount <= $remaining) {
                // dd(1);
                DB::table("kavach_payins")
                    ->where("id", $row->id)
                    ->update([
                        "is_auto_settlement" => 1,
                        // "settled_amount"     => $row->amount,
                        "updated_at"         => now(),
                    ]);

                $remaining -= $row->amount;

            } else {
                // dd(2);
               
                DB::table("kavach_payins")
                    ->where("id", $row->id)
                    ->update([
                        // "settled_amount" => $remaining,
                        "updated_at"     => now(),
                    ]);

                $remaining = 0;
                break;
            }
        }

    //   dd(3);
        $schemeId = DB::table("user_config")
            ->where("user_id", $userId)
            ->value("scheme_id");

        if (!$schemeId) {
            throw new \Exception("Scheme not defined");
        }
        // dd($schemeId);
        $scheme = DB::table('scheme_rules')
                        ->where('service_id', 'srv_162607709190')
                        ->where('scheme_id',$schemeId)
                        ->where('is_active', '1')
                        ->where('start_value', '<=', $settleAmount)
                        ->where('end_value', '>=', $settleAmount)
                        ->orderBy('id', 'desc')
                        ->first();
        // dd($scheme);
        if (!$scheme || !$scheme->fee) {
            throw new \Exception("Fee slab not found");
        }
        $feePercent = $scheme->fee;
        $fee = 0;
        $tax = 0;
        $netAmount = 0;
        if($scheme->type == 'percent'){
            
            $fee = ($settleAmount * $scheme->fee) / 100;
            $tax = ($fee * 18) / 100;
            $netAmount = $settleAmount - ($fee + $tax);
        }else if($scheme->type == 'fixed'){
      
            if($settleAmount<$scheme->fee){
                throw new \Exception("Your Settlement amount is less than the scheme fee");

            }else{

                $fee =  $scheme->fee;
                $caltax = $settleAmount - $fee;
                $tax = ($caltax * 18) / 100;
                $netAmount = $settleAmount - ($fee + $tax);
            }
        }else{
            throw new \Exception("Scheme type is not defined yet");

        }
        
        // dd($settleAmount,$fee,$tax,$netAmount);
       
        DB::table("users")->where("id", $userId)->update([
            "paying_wallet_amount" => max($user->paying_wallet_amount - $settleAmount, 0),
            "transaction_amount"   => $user->transaction_amount + $netAmount,
            "updated_at"           => now(),
        ]);

       
        $settleID = "MENTXN" . time(). rand(9999,9999999);

        DB::table("user_settlements")->insert([
            "user_id"           => $userId,
            "settlement_ref_id" => $settleID,
            "amount"            => $settleAmount,
            "fee"               => $fee,
            "tax"               => $tax,
            "net_amount"        => $netAmount,
            "status"            => "processed",
            "from_wallet"       => "paying_wallet",
            "to_wallet"         => "primary_wallet",
            "created_at"        => now(),
            "updated_at"        => now(),
        ]);
        $transaction_id = $this->generateUniqueTxnId();
                    
        // dd($transaction_id);
        $newPrimaryBalance = $user->transaction_amount + $netAmount;
        DB::table('transactions')->insert([
            'txn_id' => $transaction_id,
            'user_id' => $userId,
            'account_number' => $settleID,
            'tr_total_amount' => '+'.$netAmount,
            'tr_amount' =>  $netAmount,
            'tr_fee' => $fee,
            'tr_tax' => $tax,
            'tr_type' => 'cr',
            'tr_date' => now(),
            'tr_identifiers' => 'data_transfer_credit',
            'tr_narration' => $netAmount . ' credited against '. $user->transaction_amount,
            'opening_balance' => $user->transaction_amount,
            'closing_balance' => $newPrimaryBalance,
            'remarks' => 'amount settled successfully',
        
            'fee_rate' => $feePercent . '%',
        ]);

        DB::commit();

        $this->info("Settlement Successful");
        $this->info("Settled: ₹{$settleAmount}");
        $this->info("Remaining Unsettled: ₹" . ($availableAmount - $settleAmount));

        return Command::SUCCESS;

    } catch (\Exception $e) {

        DB::rollBack();
        \Log::error("Settlement Failed", ['error' => $e->getMessage()]);
        $this->error($e->getMessage());

        return Command::FAILURE;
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
