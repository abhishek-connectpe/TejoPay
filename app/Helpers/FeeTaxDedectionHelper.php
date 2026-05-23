<?php

namespace App\Helpers;

use Illuminate\Support\Facades\DB;

class FeeTaxDedectionHelper
{
    public static function FeeTaxDeduction($userId, $totalAmount)
    {
        $schemeId = DB::table("user_config")
            ->select("scheme_id")
            ->where("user_id", $userId)
            ->first();
        // dd($schemeId);
        if ($schemeId) {
            $scheme = DB::table("scheme_rules")
                ->where("service_id", "srv_162607709190")
                ->where("scheme_id",$schemeId->scheme_id)
                ->where("is_active", "1")
                ->where("start_value", "<=", $totalAmount)
                ->where("end_value", ">=", $totalAmount)
                ->orderBy("id", "desc")
                ->first();

            // dd($scheme);
        } else {
            return response()->json([
                "message" => "scheme is not defined yet for user id" . $userId,
            ]);
        }

        $feePercent = $scheme->fee;

        $taxPercent = 18;

        if (!$scheme->fee) {
            return response()->json([
                "message" => "fee not dedected",
            ]);
        }
        $fee = 0;
        $tax = 0;
        $netAmount = 0;
        
        // dd($scheme->type);
        if ($scheme->type == "percent") {
            $fee = ($totalAmount * $feePercent) / 100;
            $tax = ($fee * $taxPercent) / 100;
            $netAmount = $totalAmount - ($fee + $tax);
        } elseif ($scheme->type == "fixed") {
            $fee = $feePercent;
            $taxPercentcal = $totalAmount - $fee;
            $tax = ($fee * $taxPercent) / 100;
            $netAmount = $totalAmount - ($fee + $tax);
        } else {
            return response()->json([
                "message" => "scheme type is not defined",
                "status" => false,
            ]);
        }


        $data = [];

        $data['fee'] = $fee;
        $data['tax'] = $tax;
        $data['netAmount'] = $netAmount;

        return $data;

    }
}
