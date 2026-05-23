<?php

namespace App\Http\Controllers\Api\v1;

use App\Helpers\ActivityLogHelper;
use App\Helpers\CommonHelper;
use App\Helpers\ResponseHelper;
use App\Helpers\TransactionHelper;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Validations\RechargeValidation as Validations;
use App\Models\User;
use App\Models\BusinessInfo;
use App\Models\IpWhitelist;
use App\Models\Webhook;
use App\Models\UserService;
use App\Services\RechargeService;
use App\Models\Recharge;
use App\Jobs\SendTransactionEmailJob;
use App\Models\Agent;
use App\Models\UserConfig;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class RechargeController extends Controller
{
    public function payment(Request $request,RechargeService $rechageService)
    {
        $validation = new Validations($request);
        $validator = $validation->payment();
        if ($validator->fails()) {
                $this->message = $validator->errors();
        }else
        {
            $provider = DB::table('providers')->select('recharge1')->where('id',$request->providername)->first();
            $user = User::with('businessName')->where('id',Auth::user()->id)->first();
            
            $url = "https://api.instantpay.in/marketplace/utilityPayments/payment";
            $header = array(
              'Accept: application/json',
              'Content-Type: application/json',
              'X-Ipay-Endpoint-Ip:' . $request->ip(),
              'X-Ipay-Client-Secret:'.env('AEPS_CLIENT_SECRET'),
              'X-Ipay-Client-Id:'.env('AEPS_CLIENT_ID'),
              'X-Ipay-Auth-Code: 1',
              'X-Ipay-Outlet-Id: 366354',  
            );
                   
            $orderRefId = $request['txnid'] ='RECH'.CommonHelper::getRandomString('', false, 4);
            
            $parameters = [
              "billerId"=>$provider->recharge1,
              "externalRef"=>$request->txnid,
              "enquiryReferenceId"=>$request->txnid,
              "inputParameters" => [
                   "param1" => $request->number,
                   
                   ],
              "initChannel"=>"AGT",
              "deviceInfo"  =>  [
                   "terminalId"  => '170369',
                   "mobile"   =>  Auth::user()->mobile,
                   "geoCode"  =>  '20.5936,78.9628',
                   "postalCode"  =>  $user->businessName->pincode
               ],
              "paymentMode"=>"Cash",
              "paymentInfo"=>[
                   "Remarks"=>"CashPayment"
               ],
             "remarks" => [
                  "param1" => Auth::user()->mobile,
                  
              ],
             "transactionAmount"=> $request->amount         
            ];
            
            $taxData = self::getFeeAndTaxs(Auth::user()->id, 'recharge');
            $RequestData = [
                    "userid"   => '',
                    "password" => '',
                    "mobile"   => @$request->phone,
                    "amount"   => @$request->amount,
                    "opt"      => @$request->providername,
                    "agentid"  => @$orderRefId,
                    "fmt"      => 'json'
                ];

                $orderInserted = Recharge::create(Auth::user()->id, $RequestData,  $taxData);
                if ($orderInserted['status']) {
         
                    $ocr = Recharge::moveOrderToProcessingByOrderId(Auth::user()->id, $orderRefId, $taxData['fee'], $taxData['tax'], 'recharge_debited_fund');
                    
                    if ($ocr['status']) {
                        
                        $response = $rechageService->initRech($parameters, $url,$header, 'recharge', @Auth::user()->id, 'yes', 'recharge', 'POST');
                        //dd($response['response']['response']);
                        $result = json_decode($response['response']['response']);
                        //dd($result);
                        if($result->statuscode=='TXN')
                        {
                            $data = [
                                'stan_no' => @$decodedResponse->AgentID,
                                'status' => 'processed',
                                'bank_reference' =>  @$decodedResponse->RBID,
                            ];

                            Recharge::updateRecord( ['order_ref_id' => $orderRefId], $data);
                            $this->message  = "Recahrge Order created successfully";
                        }else
                        {
                            $this->status_code = '100';
                            $this->message_object = true;
                            $this->message = array('message' => $result->status);
                        }
                        $this->status   = true;
                        $this->modal    = true;
                        $this->alert    = true;
                        //$this->message  = "Recahrge Order created successfully";
                        $this->redirect = true;
                        return $this->populateresponse();
                    }else
                    {
                        $this->status_code = '100';
                        $this->status = true;
                        $this->modal = true;
                        $this->alert = true;
                        $this->message_object = true;
                        $this->message = array('message' => $ocr['message']);
                        $this->redirect = true;
                        return $this->populateresponse();
                    }
                    
                }
        }
        
        return response()->json(
                $this->populate([
                    'message'   => $this->message,
                    'status'    => false,
                    'data'      => $this->message
                ])
            );
    }
    
    public static function getFeeAndTaxs($userId, $slug)
    {
        $resp['fee'] = 0;
        $resp['tax'] = 0;
        $resp['margin'] = "";
        $resp['product_id'] = "";
        @$resp['message'] = "init";
        try {
            //code...
                $getProductId = CommonHelper::getProductId($slug, 'recharge');
                $productId = isset($getProductId->product_id) ? $getProductId->product_id : "";
                $getFeesAndTaxes = TransactionHelper::getFeesAndTaxes($productId, 0, $userId);
                $resp['fee'] = isset($getFeesAndTaxes['fee']) ? $getFeesAndTaxes['fee'] : 0;
                $resp['tax'] = isset($getFeesAndTaxes['tax']) ? $getFeesAndTaxes['tax'] : 0;
                $resp['margin'] = isset($getFeesAndTaxes['margin']) ? $getFeesAndTaxes['margin'] : "";
                $resp['product_id'] = isset($productId) ? $productId : "";
                @$resp['message'] = "success";
        } catch (\Exception  $e) {
            $resp['fee'] = 0;
            $resp['tax'] = 0;
            $resp['margin'] = "";
            @$resp['message'] = "no record found. ".SOMETHING_WENT_WRONG;
        }

        return $resp;
    }
}