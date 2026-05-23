<?php

namespace App\Http\Controllers\Api\v1;

use App\Helpers\CommonHelper;
use App\Helpers\TransactionHelper;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Helpers\WebhookHelper;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Models\Order;
use App\Models\BulkPayoutDetail;
use App\Models\BulkPayout;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
class CallbackController extends Controller
{
    public function callback(Request $post, $api)
    {
        \Log::info("Enter in Callback Controller:");
        // try {
        switch ($api) {
            case 'fidypay':

                $data = $post->all();

                $resType = isset($data['type']) ? $data['type'] : 'NA';
                $customerRefId = isset($data['customerRefId']) ? $data['customerRefId'] : '';
                $responseCode = isset($data['responseCode']) ? $data['responseCode'] : '';

                DB::table('apilogs')->insert([
                    'modal' => 'fidypay',
                    'method' => 'Callback',
                    'response' => json_encode($data),
                    'txnid' => $customerRefId,
                    'resp_type' => $resType,
                    'resp_code' => isset($data['responseCode']) ? $data['responseCode'] : 'NA',
                    'resp_message' => isset($data['description']) ? $data['description'] : 'NA',
                    'created_at' => date('Y-m-d H:i:s')
                ]);


                switch ($resType) {
                    case 'PAYMENT_RECV':

                        if ($responseCode != "0x0200") {
                            $res['status'] = 'SUCCESS';
                            $res['message'] = 'Request captured successfully ' . $customerRefId;
                            $res['time'] = date('Y-m-d H:i:s');

                            return response()->json($res);
                        }

                        $upiOrder = DB::table('upi_callbacks')
                            ->select('id')
                            ->where('customer_ref_id', $customerRefId)
                            ->first();

                        if (!empty($upiOrder)) {
                            $res['status'] = 'FAILURE';
                            $res['message'] = 'Duplicate callback response received.';
                            $res['time'] = date('Y-m-d H:i:s');

                            return response()->json($res);
                        }

                        $getUserId = DB::table('upi_merchants')
                            ->select('user_id')
                            ->where('merchant_virtual_address', $data['payeeVPA'])
                            ->first();

                        $userId = isset($getUserId->user_id) ? $getUserId->user_id : '46';

                        //calculation fee and tax
                        $amount = !empty($data['amount']) ? $data['amount'] : 0;


                        if (empty($amount)) {
                            $res['status'] = 'FAILURE';
                            $res['message'] = 'Invalid amount received.';
                            $res['time'] = date('Y-m-d H:i:s');

                            return response()->json($res);
                        }

                        //getting service ID
                        $products = CommonHelper::getProductId('upi_collect', 'upi_collect');

                        //fee and tax on fee calculation
                        $taxFee = (object) TransactionHelper::getFeesAndTaxes($products->product_id, $amount, $userId);

                        $feeRate = $taxFee->margin;
                        $fee = round($taxFee->fee, 2);
                        $tax = round($taxFee->tax, 2);
                        $crAmount = $amount - $fee - $tax;


                        //generate Batch ID for UPI callback transaction
                        $batchId = 'YBLUPI' . $userId . 'ST' . (date("YmdH") . '0' . (int)((date('i') / 30)));

                        //insert new record
                        $upiInsertData = [
                            'root_type' => 'fpay',
                            'batch_id' => $batchId,
                            'user_id' => $userId,
                            'payee_vpa' => $data['payeeVPA'],
                            'amount' => $amount,
                            'fee' => $fee,
                            'tax' => $tax,
                            'cr_amount' => $crAmount,
                            'fee_rate' => $feeRate,
                            'txn_note' => $data['trxnNote'],
                            'description' => $data['description'],
                            'type' => $data['type'],
                            'npci_txn_id' => $data['npciTrxnId'],
                            'original_order_id' => $data['originalOrderId'],
                            'merchant_txn_ref_id' => $data['merchantTrxnRefId'],
                            'bank_txn_id' => $data['bankTrxnId'],
                            'code' => $data['code'],
                            'response_code' => $data['responseCode'],
                            'customer_ref_id' => $data['customerRefId'],
                            'payer_vpa' => $data["payerVPA"],
                            'payer_acc_name' => $data['payerAccName'],
                            'payer_mobile' => $data['payerMobileNO'],
                            'payer_acc_no' => $data['payerAccNo'],
                            'payer_ifsc' => $data['payerIfsc'],
                            'txn_date' => $data['date'],
                            'is_trn_credited' => '0',
                            'is_trn_settle' => '0',
                            'created_at' => date('Y-m-d H:i:s')
                        ];

                        DB::table('upi_callbacks')->insert($upiInsertData);


                        //check service is enable or not
                        $isServiceActive = CommonHelper::checkIsServiceActive('upi_collect', $userId);

                        //check callback is enable or not
                        $isCallbackActive = CommonHelper::checkIsCallbackActive($userId, 'upi_stack', 'fpay');

                        if ($isServiceActive && $isCallbackActive) {

                            $getWebhooks = DB::table('webhooks')
                                ->where('user_id', $userId)
                                ->first();
                                
                            if (!empty($getWebhooks)) {
                                $url = $getWebhooks->webhook_url;
                                $secret = $getWebhooks->secret;

                                if (isset($getWebhooks->header_key) && isset($getWebhooks->header_value)) {
                                    $headers = [$getWebhooks->header_key => $getWebhooks->header_value];
                                    WebhookHelper::UPISuccess((object) $upiInsertData, $url, $secret, $headers);
                                } else {
                                    WebhookHelper::UPISuccess((object) $upiInsertData, $url, $secret);
                                }
                            }
                        }
                        
                        $res['status'] = 'SUCCESS';
                        // $res['data'] = $upiInsertData;
                        $res['message'] = 'Request captured successfully for ' . $customerRefId;
                        $res['time'] = date('Y-m-d H:i:s');

                        return response()->json($res);
                        break;

                    default:
                        $res['status'] = 'FAILURE';
                        $res['message'] = 'Unexpected response type received';
                        $res['time'] = date('Y-m-d H:i:s');

                        return response()->json($res);
                        break;
                }

                break;

                // laravware code start here


            case 'laraware':
                // dd('wow');
                $data = $post->all();
                // dd($data);
                $timestamp = $data['timestamp'];
                
                $resType = isset($data['event']) ? $data['event'] : 'NA';
                $data = $data['data'];
                $customerRefId = isset($data['reference_id']) ? $data['reference_id'] : '';
                $responseCode = isset($data['status']) ? $data['status'] : '';
                
                DB::table('apilogs')->insert([
                    'modal' => 'laraware',
                    'method' => 'Callback',
                    'response' => json_encode($data),
                    'txnid' => $customerRefId,
                    'resp_type' => $resType,
                    'resp_code' => isset($data['status']) ? $data['status'] : 'NA',
                    'resp_message' => isset($data['service']) ? $data['service'] : 'NA',
                    'created_at' => date('Y-m-d H:i:s')
                ]);

                // dd($responseCode);
                switch ($resType) {
                    case 'collection.success':

                        try {
                            
                            // \Log::info('laraware payin success api resposne is = ',[$data]);
                            if (empty($data)) {
                                return response()->json([
                                    'message' => 'No data received in request',
                                    'status'  => false,
                                ], 400);
                            }

                            if (empty($data['reference_id'])) {
                                Log::error('laraware callback missing order_id');
                                return response()->json(['success' => false, 'message' => 'Missing order_id'], 400);
                            }
                            $status = 'pending';
                            if($responseCode == 'paid'){
                                $status = 'SUCCESS';
                            }
                        
                            $updateData = [
                                'status' => $status,
                                'utr'    => $data['utr'] ?? null,
                                'order_id' => $data['reference_id'] ?? null,
                                
                            ];

                            $updated = DB::table('kavach_payins')
                                ->where('client_txn_id', $data['reference_id'])
                                ->update($updateData);

                            if (!$updated) {
                            
                                Log::warning("No record found for order_id: {$data['reference_id']}");
                            }
                            $data['customer_mobile'] = '';
                            DB::table('cgpey_callback')->insert([
                                'order_id' => $data['reference_id'] ?? null,
                                'utr' => $data['utr'],
                                'customer_mobile' => $data['customer_mobile'],
                                'amount' => $data['amount'],
                                'message' => 'collection.success',
                                'status' => $data['status'],
                                'date' => $timestamp,
                                ]);
                        
                            $useridRow = DB::table('kavach_payins')
                                ->where('client_txn_id', $data['reference_id'])
                                ->first(['user_id']);
                                

                            if (!$useridRow) {
                                Log::error("No user found for order_id: {$data['reference_id']}");
                                return response()->json(['success' => false, 'message' => 'User not found'], 404);
                            }

                        
                            $user = DB::table('webhooks')->where('user_id', $useridRow->user_id)->first();
                            if (empty($user) || empty($user->payin_webhook_url)) {
                                Log::error("User or webhook URL not found for user_id: {$useridRow->user_id}");
                                return response()->json(['success' => false, 'message' => 'Webhook URL not found'], 404);
                            }

                            $callbackUrl = $user->payin_webhook_url;
                            
                            
                            $payload = [
                                'status'          => $status,
                                'order_id'        => $data['reference_id'] ?? '',
                                'utr'             => $data['utr'] ?? '',
                                'customer_mobile' => $data['customer_mobile'] ?? '',
                                'amount'          => $data['amount'] ?? '',
                                'date'            => $data['updated_at'] ?? now()->toDateTimeString(),
                            ];
                            
                        
                            $response = Http::withHeaders([
                                'Content-Type' => 'application/json',
                            ])->post($callbackUrl,$payload);

                            if ($response->successful()) {
                                Log::info('Callback sent successfully', [
                                    'order_id' => $data['reference_id'],
                                    
                                ]);
                            } else {
                                Log::error('Callback failed', [
                                    'order_id' => $data['reference_id'],
                                    'status' => $response->status(),
                                    'body' => $response->body()
                                ]);
                            }

                            return response()->json([
                                'success' => true,
                                'message' => 'Callback processed and sent successfully',
                                'callback_url' => $callbackUrl,
                                'payload' => $payload,
                            ]);

                        } catch (\Exception $e) {
                            Log::error('Laraware callback error: ' . $e->getMessage());
                            return response()->json([
                                'success' => false,
                                'message' => 'Server error: ' . $e->getMessage(),
                            ], 500);
                        }
                        break;


                    // case 'payout.success' : 
                    //     try{

                    //         \Log::info('laraware payout success api resposne is = ',[$data]);
                    //         if (empty($data)) {
                    //             return response()->json([
                    //                 'message' => 'No data received in request',
                    //                 'status'  => false,
                    //             ], 400);
                    //         }

                    //         if (empty($data['transaction_id'])) {
                    //             Log::error('laraware callback missing order_id');
                    //             return response()->json(['success' => false, 'message' => 'Missing order_id'], 400);
                    //         }

                    //         $status = 0;
                    //         $order_ref_id = $data['transaction_id'];

                    //         $txnData = DB::table('orders')
                    //         ->select('client_ref_id', 'user_id', 'order_ref_id')
                    //         ->where(['status' => 'processing', 'order_ref_id' => $order_ref_id])
                    //         ->whereIn('area', ['00', '11', '22'])
                    //         ->first();
                    
                    //         Log::info('Transaction data fetched from orders table', ['txnData' => $txnData]);

                    //         if ($txnData) {                   
                    //             $status = strtoupper(trim($data['status'] ?? ''));
                    //             $utr = $data['utr'] ?? null;
                    
                    //             if (in_array($status, ['success', true])) {                                                     
                    //                 $updateResult = DB::table('orders')
                    //                     ->where('order_ref_id', $order_ref_id)
                    //                     ->whereIn('area', ['00', '11', '22'])
                    //                     ->update([
                    //                         'bank_reference' => $utr,
                    //                         'status' => 'processed',
                    //                         'updated_at' => now(),
                    //                     ]);
                        
                    //                 Log::info('orders table updated successfully', [
                    //                     'order_ref_id' => $order_ref_id,
                    //                     'updateResult' => $updateResult,
                    //                     'utr' => $utr,
                    //                 ]);
                        
                    //                 TransactionHelper::sendCallback($txnData->user_id, $txnData->order_ref_id, 'processed');
                        
                    //             } else {
                    //                 Log::warning('unknown transaction status received', ['status' => $status]);
                    //             }
                        
                    //             $status = 1;
                    //         } else {
                    //             Log::warning('No transaction found for given client_ref_id', ['client_ref_id' => $order_ref_id]);
                    //         }                           

                    //     }catch(\Exception $e){
                    //         Log::error('Laraware callback error: ' . $e->getMessage());
                    //         return response()->json([
                    //             'success' => false,
                    //             'message' => 'Server error: ' . $e->getMessage(),
                    //         ], 500);
                    //     }  
                        
                    //     if ($status == 1) {
                    //     $res = ['status' => 200, 'message' => 'Callback data accepected.'];
                    //     } elseif ($status == 2) {
                    //         $res = ['status' => 202, 'message' => 'Callback data already exits.'];
                    //     } elseif ($status == 0) {
                    //         $res = ['status' => 202, 'message' => 'Please send callback data.'];
                    //     } else {
                    //         $res = ['status' => 201, 'message' => 'Callback data is invalid.'];
                    //     }
                    //     return json_encode($res);
                        
                    //     break;

                    case 'payout.failed': 
                        try{

                            \Log::info('laraware payout failed api resposne is = ',[$data]);
                            if (empty($data)) {
                                return response()->json([
                                    'message' => 'No data received in request',
                                    'status'  => false,
                                ], 400);
                            }

                            if (empty($data['transaction_id'])) {
                                Log::error('laraware callback missing order_id');
                                return response()->json(['success' => false, 'message' => 'Missing order_id'], 400);
                            }

                            $status = 0;
                            $order_ref_id = $data['transaction_id'];

                            $txnData = DB::table('orders')
                            ->select('client_ref_id', 'user_id', 'order_ref_id')
                            ->where(['status' => 'processing', 'client_ref_id' => $order_ref_id])
                            // ->whereIn('area', ['00', '11', '22'])
                            ->first();
                    
                            Log::info('Transaction data fetched from orders table', ['txnData' => $txnData]);

                            if ($txnData) {                   
                                $status = strtoupper(trim($data['status'] ?? ''));
                                $utr = $data['utr'] ?? null;
                    
                                if ($status === 'failed') {                      
                                
                                    $getServicePkId = DB::table('user_services')
                                    ->select('id')
                                    ->where('user_id', $txnData->user_id)
                                    ->where('service_id', PAYOUT_SERVICE_ID)
                                    ->first();
                    
                                Log::info('Fetched user service ID for failed transaction', ['getServicePkId' => $getServicePkId]);
                    
                                $errorDesc = 'Order failed';
                                $statusCode = $data['statuscode'] ?? '';
                    
                                dispatch(new \App\Jobs\PayoutBalanceDebitAndStatusUpdateJob(
                                    $txnData->user_id,
                                    $txnData->user_id,
                                    'failed_order',
                                    $getServicePkId->id ?? null,
                                    $errorDesc,
                                    $statusCode,
                                    $utr,
                                    'failed'
                                ))->onQueue('payout_update_queue');
                    
                                Log::info('Dispatched PayoutBalanceDebitAndStatusUpdateJob for failed transaction');
                    
                                TransactionHelper::sendCallback($txnData->user_id, $order_ref_id, 'failed');
                        
                                } else {
                                    Log::warning('unknown transaction status received', ['status' => $status]);
                                }
                        
                                $status = 1;
                            } else {
                                Log::warning('No transaction found for given client_ref_id', ['client_ref_id' => $order_ref_id]);
                            }                           

                        }catch(\Exception $e){
                            Log::error('Laraware callback error: ' . $e->getMessage());
                            return response()->json([
                                'success' => false,
                                'message' => 'Server error: ' . $e->getMessage(),
                            ], 500);
                        }    

                        if ($status == 1) {
                        $res = ['status' => 200, 'message' => 'Callback data accepected.'];
                        } elseif ($status == 2) {
                            $res = ['status' => 202, 'message' => 'Callback data already exits.'];
                        } elseif ($status == 0) {
                            $res = ['status' => 202, 'message' => 'Please send callback data.'];
                        } else {
                            $res = ['status' => 201, 'message' => 'Callback data is invalid.'];
                        }
                        return json_encode($res);
                        
                        break;   

                    default:
                        $res['status'] = 'FAILURE';
                        $res['message'] = 'Unexpected response type received';
                        $res['time'] = date('Y-m-d H:i:s');

                        return response()->json($res);
                        
                }

                break;

                //laraware code end here
            case 'mahab':
                $data = $post->all();
                $status = 0;
                if (isset($data) && !empty($data)) {
                    DB::table('apilogs')
                        ->insert([
                            'user_id' => 1, 'url' => 'url', 'txnid' => time(),
                            'method' => 'callbacks', 'created_at' => date('Y-m-d H:i:s'),
                            'modal' => 'mahab', 'call_back_response' => json_encode($data)
                        ]);
                    $status = 1;
                }
                if ($status == 1) {
                    $res = ['status' => 200, 'message' => 'Callback data accepected.'];
                } elseif ($status == 2) {
                    $res = ['status' => 202, 'message' => 'Callback data already exits.'];
                } elseif ($status == 0) {
                    $res = ['status' => 202, 'message' => 'Please send callback data.'];
                } else {
                    $res = ['status' => 201, 'message' => 'Callback data is invalid.'];
                }
                return json_encode($res);
                break;
            case 'baas':
                    $data = $post->all();
                    $status = 0;
                    if (isset($data) && !empty($data)) {
                        DB::table('apilogs')
                            ->insert([
                                'user_id' => 1, 'url' => 'url', 'txnid' => time(),
                                'method' => 'callbacks', 'created_at' => date('Y-m-d H:i:s'),
                                'modal' => 'baas', 'call_back_response' => json_encode($data)
                            ]);
                        $status = 1;
                    }
                    if ($status == 1) {
                        $res = ['status' => 200, 'message' => 'Callback data accepected.'];
                    } elseif ($status == 2) {
                        $res = ['status' => 202, 'message' => 'Callback data already exits.'];
                    } elseif ($status == 0) {
                        $res = ['status' => 202, 'message' => 'Please send callback data.'];
                    } else {
                        $res = ['status' => 201, 'message' => 'Callback data is invalid.'];
                    }
                    return json_encode($res);
                break;
            case 'quickpay':
                    $data = $post->all();
                    $status = 0;
                    \Log::info('quick pay api resposne is = ',[$data]);
                    if (isset($data) && !empty($data)) {
                        DB::table('apilogs')
                            ->insert([
                                'user_id' => 1, 'url' => 'url', 'txnid' => time(),
                                'method' => 'callbacks', 'created_at' => date('Y-m-d H:i:s'),
                                'modal' => 'baas', 'call_back_response' => json_encode($data)
                            ]);
                        $status = 1;
                    }
                    
                    $order_ref_id = $data['clientTxnid'];
                if (!empty($data)) {

                        $txnData = DB::table('orders')
                            ->select('client_ref_id', 'user_id', 'order_ref_id')
                            ->where(['status' => 'processing', 'client_ref_id' => $order_ref_id])
                            ->whereIn('area', ['00', '11', '22'])
                            ->first();
                    
                        Log::info('Transaction data fetched from orders table', ['txnData' => $txnData]);
                    
                        if ($txnData) {
                    
                            $status = strtoupper(trim($data['status'] ?? ''));
                            $utr = $data['utr'] ?? null;
                    
                            if (in_array($status, ['SUCCESS', 'TXN'])) {
                    
                            
                                $updateResult = DB::table('orders')
                                    ->where('client_ref_id', $order_ref_id)
                                    ->whereIn('area', ['00', '11', '22'])
                                    ->update([
                                        'bank_reference' => $utr,
                                        'status' => 'processed',
                                        'updated_at' => now(),
                                    ]);
                    
                                Log::info('orders table updated successfully', [
                                    'order_ref_id' => $order_ref_id,
                                    'updateResult' => $updateResult,
                                    'utr' => $utr,
                                ]);
                    
                                TransactionHelper::sendCallback($txnData->user_id, $txnData->order_ref_id, 'processed');
                    
                            } elseif ($status === 'FAILED') {
                    
                               
                                $getServicePkId = DB::table('user_services')
                                    ->select('id')
                                    ->where('user_id', $txnData->user_id)
                                    ->where('service_id', PAYOUT_SERVICE_ID)
                                    ->first();
                    
                                Log::info('Fetched user service ID for failed transaction', ['getServicePkId' => $getServicePkId]);
                    
                                $errorDesc = 'Order failed';
                                $statusCode = $data['statuscode'] ?? '';
                    
                                dispatch(new \App\Jobs\PayoutBalanceDebitAndStatusUpdateJob(
                                    $txnData->user_id,
                                    $txnData->user_id,
                                    'failed_order',
                                    $getServicePkId->id ?? null,
                                    $errorDesc,
                                    $statusCode,
                                    $utr,
                                    'failed'
                                ))->onQueue('payout_update_queue');
                    
                                Log::info('Dispatched PayoutBalanceDebitAndStatusUpdateJob for failed transaction');
                    
                                TransactionHelper::sendCallback($txnData->user_id, $order_ref_id, 'failed');
                    
                            } else {
                                Log::warning('unknown transaction status received', ['status' => $status]);
                            }
                    
                            $status = 1;
                        } else {
                            Log::warning('No transaction found for given client_ref_id', ['client_ref_id' => $order_ref_id]);
                        }
                    }

            
                    if ($status == 1) {
                        $res = ['status' => 200, 'message' => 'Callback data accepected.'];
                    } elseif ($status == 2) {
                        $res = ['status' => 202, 'message' => 'Callback data already exits.'];
                    } elseif ($status == 0) {
                        $res = ['status' => 202, 'message' => 'Please send callback data.'];
                    } else {
                        $res = ['status' => 201, 'message' => 'Callback data is invalid.'];
                    }
                    return json_encode($res);
                break;
                
            case 'spiralpay':
                
                $data = $post->all();
                \Log::info("SpiralPay Callback Received:", [$data]);
                
                $order_ref_id = $data['txnId'] ?? null;
                
                if (!$order_ref_id) {
                    \Log::error("SpiralPay Callback: txnId missing");
                    return response()->json(['status' => 'error', 'message' => 'txnId missing'], 400);
                }
                
                // DB se transaction data fetch karein (Hume user_id aur baaki details Job ke liye chahiye)
                $txnData = DB::table('orders')
                    ->where('order_ref_id', $order_ref_id)
                    ->first();
                
                if ($txnData) {
                    // 1. SUCCESS SCENARIO
                    if (isset($data['status']) && strtoupper($data['status']) === 'SUCCESS') {
                        
                        $updateResult = DB::table('orders')
                            ->where('order_ref_id', $order_ref_id)
                            ->whereIn('area', ['00', '11', '22']) // Aapke existing logic ke according
                            ->update([
                                'bank_reference' => $data['utr'] ?? null,
                                'status' => 'processed',
                                'remark' => $data['message'] ?? 'Payout successful'
                            ]);
                            
                        // Customer ko callback bhejein
                        TransactionHelper::sendCallback($txnData->user_id, $txnData->order_ref_id, 'processed');
                        Log::info('SpiralPay order processed successfully', ['order_ref_id' => $order_ref_id]);
                
                    } 
                    // 2. FAILED SCENARIO
                    elseif (isset($data['status']) && strtoupper($data['status']) === 'FAILED') {
                        
                        // Payout service ID ke liye user service fetch karein
                        $getServicePkId = DB::table('user_services')
                            ->select('id')
                            ->where('user_id', $txnData->user_id)
                            ->where('service_id', PAYOUT_SERVICE_ID)
                            ->first();
                
                        $errorDesc = $data['failureReason'] ?? $data['message'] ?? 'Order failed';
                        $statusCode = $data['status_code'] ?? '';
                        $utr = $data['utr'] ?? null;
                
                        // Balance refund/status update job dispatch karein (Same as your logic)
                        dispatch(new \App\Jobs\PayoutBalanceDebitAndStatusUpdateJob(
                            $txnData->user_id,
                            $txnData->user_id,
                            'failed_order',
                            $getServicePkId->id,
                            $errorDesc,
                            $statusCode,
                            $utr,
                            'failed'
                        ))->onQueue('payout_update_queue');
                
                        Log::info('Dispatched Payout Job for SpiralPay failed transaction', ['order_id' => $order_ref_id]);
                
                        // Customer ko callback bhejein
                        TransactionHelper::sendCallback($txnData->user_id, $txnData->order_ref_id, 'failed');
                    }
                
                    return response()->json(['status' => 'success'], 200);
                } else {
                    Log::error('SpiralPay Callback: Transaction not found in DB', ['txnId' => $order_ref_id]);
                    return response()->json(['status' => 'error', 'message' => 'Transaction not found'], 404);
                }
                
                
                break;
                
             case 'uniqueebazaar':
                    $data = $post->all();
                    $status = 0;
                    if (isset($data) && !empty($data)) {
                        DB::table('apilogs')
                            ->insert([
                                'user_id' => 1, 'url' => 'url', 'txnid' => time(),
                                'method' => 'callbacks', 'created_at' => date('Y-m-d H:i:s'),
                                'modal' => 'baas', 'call_back_response' => json_encode($data)
                            ]);
                        WebhookHelper::RechargeTransaction(json_encode($data), '', '');  
                      $status = 1;
                    }
                    if ($status == 1) {
                        $res = ['status' => 200, 'message' => 'Callback data accepected.'];
                    } elseif ($status == 2) {
                        $res = ['status' => 202, 'message' => 'Callback data already exits.'];
                    } elseif ($status == 0) {
                        $res = ['status' => 202, 'message' => 'Please send callback data.'];
                    } else {
                        $res = ['status' => 201, 'message' => 'Callback data is invalid.'];
                    }
                    return json_encode($res);
           break;
           
            case 'branchx':
            Log::info('Received branchx callback');
            $data = $post->all();
            $status = 0;
        
            if (!empty($data)) {
                Log::info('Callback data received', ['data' => $data]);
        
                DB::table('branchx_callback')->insert([
                    'method' => 'Payout',
                    'response' => json_encode($data)
                ]);
                Log::info('Callback data inserted into branchx_callback table');
        
                $order_ref_id = $data['requestId'] ?? null;
                Log::info('Order reference ID extracted', ['order_ref_id' => $order_ref_id]);
        
                $txnData = DB::table('orders')
                    ->select('client_ref_id', 'user_id' , 'order_ref_id')
                    ->where(['status' => 'processing', 'client_ref_id' => $order_ref_id])
                    ->whereIn('area', ['00', '11', '22'])
                    ->first();
                Log::info('Transaction data fetched from orders table', ['txnData' => $txnData]);
        
                if ($txnData) {
                    if (isset($data['status']) && $data['status'] === 'SUCCESS') {
                        $updateResult = DB::table('orders')
                        ->where('client_ref_id', $order_ref_id)
                        ->whereIn('area', ['00', '11', '22'])
                        ->update([
                            'bank_reference' => $data['utr'] ?? null,
                            'status' => 'processed'
                        ]);
                        
                        // dd($txnData);
                        TransactionHelper::sendCallback($txnData->user_id, $txnData->order_ref_id, 'processed');
                        Log::info('Orders table updated with bank reference', ['updateResult' => $updateResult]);
        
                      
                    } elseif (isset($data['status']) && $data['status'] === 'FAILED') {
                        $getServicePkId = DB::table('user_services')
                            ->select('id')
                            ->where('user_id', $txnData->user_id)
                            ->where('service_id', PAYOUT_SERVICE_ID)
                            ->first();
                        Log::info('Service primary key ID fetched', ['getServicePkId' => $getServicePkId]);
        
                        $errorDesc = 'Order failed';
                        $statusCode = '';
                        $utr = $data['utr'] ?? null;
        
                    dispatch(new \App\Jobs\PayoutBalanceDebitAndStatusUpdateJob(
                            $txnData->user_id,
                            $txnData->user_id,
                            'failed_order',
                            $getServicePkId->id,
                            $errorDesc,
                            $statusCode,
                            $utr,
                            'failed'
                        ))->onQueue('payout_update_queue');
                        Log::info('Dispatched PayoutBalanceDebitAndStatusUpdateJob for failed transaction');
        
                        TransactionHelper::sendCallback($txnData->user_id, $order_ref_id, 'failed');
                        Log::info('Callback sent for failed transaction');
                    }
                    $status = 1;
                }
            }
        
            if ($status === 1) {
                $res = ['status' => 200, 'message' => 'Callback data accepted Successfully.'];
            } elseif ($status === 2) {
                $res = ['status' => 202, 'message' => 'Callback data already exists.'];
            } elseif ($status === 0) {
                $res = ['status' => 202, 'message' => 'Please send callback data.'];
            } else {
                $res = ['status' => 201, 'message' => 'Callback data is invalid.'];
            }
            Log::info('Final response prepared', ['response' => $res]);
        
            return json_encode($res);
            break;
            
            // cyro callback code start here 
            
            
            case 'cyroPayout':
                Log::info('Received Cyro callback');
                    
                    $data = $post->all();
                    $status = 0;
                    
                    if (isset($data) && !empty($data)) {
                        
                        DB::table('cyro_callback')->insert([
                            'method' => 'Payout',
                            'response' => json_encode($data)
                        ]);


                      $failed_array = ['Failed','failed','Failure','failure','reversed'];
                      $order_ref_id = @$data['payout_ref'];
                      \DB::enableQueryLog();
                      $txnData = DB::table('orders')
                            //->select('client_ref_id', 'user_id','status')
                            ->where(['order_ref_id' =>$order_ref_id])
                            ->whereIn('area', ['00', '11', '22'])
                            ->first();
                            // dd(\DB::getQueryLog());
                            
                      if($txnData){
                          
                            if (isset($data['status']) &&  $data['status']=='true' &&  $data['response_code']=='1' && !empty($data['rrn'])) {
                            $txnData1 = DB::table('orders')
                            ->where('order_ref_id', $order_ref_id)
                            ->whereIn('area', ['00', '11', '22'])
                            ->update(['bank_reference' => @$data['rrn'],'status'=>'processed']);
                            
                      if($txnData1 && $txnData->status=='processing' &&  $data['status']=='true' &&  $data['response_code']=='1' && !empty($data['rrn'])){
                                 BulkPayoutDetail::payStatusUpdate($txnData->batch_id, 'processed', $txnData->order_ref_id, 'Transaction Successfully.', @$data['rrn']);
                                 BulkPayout::updateStatusByBatch($txnData->batch_id, array('status' => 'processed'));
                                 TransactionHelper::sendCallback($txnData->user_id, $order_ref_id, 'processed'); 
                              
                            } 
                          
                      }else if (isset($data['status']) &&  $data['status']=='reversed' && $txnData->status=='processed') {
                                
                                 $getServicePkId = DB::table('user_services')
                                    ->select('id')->where('user_id', $txnData->user_id )
                                    ->where('service_id', PAYOUT_SERVICE_ID)
                                    ->first();
                                     $errorDesc  = 'Order reversed';
                                     $statusCode = '';
                                     $utr        = @$data['utr'];
                                     dispatch(new \App\Jobs\PayoutBalanceDebitAndStatusUpdateJob($order_ref_id,$txnData->user_id , 'failed_order',  $getServicePkId->id, $errorDesc, $statusCode, $utr, 'reversed'))
                                     ->onQueue('payout_update_queue');
                                    TransactionHelper::sendCallback($txnData->user_id, $order_ref_id, 'failed');  
                              
                            }else if (isset($data['status']) &&  in_array($data['status'],$failed_array)) {
                                
                                 $getServicePkId = DB::table('user_services')
                                    ->select('id')->where('user_id', $txnData->user_id )
                                    ->where('service_id', PAYOUT_SERVICE_ID)
                                    ->first();
                                     $errorDesc  = 'Order failed';
                                     $statusCode = '';
                                     $utr        = @$data['utr'];
                                     dispatch(new \App\Jobs\PayoutBalanceDebitAndStatusUpdateJob($order_ref_id,$txnData->user_id, 'failed_order',  $getServicePkId->id, $errorDesc, $statusCode, $utr, 'failed'))
                                     ->onQueue('payout_update_queue');
                                    TransactionHelper::sendCallback($txnData->user_id, $order_ref_id, 'failed');  
                              
                            }    
                                
                         
                      $status = 1;
                    }
                    }
                    
                    if ($status == 1) {
                        $res = ['status' => 200, 'message' => 'Callback data accepected.'];
                    } elseif ($status == 2) {
                        $res = ['status' => 202, 'message' => 'Callback data already exits.'];
                    } elseif ($status == 0) {
                        $res = ['status' => 202, 'message' => 'Please send callback data.'];
                    } else {
                        $res = ['status' => 201, 'message' => 'Callback data is invalid.'];
                    }
                    return json_encode($res);
                    
                break;
            // cyro callback code end here 
           
           case 'yesBank':
                    $data = $post->all();
                    $status = 0;
                    $headers = $post->headers->all();
                   /* if (isset($data) && !empty($data)) {*/
                        DB::table('apilogs')
                            ->insert([
                                'user_id' => 1, 'url' => 'url', 'txnid' => time(),
                                'method' => 'callbacks', 'created_at' => date('Y-m-d H:i:s'),
                                'modal' => 'yesBank', 'call_back_response' => json_encode($data),
                                'header'=>json_encode($headers)
                            ]);
                     /*   WebhookHelper::RechargeTransaction(json_encode($data), '', '');  
                      $status = 1;
                    }*/
                   /* if ($status == 1) {
                        $res = ['status' => 200, 'message' => 'Callback data accepected.'];
                    } elseif ($status == 2) {
                        $res = ['status' => 202, 'message' => 'Callback data already exits.'];
                    } elseif ($status == 0) {
                        $res = ['status' => 202, 'message' => 'Please send callback data.'];
                    } else {
                        $res = ['status' => 201, 'message' => 'Callback data is invalid.'];
                    }
                    return json_encode($res);*/
           break;
           
           case 'van':
                    $data = $post->all();
                    $status = 0;
                    if (isset($data) && !empty($data)) {
                        DB::table('apilogs')
                            ->insert([
                                'user_id' => 1, 'url' => 'url', 'txnid' => time(),
                                'method' => 'callbacks', 'created_at' => date('Y-m-d H:i:s'),
                                'modal' => 'Van Call Back', 'call_back_response' => json_encode($data)
                            ]);
                       
                    }
                    if ($status == 1) {
                        $res = ['status' => 200, 'message' => 'Callback data accepected.'];
                    } elseif ($status == 2) {
                        $res = ['status' => 202, 'message' => 'Callback data already exits.'];
                    } elseif ($status == 0) {
                        $res = ['status' => 202, 'message' => 'Please send callback data.'];
                    } else {
                        $res = ['status' => 201, 'message' => 'Callback data is invalid.'];
                    }
                    return json_encode($res);
           break;
           
          case 'ekoindia':
                    $data = $post->all();
                    $status = 0;
                    if (isset($data) && !empty($data)) {
                        
                        DB::table('eko_callbacks')->insert([
                            'method' => 'Payout',
                            'response' => json_encode($data)
                        ]);

                      
                      $order_ref_id = @$data['client_ref_id'];
                      
                      $txnData = DB::table('orders')
                            ->select('client_ref_id', 'user_id')
                            ->where(['status' => 'processing','client_ref_id' =>$order_ref_id])
                            ->whereIn('area', ['00', '11', '22'])
                            ->first();
                            
                      if($txnData){
                          
                            if (isset($data['txstatus_desc']) &&  $data['txstatus_desc']=='Success') {
                            $txnData = DB::table('orders')
                            ->where('client_ref_id', $order_ref_id)
                            ->whereIn('area', ['00', '11', '22'])
                            ->update(['bank_reference' => @$data['bank_ref_num']]);
                            
                      if($txnData){
                                 BulkPayoutDetail::payStatusUpdate($txnData->batch_id, 'processed', $txnData->order_ref_id, 'Transaction Successfully.', @$data['bank_ref_num']);
                                 BulkPayout::updateStatusByBatch($txnData->batch_id, array('status' => 'processed'));
                                 TransactionHelper::sendCallback($txnData->user_id, $order_ref_id, 'processed'); 
                              
                            }else if (isset($data['txstatus_desc']) &&  $data['txstatus_desc']=='Refunded') {
                                
                                 $getServicePkId = DB::table('user_services')
                                    ->select('id')->where('user_id', $txnData->user_id )
                                    ->where('service_id', PAYOUT_SERVICE_ID)
                                    ->first();
                                     $errorDesc  = 'Order failed';
                                     $statusCode = '';
                                     $utr        = @$data['bank_ref_num'];
                                     dispatch(new \App\Jobs\PayoutBalanceDebitAndStatusUpdateJob($txnData->user_id, $txnData->user_id, 'failed_order',  $getServicePkId->id, $errorDesc, $statusCode, $utr, 'failed'))
                                     ->onQueue('payout_update_queue');
                                    TransactionHelper::sendCallback($txnData->user_id, $order_ref_id, 'failed');  
                              
                            } 
                          
                      }    
                                
                         
                      $status = 1;
                    }
                    }
                    if ($status == 1) {
                        $res = ['status' => 200, 'message' => 'Callback data accepected.'];
                    } elseif ($status == 2) {
                        $res = ['status' => 202, 'message' => 'Callback data already exits.'];
                    } elseif ($status == 0) {
                        $res = ['status' => 202, 'message' => 'Please send callback data.'];
                    } else {
                        $res = ['status' => 201, 'message' => 'Callback data is invalid.'];
                    }
                    return json_encode($res);
                break;
                
                case 'm2money':
                    
                    $data = $post->all();
                    $status = 0;
                    
                    \Log::info("m2 money Calback",[$data]);
                    
                    if (isset($data) && !empty($data)) {
                        
                        DB::table('eko_callbacks')->insert([
                            'method' => 'Payout',
                            'response' => json_encode($data)
                        ]);

                      $failed_array = ['Failed','failed','Failure','failure','reversed'];
                      $order_ref_id = @$data['clientid'];
                      \DB::enableQueryLog();
                      $txnData = DB::table('orders')
                            //->select('client_ref_id', 'user_id','status')
                            ->where(['order_ref_id' =>$order_ref_id])
                            ->whereIn('area', ['00', '11', '22'])
                            ->first();
                            //dd(\DB::getQueryLog());
                            
                      if($txnData){
                          
                            if (isset($data['status']) &&  $data['status']=='success' && !empty($data['utr'])) {
                            $txnData1 = DB::table('orders')
                            ->where('order_ref_id', $order_ref_id)
                            ->whereIn('area', ['00', '11', '22'])
                            ->update(['bank_reference' => @$data['utr'],'status'=>'processed']);
                            
                      if($txnData1 && $txnData->status=='processing' && $data['status']=='success'){
                                 BulkPayoutDetail::payStatusUpdate($txnData->batch_id, 'processed', $txnData->order_ref_id, 'Transaction Successfully.', @$data['utr']);
                                 BulkPayout::updateStatusByBatch($txnData->batch_id, array('status' => 'processed'));
                                 TransactionHelper::sendCallback($txnData->user_id, $order_ref_id, 'processed'); 
                              
                            } 
                          
                      }else if (isset($data['status']) &&  $data['status']=='reversed' && $txnData->status=='processed') {
                                
                                 $getServicePkId = DB::table('user_services')
                                    ->select('id')->where('user_id', $txnData->user_id )
                                    ->where('service_id', PAYOUT_SERVICE_ID)
                                    ->first();
                                     $errorDesc  = 'Order reversed';
                                     $statusCode = '';
                                     $utr        = @$data['utr'];
                                     dispatch(new \App\Jobs\PayoutBalanceDebitAndStatusUpdateJob($order_ref_id,$txnData->user_id , 'failed_order',  $getServicePkId->id, $errorDesc, $statusCode, $utr, 'reversed'))
                                     ->onQueue('payout_update_queue');
                                    TransactionHelper::sendCallback($txnData->user_id, $order_ref_id, 'failed');  
                              
                            }else if (isset($data['status']) &&  in_array($data['status'],$failed_array)) {
                                
                                 $getServicePkId = DB::table('user_services')
                                    ->select('id')->where('user_id', $txnData->user_id )
                                    ->where('service_id', PAYOUT_SERVICE_ID)
                                    ->first();
                                     $errorDesc  = 'Order failed';
                                     $statusCode = '';
                                     $utr        = @$data['utr'];
                                     dispatch(new \App\Jobs\PayoutBalanceDebitAndStatusUpdateJob($order_ref_id,$txnData->user_id, 'failed_order',  $getServicePkId->id, $errorDesc, $statusCode, $utr, 'failed'))
                                     ->onQueue('payout_update_queue');
                                    TransactionHelper::sendCallback($txnData->user_id, $order_ref_id, 'failed');  
                              
                            }    
                                
                         
                      $status = 1;
                    }
                    }
                    if ($status == 1) {
                        $res = ['status' => 200, 'message' => 'Callback data accepected.'];
                    } elseif ($status == 2) {
                        $res = ['status' => 202, 'message' => 'Callback data already exits.'];
                    } elseif ($status == 0) {
                        $res = ['status' => 202, 'message' => 'Please send callback data.'];
                    } else {
                        $res = ['status' => 201, 'message' => 'Callback data is invalid.'];
                    }
                    return json_encode($res);
                    
                    break;
           
           
           
            default:
                Storage::put('default' . time() . '.txt', print_r($post->all(), true));

                $res['status'] = 'FAILURE';
                $res['message'] = 'Unexpected response received';
                $res['time'] = date('Y-m-d H:i:s');

                return response()->json($res);
                break;
        }
        // } catch (Exception $e) {
        //     $res['status'] = 'FAILURE';
        //     $res['message'] = 'Error: ' . $e->getMessage();
        //     $res['time'] = date('Y-m-d H:i:s');

        //     return response()->json($res);
        // }
    }
}
