<?php

namespace App\Http\Controllers\Clients\Api\v1;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;

use Validations\UPIValidation as Validations;
use App\Helpers\CommonHelper;
use App\Helpers\ResponseHelper;
use App\Jobs\PrimaryFundCredit;
use App\Models\UPIMerchant;
use App\Models\UPICollect;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class UPIController extends Controller
{
    /**
     * Client Id Variable
     *
     * @var string
     */
    protected $key;

    /**
     *  Client Secret Variable
     * @var string
     */
    protected $secret;

    /**
     * Base Url Variable
     * @var string
     */
    protected $baseUrl;

    /**
     * header variable
     *
     * @var [array]
     */
    protected $header;

    /**
     * construct function init Client Key,Client Secret and Base Url
     */
    public function __construct()
    {
        $this->baseUrl = env('FIDYPAY_BASE_URL');
        $this->key = base64_decode(env('FIDYPAY_CLIENT_ID'));
        $this->secret = base64_decode(env('FIDYPAY_CLIENT_SECRET'));
        $this->username = base64_decode(env('FIDYPAY_USER_KEY'));
        $this->password = base64_decode(env('FIDYPAY_USER_SECRET'));
        $this->header = ["Content-Type: application/json", "Client-Id: ".$this->key, "Client-Secret: ".$this->secret, "Authorization: Basic ".base64_encode($this->username.":".$this->password).""];
    }

    /**
     * index addCollect function
     *
     * @param Request $request
     * @return void
     */
    public function collect(Request $request)
    {
        $validation = new Validations($request);

        $validator = $validation->collect();

        if($validator->fails()) {
            $resp['code']       = "0x0100";
            $resp['message']    = json_decode(json_encode($validator->errors()), true);
            $resp['status']     = $this::ERROR_STATUS;
            return response()->json($resp);
        }

        $params = [
            'amount' => $request->amount ? $request->amount : '',
            'trxnNote' => $request->txnNote ? $request->txnNote : '',
            'vpa' => $request->vpa ? $request->vpa : '',
            'merchantTrxnRefId' => $this->getTxnId(),
            'optional' => $request->optionalPayeeVpa ? $request->optionalPayeeVpa : '',
        ];

        $requestType = 'collect';
        $userId = CommonHelper::getUserIdUsingKeyAndSecret($request->header());
        $modal = 'fidypay';
        $reqType = 'collect';
        $response = $this->UPICaller($params, $requestType, $userId, $modal, $reqType);
        
        if(isset($response['code'])) {
            if($response['code'] === "0x0200") {
                /* Insert Record In UPI Collect */
                $upiCollect = new UPICollect;
                $upiCollect->user_id = $userId;
                $upiCollect->txn_note = isset($response['trxnNote']) ? $response['trxnNote'] : " ";
                $upiCollect->amount = isset($response['amount']) ? $response['amount'] : '';
                $upiCollect->resp_code = isset($response['code']) ? $response['code'] : " ";
                $upiCollect->description = isset($response['description']) ? $response['description'] : " ";
                $upiCollect->payee_vpa = isset($response['payeeVPA']) ? $response['payeeVPA'] : " ";
                $upiCollect->customer_ref_id = isset($response['customerRefId']) ? $response['customerRefId'] : " ";
                $upiCollect->merchant_txn_ref_id = isset($response['merchantTrxnRefId']) ? $response['merchantTrxnRefId'] : " ";
                $upiCollect->txn_id = isset($response['trxn_id']) ? $response['trxn_id'] : " ";
                $upiCollect->original_order_id = isset($response['originalOrderId']) ? $response['originalOrderId'] : " ";
                $upiCollect->bank_txn_id = isset($response['bankTrxnId']) ? $response['bankTrxnId'] : " ";
                $upiCollect->payer_vpa = isset($response['payorVPA']) ? $response['payorVPA'] : " ";
                $upiCollect->upi_txn_id = isset($response['uPITrxnId']) ? $response['uPITrxnId'] : " ";
                $upiCollect->status = "pending";
                $upiCollect->save();
                 /* End */
                $data = [
                    'amount' => $response['amount'],
                    'txnNote' => $response['trxnNote'],
                    'payeeVPA' => $response['payeeVPA'],
                    'customerRefId' => $response['customerRefId'],
                    'merchantTxnRefId' => $response['merchantTrxnRefId'],
                    'txnId' => $response['trxn_id'],
                    'originalOrderId' => $response['originalOrderId'],
                    'bankTxnId' => $response['bankTrxnId'],
                    'payorVPA' => $response['payorVPA'],
                    'UPITxnId' => $response['uPITrxnId']
                ];
                $code = $response['code'];
                $this->message = $response['description'];
                $status = $this::SUCCESS_STATUS;
            } elseif($response['code'] === "0x0203") {
                if(isset($response['merchantTrxnRefId'])) {
                    $data['merchantTxnRefId'] = $response['merchantTrxnRefId'];
                }
                if(isset($response['trxn_id'])) {
                    $data['txnId'] = $response['trxn_id'];
                }
                $code = $response['code'];
                $this->message = $response['description'];
                $status = $this::FAILED_STATUS;
            } elseif($response['code'] === "0x0201") {
                $code = $response['code'];
                $this->message = 'Something went wrong please try again';
                $status = $this::FAILED_STATUS;
            } else {
                if(isset($response['merchantTrxnRefId'])) {
                    $data['merchantTxnRefId'] = $response['merchantTrxnRefId'];
                }
                if(isset($response['trxn_id'])) {
                    $data['txnId'] = $response['trxn_id'];
                }
                $code = $response['code'];
                $this->message = $response['description'];
                $status = $this::FAILED_STATUS;
            }
        }

        $resp['code']       = $code;
        $resp['message']    = $this->message;
        $resp['status']     = $status;
        if(isset($data)) {
            $resp['data']   = $data;
        }

        return response()->json($resp);
    }

    /**
     * Create Sub Merchant function
     *
     * @param Request $request
     * @return void
     */
    public function merchant(Request $request)
    {
        try{
            $validation = new Validations($request);
            $validator = $validation->merchant();
            if($validator->fails()) {
                $resp['code']       = "0x0100";
                $resp['message']    = json_decode(json_encode($validator->errors()), true);
                $resp['status']     = $this::ERROR_STATUS;
                return response()->json($resp);
            }
            $merchantTxnRefId = $this->getTxnId();
            $mcc = '7299';

            if(empty($request->merchantGenre)){
                $merchantGenre = 'OFFLINE';
            } else {
                $merchantGenre = strtoupper($request->merchantGenre);
            }

            $params = [
                'action' => 'C',
                'merchantBussiessName' => $request->merchantBusinessName,
                'merchantVirtualAddress' => strtolower($request->merchantVirtualAddress).'rafifintech',
                'requestUrl1' => 'https://app.rafifintech.io/api/callbacks/yesbank',
                'panNo' => $request->panNo,
                'contactEmail' => $merchantTxnRefId.'@email.com',
                'gstn' => $request->gstn ? $request->gstn : '',
                'merchantBussinessType' => $request->merchantBusinessType ? $request->merchantBusinessType : '',
                'perDayTxnCount' => $request->perDayTxnCount ? $request->perDayTxnCount : '',
                'perDayTxnLmt' => $request->perDayTxnLmt ? $request->perDayTxnLmt : '',
                'perDayTxnAmt' => $request->perDayTxnAmt ? $request->perDayTxnAmt : '',
                'mobile' => '9999999999',
                'address' => $request->address ? $request->address : '',
                'state' => $request->state ? $request->state : '',
                'city' => $request->city ? $request->city : '',
                'pinCode' => $request->pinCode ? $request->pinCode : '',
                'subMerchantId' => '',
                'merchantTrxnRefId' => $merchantTxnRefId,
                'mcc' => $mcc, //$request->mcc ? $request->mcc : ''
                'merchantGenre' => $merchantGenre,
            ];
            $requestType = 'merchant';
            if(isset($request->auth_data['user_id'])) {
                $userId = $request->auth_data['user_id'];
            } else {
                $userId = CommonHelper::getUserIdUsingKeyAndSecret($request->header());
            }
            $modal = 'fidypay';
            $reqType = 'addMerchant';
            $response = $this->UPICaller($params, $requestType, $userId, $modal, $reqType);
            if(isset($response['code'])) {
                if($response['code'] === "0x0200") {
                    $merchant = new UPIMerchant;
                    $merchant->user_id = $userId;
                    $merchant->merchant_business_name = $response['merchantBussinessName'];
                    $merchant->merchant_virtual_address = $response['merchantVirtualAddress'];
                    $merchant->request_url = $request->requestUrl;
                    $merchant->pan_no = $request->panNo;
                    $merchant->contact_email = $request->contactEmail;
                    $merchant->gstn = $request->gstn;
                    $merchant->merchant_business_type = $request->merchantBusinessType;
                    $merchant->per_day_txn_count = $request->perDayTxnCount;
                    $merchant->per_day_txn_lmt = $request->perDayTxnLmt;
                    $merchant->per_day_txn_amt = $request->perDayTxnAmt;
                    $merchant->mobile = $request->mobile;
                    $merchant->address = $request->address;
                    $merchant->state = $request->state;
                    $merchant->city = $request->city;
                    $merchant->pin_code = $request->pinCode;
                    $merchant->sub_merchant_id = $response['subMerchantId'];
                    $merchant->merchant_txn_ref_id = $merchantTxnRefId;
                    $merchant->mcc = $mcc; //$request->mcc;
                    $merchant->request_id = $response['requestId'];
                    $merchant->crt_date = $response['crtDate'];
                    $merchant->save();
                    $data = [
                        'loginAccess' => $response['loginaccess'],
                        'subMerchantId' => $response['subMerchantId'],
                        'merchantBusinessName' => $response['merchantBussinessName'],
                        'merchantVirtualAddress' => $response['merchantVirtualAddress'],
                        'requestId' => $merchantTxnRefId, //$response['requestId'],
                        'crtDate' => $response['crtDate'],
                        'action' => $response['action']
                    ];
                    $code = $response['code'];
                    $this->message = "Merchant added successfully.";//$response['description'];
                    $status = $this::SUCCESS_STATUS;


                    $dataForDispatch['id'] = $merchant->id;
                    $dataForDispatch['user_id'] = $userId;
                    $dataForDispatch['identifier'] = 'upi_stack_vpa_fee';
                    $dataForDispatch['type'] = 'upi_collect';
                    $dataForDispatch['slug'] = 'upi_create';
                    $dataForDispatch['merchant_txn_ref_id'] = $merchantTxnRefId;

                    //apply VPA creation charges
                    PrimaryFundCredit::dispatch((object) $dataForDispatch, 'upi_stack_creation_fee')->onQueue('primary_fund_queue');

                } elseif($response['code'] === "0x0201") {
                    $code = $response['code'];
                    $this->message = 'Something went wrong please try again';
                    $status = $this::FAILED_STATUS;
                } else {
                    $code = $response['code'];
                    $this->message = $response['description'];
                    $status = $this::FAILED_STATUS;
                }
            }
            $resp['code']       = $code;
            $resp['message']    = $this->message;
            $resp['status']     = $status;
            if(isset($data)) {
                $resp['data']   = $data;
            }
            return response()->json($resp);
        }
        catch(Exception $e){
            $resp['code']       = "0x0202";
            $resp['message']    = "Error: ".$e->getMessage();
            $resp['status']     = $this::FAILED_STATUS;
            return response()->json($resp);
        }
        
    }



    /**
     * Generate Dynamic QR Code 
     */
    public function generateDynamicQrCode(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'vpaAddress' => 'required|min:3',
                'amount' => 'required|numeric|min:1',
                'referenceId' => 'nullable|alpha_num|min:3',
                'note' => 'nullable|min:3'
            ]
        );


        if ($validator->fails()) {
            $message = json_decode(json_encode($validator->errors()), true);
            return ResponseHelper::missing('Some params are missing.', $message);
        }


        try{

            if(isset($request->auth_data['user_id'])) {
                $userId = $request->auth_data['user_id'];
            } else {
                $userId = CommonHelper::getUserIdUsingKeyAndSecret($request->header());
            }

            //check VPA address is available in merchant table or not
            $merchantInfo = DB::table('upi_merchants')->select('id', 'merchant_virtual_address', 'merchant_business_name')
                ->where('merchant_virtual_address', strtolower($request->vpaAddress))
                ->where('user_id', $userId)
                ->first();

            if(empty($merchantInfo)){
                return ResponseHelper::failed("VPA address is not found.");
            }


            $merchant_business_name = rawurlencode($merchantInfo->merchant_business_name);

            if(empty($request->referenceId)){
                $referenceId = '&tr='.CommonHelper::getRandomString('USTD', false);
            }else{
                $referenceId = '&tr='.rawurlencode($request->referenceId);
            }

            if(empty($request->note)){
                $note = '&tn='.rawurlencode('via rafifintech');
            } else{
                $note = '&tn='.rawurlencode($request->note);
            }

            $qrCode = "upi://pay?pa={$merchantInfo->merchant_virtual_address}&pn={$merchant_business_name}&am={$request->amount}{$referenceId}{$note}";

            $qrCode = "data:image/png;base64,". base64_encode(QrCode::margin(1)->format('png')->size(320)->generate($qrCode));

            return ResponseHelper::success("QR Code generated successfully", ['qrCode' => $qrCode]);


        } catch(Exception $e){
            return ResponseHelper::swwrong($e->getMessage());
        }
    }


    /**
     * Generate Dynamic QR Code 
     */
    public function generateStaticQrCode(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'vpaAddress' => 'required|min:3',
                'referenceId' => 'nullable|alpha_num|min:3',
                'note' => 'nullable|min:3'
            ]
        );


        if ($validator->fails()) {
            $message = json_decode(json_encode($validator->errors()), true);
            return ResponseHelper::missing('Some params are missing.', $message);
        }


        try{

            if(isset($request->auth_data['user_id'])) {
                $userId = $request->auth_data['user_id'];
            } else {
                $userId = CommonHelper::getUserIdUsingKeyAndSecret($request->header());
            }

            //check VPA address is available in merchant table or not
            $merchantInfo = DB::table('upi_merchants')->select('id', 'merchant_virtual_address', 'merchant_business_name')
                ->where('merchant_virtual_address', strtolower($request->vpaAddress))
                ->where('user_id', $userId)
                ->first();

            if(empty($merchantInfo)){
                return ResponseHelper::failed("VPA address is not found.");
            }


            $merchant_business_name = rawurlencode($merchantInfo->merchant_business_name);

            if(empty($request->referenceId)){
                $referenceId = '&tr='.CommonHelper::getRandomString('USTS', false);
            }else{
                $referenceId = '&tr='.rawurlencode($request->referenceId);
            }

            if(empty($request->note)){
                $note = '&tn='.rawurlencode('via rafifintech');
            } else{
                $note = '&tn='.rawurlencode($request->note);
            }

            $qrCode = "upi://pay?pa={$merchantInfo->merchant_virtual_address}&pn={$merchant_business_name}{$referenceId}{$note}";

            $qrCode = "data:image/png;base64,". base64_encode(QrCode::margin(1)->format('png')->size(320)->generate($qrCode));

            return ResponseHelper::success("QR Code generated successfully", ['qrCode' => $qrCode]);

        } catch(Exception $e){
            return ResponseHelper::swwrong($e->getMessage());
        }
    }


    /**
     * transaction status check function
     *
     * @param Request $request
     * @return void
     */
    public function status(Request $request, $txnId)
    {
        if(!$txnId) {
            $resp['code']       = "0x0100";
            $resp['message']    = "UPI txnId required.";
            $resp['status']     = $this::ERROR_STATUS;
            return response()->json($resp);
        }

        $params = [
            'txnId' => $txnId
        ];

        $requestType = 'status';
        $userId = CommonHelper::getUserIdUsingKeyAndSecret($request->header());
        $modal = 'fidypay';
        $reqType = 'statusCheck';
        $response = $this->UPICaller($params, $requestType, $userId, $modal, $reqType);

        if(isset($response['code']) && $response['code'] != "0x0203") {
            if($response['code'] === "0x0200") {
                $data = [
                    'approvalNo' => $response['approvalNo'],
                    'txnNote' => $response['trxnNote'],
                    'amount' => $response['amount'],
                    'npciTxnId' => $response['nPCITrxnId'],
                    'merchantTxnRefId' => $response['merchantTrxnRefId'],
                    'customerRefId' => $response['customerRefId'],
                    'txnId' => $response['trxn_id'],
                    'bankTrxnId' => $response['bankTrxnId'],
                    'payerVPA' => $response['payorVPA'],
                    'payerName' => $response['payerName'],
                    'payerAccNo' => $response['payerAccNo'],
                    'payerIFSCCode' => $response['payerIFSCCode'],
                    'txnAuthDate' => $response['trxnAuthDate'],
                ];
                $code = $response['code'];
                $this->message = $response['description'];
                $status = $this::SUCCESS_STATUS;
            } elseif($response['code'] === "0x0201") {
                $code = $response['code'];
                $this->message = 'Something went wrong please try again';
                $status = $this::FAILED_STATUS;
            } else {
                if(isset($response['originalOrderId'])) {
                    $data['originalOrderId'] = $response['originalOrderId'];
                }
                $code = $response['code'];
                $this->message = str_replace("trxn_id ", "UPI txnId", $response['description']);
                $status = $this::FAILED_STATUS;
            }
        }

        $resp['code']       = $code;
        $resp['message']    = $this->message;
        $resp['status']     = $status;
        if(isset($data)) {
            $resp['data']   = $data;
        }

        return response()->json($resp);
    }

    public function verify(Request $request,$vpa)
    {
        if(!$vpa) {
            $resp['code']       = "0x0100";
            $resp['message']    = "VPA field is required.";
            $resp['status']     = $this::ERROR_STATUS;
            return response()->json($resp);
        }

        $params = [
            'vpa' => $vpa
        ];

        $requestType = 'verify';
        $userId = CommonHelper::getUserIdUsingKeyAndSecret($request->header());
        $modal = 'fidypay';
        $reqType = 'verifyVPA';
        $response = $this->UPICaller($params, $requestType, $userId, $modal, $reqType);

        if(isset($response['code']) && $response['code'] != "0x0203") {
            if($response['code'] === "0x0200") {
                $data = [
                    'maskName' => $response['maskName'],
                    'bankTxnId' => $response['bankTrxnId'],
                    'virtualAddress' => $response['virtualAddress'],
                    'status' => $response['status'],
                ];

                if(isset($response['statusDescription'])) {
                    $description = $response['statusDescription'];
                }

                if(isset($response['description'])) {
                    $description = $response['description'];
                }

                $code = $response['code'];
                $this->message = $description;
                $status = $this::SUCCESS_STATUS;


                //insert request record
                $dataInsert = [
                    'user_id' => $userId,
                    'vpa' => $vpa,
                    'request_id' => CommonHelper::getRandomString('VPFY', false),
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s')
                ];

                $insertId = DB::table('upi_verify_requests')->insertGetId($dataInsert);

                $dataForDispatch['id'] = $insertId;
                $dataForDispatch['user_id'] = $userId;
                $dataForDispatch['identifier'] = 'upi_stack_verify_fee';
                $dataForDispatch['type'] = 'upi_collect';
                $dataForDispatch['slug'] = 'upi_verify';
                $dataForDispatch['request_id'] = $dataInsert['request_id'];

                //apply VPA creation charges
                PrimaryFundCredit::dispatch((object) $dataForDispatch, 'upi_stack_verify_fee')->onQueue('primary_fund_queue');


            } elseif($response['code'] === "0x0201") {
                $code = $response['code'];
                $this->message = 'Something went wrong please try again';
                $status = $this::FAILED_STATUS;
            } else {
                $code = $response['code'];
                $this->message = $response['description'];
                $status = $this::FAILED_STATUS;
            }
        }
        if(isset($code)) {
            $resp['code']       = $code;
            $resp['status']     = $status;
            $resp['message']    = $this->message;
        } else {
            $resp['code']       = "0x0201";
            $resp['status']     = $this::FAILED_STATUS;
            $resp['message']    = 'Something went wrong please try again';
        }
        
        
        if(isset($data)) {
            $resp['data']   = $data;
        }

        return response()->json($resp);
    }

    public function getTxnId()
    {
        return CommonHelper::getRandomString();
    }

    public function UPICaller($params, $requestType, $userId, $modal, $reqType)
    {
        switch ($requestType) {
            case 'collect':
                $request = $params;
                $url = $this->baseUrl."/collect";
            break;

            case 'merchant':
                $request = $params;

                $url = $this->baseUrl.'/createSubMerchant';
            break;

            case 'status':
                $request = [];
                $url = $this->baseUrl."/status/".$params['txnId'];
            break;

            case 'verify':
                $request = [];
                $url = $this->baseUrl.'/checkVirtualAddress/'.$params['vpa'];
            break;
        }
        
        $result = CommonHelper::curl($url, "POST", json_encode($request) , $this->header, 'yes', $userId, $modal, $reqType);
        $response = json_decode($result['response'], 1);
        return $response;
    }

    public function deleteMerchant(Request $request,$vpa)
    {
        $merchantTxnRefId = $this->getTxnId();
        $mcc = '7299';
        $code= "0x0201";
        if(empty($request->merchantGenre)){
            $merchantGenre = 'OFFLINE';
        } else {
            $merchantGenre = strtoupper($request->merchantGenre);
        }
        if(is_numeric($vpa))
        {
            $merchant = UPIMerchant::where('user_id',$vpa)->where('is_active',1)->limit(100)->orderBy('id','desc')->get();
        }else
        {
            $merchant = UPIMerchant::where('merchant_virtual_address',$vpa)->where('is_active',1)->orderBy('id','desc')->get();
        }
        

        //print_r($merchant);
        if(!empty($merchant))
        {
           foreach($merchant as $val)
           {
        
            $params = [
                'action' => 'D',
                'merchantBussiessName' => $val->merchant_business_name,
                'merchantVirtualAddress' => "string",
                'requestUrl1' => "string",
                'panNo' => "string",
                'contactEmail' => "string",
                'gstn' => "string",
                'merchantBussinessType' => "string",
                'perDayTxnCount' => "string",
                'perDayTxnLmt' => "string",
                'perDayTxnAmt' => "string",
                'mobile' => "string",
                'address' => "string",
                'state' => "string",
                'city' => "string",
                'pinCode' => "string",
                'subMerchantId' => $val->sub_merchant_id,
                //'merchantTrxnRefId' => $merchantTxnRefId,
                'mcc' => "string", //$request->mcc ? $request->mcc : ''
                'merchantGenre' => "string",
            ];
            $requestType = 'merchant';
            if(isset($request->auth_data['user_id'])) {
                $userId = $request->auth_data['user_id'];
            } else {
                $userId = CommonHelper::getUserIdUsingKeyAndSecret($request->header());
            }
            $modal = 'fidypay';
            $reqType = 'deleteMerchant';
            $response = $this->UPICaller($params, $requestType, $userId, $modal, $reqType);
            if(isset($response['code'])) {
                if($response['code'] === "0x0200") {
                    $merchantU = UPIMerchant::where('id',$val->id)->update(array('is_active'=>0));
                    
                $data = [
                            'loginAccess' => $response['loginaccess'],
                            'subMerchantId' => $response['subMerchantId'],
                            'merchantBusinessName' => $response['merchantBussinessName'],
                            'merchantVirtualAddress' => $response['merchantVirtualAddress'],
                            'requestId' => $merchantTxnRefId, //$response['requestId'],
                            'crtDate' => $response['crtDate'],
                            'action' => $response['action']
                        ];
                $code = $response['code'];
                $this->message = "Merchant deleted successfully.";//$response['description'];
                $status = $this::SUCCESS_STATUS;
            }
            elseif($response['code'] === "0x0201") {
                    $code = $response['code'];
                    $this->message = 'Something went wrong please try again';
                    $status = $this::FAILED_STATUS;
                } else {
                    $code = $response['code'];
                    $this->message = $response['description'];
                    $status = $this::FAILED_STATUS;
                }
            }
    
        $resp['code']       = $code;
        $resp['message']    = $this->message;
        $resp['status']     = isset($status)?$status:$this::FAILED_STATUS;
        if(isset($data)) {
            $resp['data']   = $data;
        }
        //return response()->json($resp);
        }
    }
    else
    {
        $this->message = 'No record found.';
    }
    return response()->json($resp);
}

}
