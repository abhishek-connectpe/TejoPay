<?php

namespace App\Http\Controllers\Clients\Api\v1;

use App\Helpers\CommonHelper;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Validations\RechargeValidation as Validations;
use App\Helpers\ResponseHelper as Response;
use App\Helpers\TransactionHelper;
use App\Helpers\WebhookHelper;
use App\Models\Recharge;
use App\Models\Webhook;
use App\Services\RechargeService;
use Exception;
use Illuminate\Support\Facades\DB;

class RechargeController extends Controller
{


    protected const DOCUMENT_URI = '/rechargesplan/api/XTLPlanAPI';
    protected const DOCUMENT_RECHARGE_URI = '/rafifintechrecharge/api';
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
        $this->baseUrl = env('RECH_BASE_URL_UNIQUE');
        $this->user    = env('RECH_USER_UNIQUE');
        $this->pass    = env('RECH_PASS_UNIQUE');
     
    }

    /**
     * Recharge planAndOffers function
     *
     * @param Request $request
     * @return void
     */
    public function planAndOffers(Request $request, RechargeService $rechageService)
    {
        try {
    
            $validations = Validations::init($request, 'planAndOffers');
        
            if ($validations['status'] == true) {


                $respData = self::validateRequest($request);
                if ($respData['status'] == false) {
                    return Response::failed($respData['message']);
                }
     
                $body = $respData['data'];
                $uri = $respData['uri'];
                $responseMethod = $respData['responseMethod'];
                $response = $rechageService->init($body, self::DOCUMENT_URI . '/'.$uri, 'getPlan', $request['auth_data']['user_id'], 'yes');
           
                if (isset($response['response']['response']->statuscode) && $response['response']['response']->statuscode == '000') {

                    if (isset($response['response']['response']->data->status) && @$response['response']['response']->data->status == 0) {

                        return Response::failed(preg_replace('/[A-Z]/', ' $0', @$response['response']['response']->data->desc));
                    }
           
                    $resp = self::respFormat($response['response']['response'], $responseMethod, 1);

                    if (@$resp['status'] === 0) {
                        return Response::failed(@$resp['message']);
                    }
                    return Response::success('Plan fetched successfully.', $resp);
                } else {
                    return Response::failed(@$response['response']['response']->message, $response['response']['response']);
                }
            } else {
                return Response::failed($validations['message']);
            }
        } catch (Exception $e) {
            if (str_contains($e->getMessage(), CONNECTION_TIMEOUT_MSG_RESPONSE)) {
                return Response::timeout(CONNECTION_TIMEOUT_MSG);
            }
            return Response::swwrong(SOMETHING_WENT_WRONG);
        }
    }


    /**
     * Recharge Plan function
     *
     * @param Request $request
     * @return void
     */
    public function rechargePlan(Request $request, RechargeService $rechageService)
    {
        try {
            $validations = Validations::init($request, 'rechargePlan');
            if ($validations['status'] == true) {
                
                $data = $request->all();
                $body = [
                    "cricle" => @$data['circle'],
                    "Operator" => @$data['operator']
                ];

                $response = $rechageService->init($body, self::DOCUMENT_URI . '/simpleplan', 'getPlan', $request['auth_data']['user_id'], 'yes');

                if (isset($response['response']['response']->statuscode) && $response['response']['response']->statuscode == '000') {

                    $resp = self::respFormat($response['response']['response'], 'plan', 1);
                    if (@$resp['status'] === 0) {
                        return Response::failed(@$resp['message']);
                    }
                    return Response::success('Plan fetched successfully.', $resp);
                } else {
                    return Response::failed(@$response['response']['response']->message, $response['response']['response']);
                }
            } else {
                return Response::failed($validations['message']);
            }
        } catch (Exception $e) {
            if (str_contains($e->getMessage(), CONNECTION_TIMEOUT_MSG_RESPONSE)) {
                return Response::timeout(CONNECTION_TIMEOUT_MSG);
            }
            return Response::swwrong(SOMETHING_WENT_WRONG);
        }
    }


    /**
     * Recharge circle function
     *
     * @param Request $request
     * @return void
     */
    public function circle()
    {
        try {
            $res = DB::table('mst_circles')->select('id as circleId', 'name as circleName')->get();
            return Response::success('Circle fetched successfully.', $res);
        } catch (Exception $e) {
            if (str_contains($e->getMessage(), CONNECTION_TIMEOUT_MSG_RESPONSE)) {
                return Response::timeout(CONNECTION_TIMEOUT_MSG);
            }
            return Response::swwrong(SOMETHING_WENT_WRONG);
        }
    }


    /**
     * R Offer Plan function
     *
     * @param Request $request
     * @return void
     */
    public function rOfferPlan(Request $request, RechargeService $rechageService)
    {
        try {
            $validations = Validations::init($request, 'rOfferPlan');
            if ($validations['status'] == true) {
                $data = $request->all();
                $data['operator'] = self::getROfferPlanFormat($data['operator']);
                $body = [
                    "phno" => @$data['phone'],
                    "Operator" => @$data['operator']
                ];

                $response = $rechageService->init($body, self::DOCUMENT_URI . '/rofferplan', 'mobileOffer', $request['auth_data']['user_id'], 'yes');

                if (isset($response['response']['response']->statuscode) && $response['response']['response']->statuscode == '000') {
                    $resp = self::respFormat($response['response']['response'], 'roffer', 1);

                    if (@$resp['status'] === 0) {
                        return Response::failed(@$resp['message']);
                    }
                    return Response::success('Plan fetched successfully.', $resp);
                } else {
                    return Response::failed(@$response['response']['response']->message, $response['response']['response']);
                }
            } else {
                return Response::failed($validations['message']);
            }
        } catch (Exception $e) {
            if (str_contains($e->getMessage(), CONNECTION_TIMEOUT_MSG_RESPONSE)) {
                return Response::timeout(CONNECTION_TIMEOUT_MSG);
            }
            return Response::swwrong(SOMETHING_WENT_WRONG);
        }
    }

    /**
     * dth customer info function
     *
     * @param Request $request
     * @return void
     */
    public function dthCustomerInfo(Request $request, RechargeService $rechageService)
    {
        try {
            $validations = Validations::init($request, 'rOfferPlan');
            if ($validations['status'] == true) {
                $data = $request->all();

                
                $data['operator'] = str_replace("DIGITAL", "dth", $data['operator']);
                $operator = ucfirst(CommonHelper::case($data['operator'], 'l'));
                $data['operator'] = preg_replace("/\s+/", "", $operator);

                if ($data['operator'] == "Tatasky") {
                    $data['operator'] = "TataSky";
                }
                if ($data['operator'] == "Sundirecttv") {
                    $data['operator'] = "Sundirect";
                }
                if ($data['operator'] == "Videocond2h") {
                    $data['operator'] = "Videocon";
                }
               
                
                $body = [
                    "phno" => @$data['phone'],
                    "Operator" => @$data['operator']
                ];

                $response = $rechageService->init($body, self::DOCUMENT_URI . '/dthcustomerinfo', 'dthCustomerInfo', $request['auth_data']['user_id'], 'yes');

                if (isset($response['response']['response']->statuscode) && $response['response']['response']->statuscode == '000') {
             
                    if (@$response['response']['response']->data->status === 0) {
                        return Response::failed(@$response['response']['response']->data->desc);
                    }
                    $res = [
                        "Balance" => @$response['response']['response']->data->Balance,
                        "Customer Name" => @$response['response']['response']->data->customerName,
                        "Next Recharge Date" => @$response['response']['response']->data->NextRechargeDate,
                        "Status" => @$response['response']['response']->data->status,
                        "Plan Name" => @$response['response']['response']->data->planname,
                        "Monthly Recharge" =>  @$response['response']['response']->data->MonthlyRecharge,
                    ];

                    return Response::success('Customer info fetched successfully.', $res);
                } else {
                    return Response::failed(@$response['response']['response']->message);
                }
            } else {
                return Response::failed($validations['message']);
            }
        } catch (Exception $e) {
            if (str_contains($e->getMessage(), CONNECTION_TIMEOUT_MSG_RESPONSE)) {
                return Response::timeout(CONNECTION_TIMEOUT_MSG);
            }
            return Response::swwrong(SOMETHING_WENT_WRONG);
        }
    }

    /**
     * dth plan function
     *
     * @param Request $request
     * @return void
     */
    public function dthPlan(Request $request, RechargeService $rechageService)
    {
        try {
            $validations = Validations::init($request, 'dthPlan');
            if ($validations['status'] == true) {
                $data = $request->all();
                $data['operator'] = str_replace("DIGITAL", "dth", $data['operator']);
                $data['operator'] = ucwords(CommonHelper::case($data['operator'], 'l'));

                if ( $data['operator'] == "Sun Direct Tv") {
                    $data['operator'] = "Sun Direct";
                }
                if ( $data['operator'] == "Videocon D2h") {
                    $data['operator'] = "Videocon";
                }
                if ( $data['operator'] == "Dish Tv") {
                    $data['operator'] = "Dish TV";
                }
                $body = [
                    "Operator" => @$data['operator']
                ];

                $response = $rechageService->init($body, self::DOCUMENT_URI . '/dthPlan', 'dthPlan', $request['auth_data']['user_id'], 'yes');

                if (isset($response['response']['response']->statuscode) && $response['response']['response']->statuscode == '000') {
                    $resp = self::respFormat($response['response']['response'], 'dthPlan', 1);

                    if (@$resp['status'] === 0) {
                        return Response::failed(@$resp['message']);
                    }
                    return Response::success('DTH Plan fetched successfully.', $resp);
                } else {
                    return Response::failed(@$response['response']['response']->message, @$response['response']['response']);
                }
            } else {
                return Response::failed($validations['message']);
            }
        } catch (Exception $e) {
           
            if (str_contains($e->getMessage(), CONNECTION_TIMEOUT_MSG_RESPONSE)) {
                return Response::timeout(CONNECTION_TIMEOUT_MSG);
            }
            return Response::swwrong(SOMETHING_WENT_WRONG);
        }
    }

    /**
     * dthCustomerInfoWithMobile function
     *
     * @param Request $request
     * @return void
     */
    public function dthCustomerInfoWithMobile(Request $request, RechargeService $rechageService)
    {
        try {
            $validations = Validations::init($request, 'customerInfo');
            if ($validations['status'] == true) {
                $data = $request->all();
                $fstchar = substr($data['number'], 0, 1);

                if ($fstchar >= 6) {
                    $data['type'] = 'phone';
                } else {
                    $data['type'] = 'custId';
                }

                $data['operator'] = self::getCircleAndOperatorId('mst_operators', $request->operatorId);

                $data['operator'] = str_replace("DIGITAL", "dth", $data['operator']);
                $operator = ucfirst(CommonHelper::case($data['operator'], 'l'));
                $data['operator'] = preg_replace("/\s+/", "", $operator);

                if ($data['operator'] == "Tatasky") {
                    $data['operator'] = "TataSky";
                }
                if ($data['operator'] == "Sundirecttv") {
                    $data['operator'] = "Sundirect";
                }
                if ($data['operator'] == "Videocond2h") {
                    $data['operator'] = "Videocon";
                }

                $body = [
                    "phno" => @$data['number'],
                    "Operator" => @$data['operator']
                ];
 

               
                if ($data['type'] == 'phone') {
                    $response = $rechageService->init($body, self::DOCUMENT_URI . '/dthcustomerinfowithmobile', 'dthcustomerinfowithmobile', $request['auth_data']['user_id'], 'yes');
                } else {

                    $data['operator'] = str_replace("DIGITAL", "dth", $data['operator']);
                    $operator = ucfirst(CommonHelper::case($data['operator'], 'l'));
                    $data['operator'] = preg_replace("/\s+/", "", $operator);

                    if ($data['operator'] == "Tatasky") {
                        $data['operator'] = "TataSky";
                    }
                    if ($data['operator'] == "Sundirecttv") {
                        $data['operator'] = "Sundirect";
                    }
                    if ($data['operator'] == "Videocond2h") {
                        $data['operator'] = "Videocon";
                    }
                    $body = [
                        "phno" => @$data['number'],
                        "Operator" => @$data['operator']
                    ];

                    $response = $rechageService->init($body, self::DOCUMENT_URI . '/dthcustomerinfo', 'dthcustomerinfo', $request['auth_data']['user_id'], 'yes');
                }

                if (isset($response['response']['response']->statuscode) && $response['response']['response']->statuscode == '000') {

                    if (isset($response['response']['response']->data->status) && $response['response']['response']->data->status == '0') {
                        return Response::failed(@$response['response']['response']->data->desc);
                    }

                    if ($data['type'] == 'phone') {
                        $resp = [
                            'number' => @$response['response']['response']->data->Custmerid,
                            'monthlyRecharge' => @$response['response']['response']->data->MonthlyRecharge,
                            'balance' => @$response['response']['response']->data->Balance,
                            'customerName' => @$response['response']['response']->data->customerName,
                            'currentStatus' => @$response['response']['response']->data->status,
                            'nextRechargeDate' => @$response['response']['response']->data->NextRechargeDate,
                            'planName' => @$response['response']['response']->data->planname,
                        ];
                    } else {
                        $resp = [
                            "number" => $data['number'],
                            "balance" => @$response['response']['response']->data->Balance,
                            "customerName" => @$response['response']['response']->data->customerName,
                            "nextRechargeDate" => @$response['response']['response']->data->NextRechargeDate,
                            "currentStatus" => @$response['response']['response']->data->status,
                            "planName" => @$response['response']['response']->data->planname,
                            "monthlyRecharge" =>  @$response['response']['response']->data->MonthlyRecharge,
                        ];
                    }
                    return Response::success('DTH customer info fetched successfully.', $resp);
                } else {
                    return Response::failed(@$response['response']['response']->message);
                }
            } else {
                return Response::failed($validations['message']);
            }
         } catch (Exception $e) {
            if (str_contains($e->getMessage(), CONNECTION_TIMEOUT_MSG_RESPONSE)) {
                return Response::timeout(CONNECTION_TIMEOUT_MSG);
            }
            return Response::swwrong(SOMETHING_WENT_WRONG);
        }
    }


    /**
     * dthPlanWithChannel function
     *
     * @param Request $request
     * @return void
     */
    public function dthPlanWithChannel(Request $request, RechargeService $rechageService)
    {
        try {
            $validations = Validations::init($request, 'dthPlan');
            if ($validations['status'] == true) {
                $data = $request->all();
                $body = [
                    "operator" => @$data['operator']
                ];

                $response = $rechageService->init($body, self::DOCUMENT_URI . '/dthplanwithchannel', 'dthPlanWithChannel', $request['auth_data']['user_id'], 'yes');

                if (isset($response['response']['response']->statuscode) && $response['response']['response']->statuscode == '000') {

                    $resp = self::respFormat($response['response']['response'], 'dthPlanWithChannel', 1);
                    if (@$resp['status'] === 0) {
                        return Response::failed(@$resp['message']);
                    }
                    return Response::success('DTH Plan fetched successfully.', $resp);
                } else {
                    return Response::failed(@$response['response']['response']->message, $response['response']['response']);
                }
            } else {
                return Response::failed($validations['message']);
            }
        } catch (Exception $e) {
            if (str_contains($e->getMessage(), CONNECTION_TIMEOUT_MSG_RESPONSE)) {
                return Response::timeout(CONNECTION_TIMEOUT_MSG);
            }
            return Response::swwrong(SOMETHING_WENT_WRONG);
        }
    }


    /**
     * dthROffer function
     *
     * @param Request $request
     * @return void
     */
    public function dthROffer(Request $request, RechargeService $rechageService)
    {
        try {
            $validations = Validations::init($request, 'dthROffer');
            if ($validations['status'] == true) {
                $data = $request->all();
                $operator = ucwords(CommonHelper::case($data['operator'], 'l'));
                $data['operator'] = preg_replace("/\s+/", "", $operator);
                if ($data['operator'] == 'AirtelDigital') {
                    $data['operator'] = "Airteldth";
                }
                $body = [
                    "custid" => @$data['custId'],
                    "operator" => @$data['operator']
                ];

                $response = $rechageService->init($body, self::DOCUMENT_URI . '/dthroffer', 'dthROffer', $request['auth_data']['user_id'], 'yes');

                if (isset($response['response']['response']->statuscode) && $response['response']['response']->statuscode == '000') {
        
                 
                    $resp = self::respFormat($response['response']['response'], 'roffer', 1);
                    if (@$resp['status'] === 0) {
                        return Response::failed(@$resp['message']);
                    }
                    return Response::success('DTH offer fetched successfully.', $resp);
                } else {
                    return Response::failed(@$response['response']['response']->message, $response['response']['response']);
                }
            } else {
                return Response::failed($validations['message']);
            }
        } catch (Exception $e) {
            if (str_contains($e->getMessage(), CONNECTION_TIMEOUT_MSG_RESPONSE)) {
                return Response::timeout(CONNECTION_TIMEOUT_MSG);
            }
            return Response::swwrong(SOMETHING_WENT_WRONG);
        }
    }

        
    /**
     * getOperatorAndCircle function
     *
     * @param Request $request
     * @return void
     */
    public function getOperatorAndCircle(Request $request, RechargeService $rechageService)
    {
        try {
            $validations = Validations::init($request, 'getOperatorAndCircle');
            if ($validations['status'] == true) {
                $data = $request->all();
                $body = [
                    "phno" => @$data['number'],
                ];

                $response = $rechageService->init($body, self::DOCUMENT_URI . '/operatorcheck', 'dthROffer', $request['auth_data']['user_id'], 'yes');

                if (isset($response['response']['response']->statuscode) && $response['response']['response']->statuscode == '000') {

                    if (@$response['response']['response']->data->status == '0') {
                        return Response::failed('No record found.');
                    }
                    return Response::success('Operator fetched successfully.', $response['response']['response']->data);
                } else {
                    return Response::failed(@$response['response']['response']->message, $response['response']['response']);
                }
            } else {
                return Response::failed($validations['message']);
            }
        } catch (Exception $e) {
            if (str_contains($e->getMessage(), CONNECTION_TIMEOUT_MSG_RESPONSE)) {
                return Response::timeout(CONNECTION_TIMEOUT_MSG);
            }
            return Response::swwrong(SOMETHING_WENT_WRONG);
        }
    }


    /**
     * dthHeavyRefresh function
     *
     * @param Request $request
     * @return void
     */
    public function dthHeavyRefresh(Request $request, RechargeService $rechageService)
    {
        try {
            $validations = Validations::init($request, 'rOfferPlan');
            if ($validations['status'] == true) {
                $data = $request->all();
                $data['operator'] = self::getCircleAndOperatorId('mst_operators', $request->operatorId);

                $operator = ucwords(CommonHelper::case($data['operator'], 'l'));
                $data['operator'] = preg_replace("/\s+/", "", $operator);

                if ($data['operator'] == 'AirtelDigital') {
                    $data['operator'] = "Airteldth";
                }

                $body = [
                    "phno" => @$data['number'],
                    "operator" => @$data['operator']
                ];

                $response = $rechageService->init($body, self::DOCUMENT_URI . '/dthheavyrefresh', 'dthHeavyRefresh', $request['auth_data']['user_id'], 'yes');

                if (isset($response['response']['response']->statuscode) && $response['response']['response']->statuscode == '000') {
                    if (@$response['response']['response']->data->status == 0) {
                        return Response::failed(@$response['response']['response']->data->desc);
                    }

                    $resp = [
                        'description' => @$response['response']['response']->data->desc,
                        'customerName' => @$response['response']['response']->data->customerName,
                    ];
                    return Response::success('Heavy refresh successfully.', $resp);
                } else {
                    return Response::failed('Record not fetched.', $response['response']['response']);
                }
            } else {
                return Response::failed($validations['message']);
            }
        } catch (Exception $e) {
            if (str_contains($e->getMessage(), CONNECTION_TIMEOUT_MSG_RESPONSE)) {
                return Response::timeout(CONNECTION_TIMEOUT_MSG);
            }
            return Response::swwrong(SOMETHING_WENT_WRONG);
        }
    }

    /**
     * getOperator function
     *
     * @param Request $request
     * @return void
     */
    public function getOperator(Request $request)
    {
        try {
            $op = DB::table('mst_operators')->select('id as operatorId',
            DB::raw('IF(logo IS NULL OR logo = "", "'.asset(DEFAULT_BANK_IMAGE).'" , CONCAT("'.asset('images/mobile_recharge_logo/').'", "/", logo)) AS logo'),  'name as operatorName');
            if (!empty($request->type)) {
                $op = $op->where('type', $request->type);
            }

            $op = $op->get();
            return Response::success('Operator fetched successfully.', @$op);
        } catch (Exception $e) {
            if (str_contains($e->getMessage(), CONNECTION_TIMEOUT_MSG_RESPONSE)) {
                return Response::timeout(CONNECTION_TIMEOUT_MSG);
            }
            return Response::swwrong(SOMETHING_WENT_WRONG);
        }
    }

    /**
     * Recharge function
     *
     * @param Request $request
     * @return void
     */
    public function recharge(Request $request, RechargeService $rechageService)
    {
        try {
            $response = [];
            $validations = Validations::init($request, 'recharge');
            if ($validations['status'] == true) {

                if ($request->amount < 0 || $request->amount == "0") {
                    return Response::failed('The amount should be grater then 0.');
                }

                $orderRefId =  $request->clientRefId;
                if (DB::table('recharges')->where('order_ref_id', $orderRefId)->count()) {
                    return Response::failed('The client ref id already exists.');
                }


               /* if ($request->merchantCode != 'null') {
                    $request->merchantCode =  isset($request->merchantCode) ? $request->merchantCode : "";
                } else {
                    $request->merchantCode = "";
                }*/


                 $data = $request->all();
                 $RequestData = [
                    "userid"   => $this->user,
                    "password" => $this->pass,
                    "mobile"   => @$request->phone,
                    "amount"   => @$request->amount,
                    "opt"      => @$request->operatorId,
                    "agentid"  => @$request->clientRefId,
                    "fmt"      => 'json'
                ];

                $parameters= [];
                $url = $this->baseUrl. 'apitransaction?userid='.$this->user.'&password='.$this->pass.'&mobile='.$request->phone.'&amount='.$request->amount.'&opt='.$request->operatorId.'&agentid='.$request->clientRefId.'&fmt=only1';

                $taxData = self::getFeeAndTaxs($request['auth_data']['user_id'], 'recharge');

                $orderInserted = Recharge::create($request['auth_data']['user_id'], $RequestData,  $taxData);
                if ($orderInserted['status']) {
         
                    $ocr = Recharge::moveOrderToProcessingByOrderId($request['auth_data']['user_id'], $orderRefId, $taxData['fee'], $taxData['tax'], 'recharge_debited_fund');
                    
                    if ($ocr['status']) {
                        if ($request->phone == "1111111111") {
                            $response['response']['response'] = (object) self::rechargeFormat('failed', $request->amount, '1111111111', $request->clientRefId);
                        } else if ($request->phone == "9999999999") {
                            $response['response']['response'] = (object)self::rechargeFormat('success', $request->amount, '9999999999', $request->clientRefId);
                        } else {
                         
                            $response = $rechageService->init($parameters, $url, 'recharge', @$request['auth_data']['user_id'], 'yes', 'recharge', 'GET');
                        }
                        
                        $decodedResponse = json_decode($response['response']['response']);
                      
                     
                      
                        if (isset($decodedResponse->Status) &&  $decodedResponse->Status=='SUCCESS') {
                            $data = [
                                'stan_no' => @$decodedResponse->AgentID,
                                'status' => 'processed',
                                'bank_reference' =>  @$decodedResponse->RBID,
                            ];

                            Recharge::updateRecord( ['order_ref_id' => $orderRefId], $data);
                            $resp =  self::rechargeResponseFormat($decodedResponse,  $request->merchantCode);
                            dd($resp);
                            return Response::success('Recharge successfully.', @$resp);
                        }
                        elseif(isset($decodedResponse->Status) &&  $decodedResponse->Status=='PENDING') {
                            $resp =  self::rechargeResponseFormat($decodedResponse,  $request->merchantCode);
                            return Response::pending('Your recharge request is currently pending. You will receive a confirmation once the recharge is successful.', @$resp);
                        }
                        else {
                            $data = [
                                'stan_no' => @$decodedResponse->AgentID,
                                'status'  => 'failed',
                                'bank_reference' =>  @$decodedResponse->RBID,
                            ];

                            Recharge::updateRecord( ['order_ref_id' => $request->clientRefId], $data);

                            $failedMessage = isset($decodedResponse->MSG) ? $decodedResponse->MSG : 'Something went wrong, please try after some time.';
                            
                            if ('Insufficient Wallet Balance' == $failedMessage) {
                                $failedMessage = "E40321:Something went wrong, please try after some time.";
                            } 

                            Recharge::fundRefunded($request['auth_data']['user_id'], $request->clientRefId, @$failedMessage, 'recharge_amount_refunded', @$decodedResponse->statuscode);
                            $resp =  self::rechargeResponseFormat($decodedResponse,  $request->merchantCode);

                        
                            return Response::failed(@$failedMessage, $resp);
                        }

                    } else {
                        Recharge::fundRefunded($request['auth_data']['user_id'], $request->clientRefId, @$ocr['message'], 'recharge_amount_refunded', '');
                        return Response::failed($ocr['message'], []);
                    }
                } else {
                    return Response::failed($orderInserted['message'], []);
                }
            } else {
                return Response::failed($validations['message']);
            }
        } catch (Exception $e) {
            //echo 'tttt'.$e->getMessage();exit;
            if (str_contains($e->getMessage(), CONNECTION_TIMEOUT_MSG_RESPONSE)) {
                return Response::timeout(CONNECTION_TIMEOUT_MSG);
            }
            return Response::swwrong(SOMETHING_WENT_WRONG,$e);
        }
    }

    /**
     * Recharge Status function
     *
     * @param Request $request
     * @return void
     */
    public function rechargeStatus(Request $request, $refId = '', RechargeService $rechageService)
    {
     
        try {

            if (!empty($refId)) {
                $parameters = [];
             
                
                $url = $this->baseUrl. 'status_check?userid='.$this->user.'&password='.$this->pass.'&transid='.$refId.'&fmt=only1';

                $response = $rechageService->init($parameters, $url, 'recharge', @$request['auth_data']['user_id'], 'yes', 'recharge', 'GET');
                dd($response); exit;
                $recharge = Recharge::select('merchant_code')->where('order_ref_id', $refId)->first();
                
                if (isset($response['response']['response']->statuscode) && $response['response']['response']->statuscode == '000') {
                    $data = [
                        'stan_no' => @$response['response']['response']->txnid,
                        'status' => 'processed',
                        'bank_reference' =>  @$response['response']['response']->venderid,
                    ];


                    Recharge::updateRecord( ['order_ref_id' => $refId], $data);
                    $resp =  self::rechargeResponseFormat($response['response']['response'], @$recharge->merchant_code);
                    return Response::success('Record fetched successfully.', @$resp);
                }

                else if (isset($response['response']['response']->statuscode) && in_array($response['response']['response']->statuscode, ['002', '999'])) {
                    $resp =  self::rechargeResponseFormat($response['response']['response'], @$recharge->merchant_code);
                    return Response::pending($response['response']['response']->message, @$resp);
                }

                else {

                    $data = [
                        'stan_no' => @$response['response']['response']->txnid,
                        'status_code' => @$response['response']['response']->statuscode,
                        'bank_reference' =>  @$response['response']['response']->venderid,
                    ];

                    Recharge::updateRecord( ['order_ref_id' => $refId], $data);
                    $failedMessage = "No record found";
                    if (is_string(@$response['response']['response']->message)) {
                        $failedMessage = $response['response']['response']->message;
                    }
                    if (isset($response['response']['response']->remarks)) {
                        $failedMessage = $response['response']['response']->remarks;
                    }

                    if ('Insufficient Wallet Balance' == $failedMessage) {
                        $failedMessage = "E40321:Something went wrong, please try after some time.";
                    }
                    Recharge::fundRefunded($request['auth_data']['user_id'], $refId, $failedMessage, 'recharge_amount_refunded', @$response['response']['response']->statuscode);
                    $resp =  self::rechargeResponseFormat($response['response']['response'], @$recharge->merchant_code);
                    return Response::failed($failedMessage, $resp);
                }

            } else {
                return Response::failed('Client reference id is required.');
            }
        } catch (Exception $e) {
            if (str_contains($e->getMessage(), CONNECTION_TIMEOUT_MSG_RESPONSE)) {
                return Response::timeout(CONNECTION_TIMEOUT_MSG);
            }
            return Response::swwrong(SOMETHING_WENT_WRONG);
        }
    }

    function respFormat($response, $method, $provider)
    {
        $respArray = [];

        if ($provider == 1 && !empty($response->data)) {
            if (str_contains(json_encode($response->data), 'Plan Not Available')) {
                $respArray = [
                    "desc" => "Plan Not Available",
                    "message" => "Plan Not Available",
                    "status" => 0
                ];
                return $respArray;
            }
            if (str_contains(json_encode($response->data), 'Customer Not Found')) {
                $respArray = [
                    "desc" => "Customer Not Found",
                    "message" => "Customer Not Found",
                    "status" => 0
                ];
                return $respArray;
            }
            $array = json_decode(json_encode($response->data), true);
                if (count($array)) {
                    switch($method) {
                        case  'plan' :
                            $i = 0;
                            foreach ($array as $key => &$val) {
                                switch($key) {
                                    case  'FULLTT' :
                                        $respArray[$i]['category'] = 'fullTalkTime';
                                        $respArray[$i]['title'] = 'Full Talk Time';
                                        $j = 0;
                                        $content = [];
                                        foreach ($val as $k => &$v) {
                                            $content[$j] = [
                                                'planName' => !empty($v['plan_name']) ? $v['plan_name'] : "",
                                                'rupee' => @$v['rs'],
                                                'description' => @$v['desc'],
                                                'validity' => @$v['validity'],
                                                'lastUpdate' => !empty($v['last_update']) ? $v['last_update'] : "",
                                            ];
                                            $j ++;
                                        }
                                        $respArray[$i]['content'] = $content;
                                    break;
        
                                    case  'TOPUP' :
        
                                        $respArray[$i]['category'] = 'topup';
                                        $respArray[$i]['title'] = 'Topup';
        
                                        $j = 0;
                                        $content = [];
                                        foreach ($val as $k => &$v) {
                                            $content[$j] = [
                                                'planName' => !empty($v['plan_name']) ? $v['plan_name'] : "",
                                                'rupee' => @$v['rs'],
                                                'description' => @$v['desc'],
                                                'validity' => @$v['validity'],
                                                'lastUpdate' => !empty($v['last_update']) ? $v['last_update'] : "",
                                            ];
                                            $j ++;
                                        }
                                        $respArray[$i]['content'] = $content;
                                    break;
        
                                    case  '3G/4G' :
        
                                    $respArray[$i]['category'] = '3G/4G';
                                    $respArray[$i]['title'] = '3G/4G';
        
                                    $j = 0;
                                    $content = [];
                                    foreach ($val as $k => &$v) {
                                        $content[$j] = [
                                            'planName' => !empty($v['plan_name']) ? $v['plan_name'] : "",
                                            'rupee' => @$v['rs'],
                                            'description' => @$v['desc'],
                                            'validity' => @$v['validity'],
                                            'lastUpdate' => !empty($v['last_update']) ? $v['last_update'] : "",
                                        ];
                                        $j ++;
                                    }
                                    $respArray[$i]['content'] = $content;
                                    break;
        
                                    case  '2G' :
        
                                    $respArray[$i]['category'] = '2G';
                                    $respArray[$i]['title'] = '2G';
        
                                    $j = 0;
                                    $content = [];
                                    foreach ($val as $k => &$v) {
                                        $content[$j] = [
                                            'planName' => !empty($v['plan_name']) ? $v['plan_name'] : "",
                                            'rupee' => @$v['rs'],
                                            'description' => @$v['desc'],
                                            'validity' => @$v['validity'],
                                            'lastUpdate' => !empty($v['last_update']) ? $v['last_update'] : "",
                                        ];
                                        $j ++;
                                    }
                                    $respArray[$i]['content'] = $content;
                                    break;
        
                                    case  'RATE CUTTER' :
                                    case  'RATECUTTER' :
                                    $respArray[$i]['category'] = 'rateCutter';
                                    $respArray[$i]['title'] = 'Rate Cutter';
        
                                    $j = 0;
                                    $content = [];
                                    foreach ($val as $k => &$v) {
                                        $content[$j] = [
                                            'planName' => !empty($v['plan_name']) ? $v['plan_name'] : "",
                                            'rupee' => @$v['rs'],
                                            'description' => @$v['desc'],
                                            'validity' => @$v['validity'],
                                            'lastUpdate' => !empty($v['last_update']) ? $v['last_update'] : "",
                                        ];
                                        $j ++;
                                    }
                                    $respArray[$i]['content'] = $content;
                                    break;

                                    
                                    case  'Romaing' :
                                    $respArray[$i]['category'] = 'romaing';
                                    $respArray[$i]['title'] = 'Romaing';
         
                                    $j = 0;
                                    $content = [];
                                    foreach ($val as $k => &$v) {
                                        $content[$j] = [
                                            'planName' => !empty($v['plan_name']) ? $v['plan_name'] : "",
                                            'rupee' => @$v['rs'],
                                            'description' => @$v['desc'],
                                            'validity' => @$v['validity'],
                                            'lastUpdate' => !empty($v['last_update']) ? $v['last_update'] : "",
                                        ];
                                        $j ++;
                                    }
                                    $respArray[$i]['content'] = $content;
                                    break;
        
                                    default;
                                }
                                $i ++;
                            }
        
                        break;
        
                        case  'offer' :
                            $i = 0;
                            $respArray['category'] = 'offer';
                            $respArray['title'] = 'Offer';
                            foreach ($array as $key => &$val) {
                                $content[$i] = [
                                    'planName' => !empty($v['plan_name']) ? $v['plan_name'] : "",
                                    'rupee' => @$val['rs'],
                                    'description' => @$val['desc'],
                                    'validity' => !empty($v['validity']) ? $v['validity'] : "",
                                    'lastUpdate' => !empty($v['last_update']) ? $v['last_update'] : "",
                                ];
                            $i++;
        
                            }
                            $respArray['content'] = $content;
                        break;

                        case  'roffer' :
                        $i = 0;
                        $respArray[0]['category'] = 'offer';
                        $respArray[0]['title'] = 'Offer';
                        foreach ($array as $key => &$val) {
                            $content[$i] = [
                                'planName' => !empty($v['plan_name']) ? $v['plan_name'] : "",
                                'rupee' => @$val['rs'],
                                'description' => @$val['desc'],
                                'validity' => !empty($v['validity']) ? $v['validity'] : "",
                                'lastUpdate' => !empty($v['last_update']) ? $v['last_update'] : "",
                            ];
                        $i++;
    
                        }
                        $respArray[0]['content'] = $content;
                    break;
    
                        case  'dthPlan' :
        
                        $i = 0;
                        foreach ($array as $key => &$val) {
     
                            switch($key) {
    
                                case  'Plan' :
    
                                    $respArray[$i]['category'] = 'plan';
                                    $respArray[$i]['title'] = 'Plan';
    
                                    $j = 0;
                                    $content = [];
                                    foreach ($val as $k => &$v) {
    
                                        if (is_array($v['rs'])) {
                                            foreach ($v['rs'] as $x => &$y) {
                                                if ($y > 0 && ($y != '0' || $y != '0.00')) {
                                                    $content[] = [
                                                        'planName' => !empty($v['plan_name']) ? $v['plan_name'] : "",
                                                        'rupee' => @$y,
                                                        'description' => @$v['desc'],
                                                        'validity' => $x,
                                                        'lastUpdate' => !empty($v['last_update']) ? $v['last_update'] : "",
                                                    ];
                                                }
                                            }
                        
                                        } else {
                                            $content[] = [
                                                'planName' => !empty($v['plan_name']) ? $v['plan_name'] : "",
                                                'rupee' => @$v['rs'],
                                                'description' => @$v['desc'],
                                                'validity' => '',
                                                'lastUpdate' => !empty($v['last_update']) ? $v['last_update'] : "",
                                            ];
                                        }
                                    }
                                    $respArray[$i]['content'] = $content;
                                break;
        
                                case  'Add-On Pack' :
        
                                    $respArray[$i]['category'] = 'addOnPack';
                                    $respArray[$i]['title'] = 'Add-On Pack';
        
                                    $j = 0;
                                    $content = [];
                                       foreach ($val as $k => &$v) {
    
                                        if (is_array($v['rs'])) {
                                            foreach ($v['rs'] as $x => &$y) {
                                                if ($y > 0 && ($y != '0' || $y != '0.00')) {
                                                    $content[] = [
                                                        'planName' => !empty($v['plan_name']) ? $v['plan_name'] : "",
                                                        'rupee' => @$y,
                                                        'description' => @$v['desc'],
                                                        'validity' => $x,
                                                        'lastUpdate' => !empty($v['last_update']) ? $v['last_update'] : "",
                                                    ];
                                                }
                                            }
                                        } else {
                                            $content[] = [
                                                'planName' => !empty($v['plan_name']) ? $v['plan_name'] : "",
                                                'rupee' => @$v['rs'],
                                                'description' => @$v['desc'],
                                                'validity' => '',
                                                'lastUpdate' => !empty($v['last_update']) ? $v['last_update'] : "",
                                            ];
                                        }

                                    }
                                    $respArray[$i]['content'] = $content;
                                break;
        
                                default;
                            }
                            $i ++;
                        }
        
                        break;
        
                        case  'dthPlanWithChannel' :
        
                        $i = 0;
                        foreach ($array as $key => &$val) {
        
                            switch($key) {
        
                                case  'Plan' :
        
                                    $respArray[$i]['category'] = 'plan';
                                    $respArray[$i]['title'] = 'Plan';
        
                                    $j = 0;
                                    $content = [];
                                    foreach ($val as $k => &$v) {
                                        if (@$v['rs']['1 MONTHS']){
                                            $content[$j] = [
                                                'planName' => !empty($v['plan_name']) ? $v['plan_name'] : "",
                                                'rupee' => @$v['rs']['1 MONTHS'],
                                                'description' => @$v['desc'],
                                                'validity' =>  '1 Months',
                                                'lastUpdate' => !empty($v['last_update']) ? $v['last_update'] : "",
                                            ];
                                        }
                                        if (@$v['rs']['2 MONTHS']){
                                            $content[$j] = [
                                                'planName' => !empty($v['plan_name']) ? $v['plan_name'] : "",
                                                'rupee' => @$v['rs']['2 MONTHS'],
                                                'description' => @$v['desc'],
                                                'validity' =>  '2 Months',
                                                'lastUpdate' => !empty($v['last_update']) ? $v['last_update'] : "",
                                            ];
                                        }
                                        if (@$v['rs']['3 MONTHS']){
                                            $content[$j] = [
                                                'planName' => !empty($v['plan_name']) ? $v['plan_name'] : "",
                                                'rupee' => @$v['rs']['3 MONTHS'],
                                                'description' => @$v['desc'],
                                                'validity' => '3 Months',
                                                'lastUpdate' => !empty($v['last_update']) ? $v['last_update'] : "",
                                            ];
                                        }
                                        $j ++;
                                    }
                                    $respArray[$i]['content'] = $content;
                                break;
        
                                case  'Add-On Pack' :
        
                                    $respArray[$i]['category'] = 'addOnPack';
                                    $respArray[$i]['title'] = 'Add-On Pack';
        
                                    $j = 0;
                                    $content = [];
                                    foreach ($val as $k => &$v) {
                                        if (@$v['rs']['1 MONTHS']){
                                            $content[$j] = [
                                                'planName' => !empty($v['plan_name']) ? $v['plan_name'] : "",
                                                'rupee' => @$v['rs']['1 MONTHS'],
                                                'description' => @$v['desc'],
                                                'validity' =>  '1 Months',
                                                'lastUpdate' => !empty($v['last_update']) ? $v['last_update'] : "",
                                            ];
                                        }
                                        if (@$v['rs']['2 MONTHS']){
                                            $content[$j] = [
                                                'planName' => !empty($v['plan_name']) ? $v['plan_name'] : "",
                                                'rupee' => @$v['rs']['2 MONTHS'],
                                                'description' => @$v['desc'],
                                                'validity' =>  '2 Months',
                                                'lastUpdate' => !empty($v['last_update']) ? $v['last_update'] : "",
                                            ];
                                        }
                                        if (@$v['rs']['3 MONTHS']){
                                            $content[$j] = [
                                                'planName' => !empty($v['plan_name']) ? $v['plan_name'] : "",
                                                'rupee' => @$v['rs']['3 MONTHS'],
                                                'description' => @$v['desc'],
                                                'validity' =>  '3 Months',
                                                'lastUpdate' => !empty($v['last_update']) ? $v['last_update'] : "",
                                            ];
                                        }
                                        $j ++;
                                    }
                                    $respArray[$i]['content'] = $content;
                                break;
        
                                default;
                            }
                            $i ++;
                        }
        
                        break;
        
        
                        default;
        
                    }
                }

        } else {
            $respArray = [
                "desc" => "Plan Not Available",
                "message" => "Plan Not Available",
                "status" => 0
            ];
        }
        return $respArray;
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

    public static function sendCallabck($data, $userId)
    {
       //send callback
       $getWebhooks = Webhook::where('user_id', $userId)->first();
       if ($getWebhooks) {
           $url = $getWebhooks['webhook_url'];
           $secret = $getWebhooks['secret'];
           if (isset($getWebhooks['header_key']) && isset($getWebhooks['header_value'])) {
               $headers = [$getWebhooks['header_key'] => $getWebhooks['header_value']];
                WebhookHelper::RechargeTransaction($data, $url, $secret, $headers);
           } else {

                WebhookHelper::RechargeTransaction($data, $url, $secret);
           }
       }

    }

    public static function getROfferPlanFormat($operatorName)
    {

        $operatorName = CommonHelper::case($operatorName, 'l');
        if ($operatorName == 'airtel') {
            return "Airtel";
        } else if($operatorName == 'tata docomo') {
            return "Tata Docomo";
        }  else if($operatorName == 'tata cdma') {
            return "Tata CDMA";
        } else if($operatorName == 'bsnl topup' || $operatorName == 'bsnl validity') {
            return "BSNL";
        }else if($operatorName == 'idea') {
            return "Idea";
        } else if($operatorName == 'jio') {
            return "Jio";
        }else if($operatorName == 'vodafone') {
            return "Vodafone";
        }

        return  ucwords($operatorName);
    }

    public function getMobilePlanFormat($operatorName)
    {

        $operatorName = CommonHelper::case($operatorName, 'l');
        if ($operatorName == 'airtel') {
            return "Airtel";
        }  else if($operatorName == 'tata docomo') {
            return "Tata Docomo";
        }  else if($operatorName == 'tata cdma') {
            return "Tata Indicom";
        }  else if($operatorName == 'bsnl topup') {
            return "MTS";
        } else if($operatorName == 'bsnl topup' || $operatorName == 'bsnl validity') {
            return "BSNL";
        }else if($operatorName == 'idea') {
            return "Idea";
        } else if($operatorName == 'jio') {
            return "Jio";
        }else if($operatorName == 'vodafone') {
            return "Vodafone";
        }

        return  ucwords($operatorName);
    }

    public static function rechargeFormat($type, $amount, $mobile, $clinetRefId)
    {
        if ($type == 'success') {
          return  [
                "clientRefId"=>"$clinetRefId",
                "amount"=>"$amount",
                "txnId"=>"XTRECF".CommonHelper::getRandomString('', false, 10),
                "venderId"=>"3946125",
                "remarks"=>"Success",
                "customerNumber"=> $mobile,
            ];
        } else {
            return  [
                "clientRefId"=>"$clinetRefId",
                "amount"=>"$amount",
                "txnId"=>"XTRECF".CommonHelper::getRandomString('', false, 10),
                "venderId"=>"",
                "remarks"=>"Time based authentication failed.",
                "customerNumber"=> $mobile,
            ];
        }
    }

    public static function rechargeResponseFormat($response, $merchantCode='')
    {
        
        if (!empty(@$response->Status)) {
           
            return  [
                "clientRefId"=> @$response->AgentID,
                "status"=> @$response->Status,
                "amount"=> @$response->Amount,
                "txnId"=> @$response->RBID,
                "customerNumber"=> @$response->Mobile,
                "remarks"=> @$response->MSG,
                "merchantCode"=> $merchantCode,
            ];
        } else {
            return  [];
        }
    }


    public static function getCircle()
    {

          return  [
                [
                    "circleId" => "1",
                    "circleName"=> "Andhra Pradesh Telangana"
                ],[
                    "circleId" => "2",
                    "circleName"=> "Assam"
                ],[
                    "circleId" => "3",
                    "circleName"=> "Bihar Jharkhand"
                ],[
                    "circleId" => "4",
                    "circleName"=> "Chennai"
                ],[
                    "circleId" => "5",
                    "circleName"=> "Delhi NCR"
                ],[
                    "circleId" => "6",
                    "circleName"=> "Gujarat"
                ],[
                    "circleId" => "7",
                    "circleName"=> "Haryana"
                ],[
                    "circleId" => "8",
                    "circleName"=> "Himachal Pradesh"
                ],[
                    "circleId" => "9",
                    "circleName"=> "Jammu Kashmir"
                ],[
                    "circleId" => "10",
                    "circleName"=> "Karnataka"
                ],[
                    "circleId" => "11",
                    "circleName"=> "Kerala"
                ],[
                    "circleId" => "12",
                    "circleName"=> "Kolkata"
                ],[
                    "circleId" => "13",
                    "circleName"=> "Madhya Pradesh Chhattisgarh"
                ],[
                    "circleId" => "14",
                    "circleName"=> "Maharashtra Goa"
                ],[
                    "circleId" => "15",
                    "circleName"=> "Mumbai"
                ],[
                    "circleId" => "16",
                    "circleName"=> "North East"
                ],[
                    "circleId" => "17",
                    "circleName"=> "Orissa"
                ],[
                    "circleId" => "18",
                    "circleName"=> "Punjab"
                ],[
                    "circleId" => "19",
                    "circleName"=> "Rajasthan"
                ],[
                    "circleId" => "20",
                    "circleName"=> "Tamil Nadu"
                ],[
                    "circleId" => "21",
                    "circleName"=> "UP East"
                ],[
                    "circleId" => "22",
                    "circleName"=> "UP West"
                ],[
                    "circleId" => "23",
                    "circleName"=> "West Bengal"
                ]
            ];
    }

    public static function validateRequest($req)
    {

        $resp['status'] = false;
        $resp['message'] = "Invalid type.";
        $resp['data'] = [];
        $circle = "";
        $operator = "";

        if (!empty($req->circleId)) {
            $circle = self::getCircleAndOperatorId('mst_circles', $req->circleId);
        }

        if (!empty($req->operatorId)) {
            $operator = self::getCircleAndOperatorId('mst_operators', $req->operatorId);
        }


        if ($req->type == 'mobilePlans') {
            if (empty($req->operatorId) || empty($operator)) {
                if (empty($operator)) {
                    $resp['message'] = 'Operator id is invalid.';
                } else {
                    $resp['message'] = 'Operator id is required.';
                }
                return $resp;
            }

            if (empty($req->circleId) || empty($circle)) {
                if (empty($circle)) {
                    $resp['message'] = 'Circle id is invalid.';
                } else {
                    $resp['message'] = 'Circle id is required.';
                }
                return $resp;
            }

            $resp['data'] = [
                "cricle" => $circle,
                "Operator" => $operator
            ];
            $resp['uri'] = 'simpleplan';
            $resp['responseMethod'] = 'plan';
            $resp['status'] = true;

            return $resp;

        } else  if ($req->type == 'mobileOffers') {
            if (empty($req->operatorId) || empty($operator)) {
                if (empty($operator)) {
                    $resp['message'] = 'Operator id is invalid.';
                } else {
                    $resp['message'] = 'Operator id is required.';
                }
                return $resp;
            }

            if (empty($req->number)) {
                $resp['message'] = 'Phone number is required.';
                return $resp;
            }
            $op = self::getROfferPlanFormat($operator);

            $resp['data'] = [
                "phno" => $req->number,
                "Operator" => $op
            ];
            $resp['uri'] = 'rofferplan';

            $resp['responseMethod'] = 'roffer';
            $resp['status'] = true;


            return $resp;
        } else  if ($req->type == 'dthPlans') {
            if (empty($req->operatorId) || empty($operator)) {
                if (empty($operator)) {
                    $resp['message'] = 'Operator id is invalid.';
                } else {
                    $resp['message'] = 'Operator id is required.';
                }
                return $resp;
            }

            $op = str_replace("DIGITAL", "dth", $operator);
            $op = ucwords(CommonHelper::case($operator, 'l'));

            if ( $op == "Sun Direct Tv") {
                $op = "Sun Direct";
            }
            if ( $op == "Videocon D2h") {
                $op = "Videocon";
            }
            if ( $op == "Dish Tv") {
                $op = "Dish TV";
            }

            if ( $op == "Airtel Digital") {
                $op = "Airtel dth";
            }

            $resp['data'] = [
                "Operator" => $op
            ];
            $resp['uri'] = 'dthPlan';

            $resp['responseMethod'] = 'dthPlan';
            $resp['status'] = true;


            return $resp;
        } else  if ($req->type == 'dthOffers') {
            if (empty($req->operatorId) || empty($operator)) {
                if (empty($operator)) {
                    $resp['message'] = 'Operator id is invalid.';
                } else {
                    $resp['message'] = 'Operator id is required.';
                }
                return $resp;
            }


            if (empty($req->number)) {
                    $resp['message'] = 'Operator id is required.';
                return $resp;
            }
            $operator = ucwords(CommonHelper::case($operator, 'l'));
            $op = preg_replace("/\s+/", "", $operator);
            if ($op == 'AirtelDigital') {
                $op = "Airteldth";
            }
            
            $resp['data'] = [
                "custid" => $req->number,
                "operator" => $op
            ];
            $resp['uri'] = 'dthroffer';

            $resp['responseMethod'] = 'roffer';
            $resp['status'] = true;


            return $resp;
        } else  if ($req->type == 'dthPlanWithChannels') {
            if (empty($req->operatorId) || empty($operator)) {
                if (empty($operator)) {
                    $resp['message'] = 'Operator id is invalid.';
                } else {
                    $resp['message'] = 'Operator id is required.';
                }
                return $resp;
            }

            $resp['data'] = [
                "operator" => $operator
            ];
            $resp['uri'] = 'dthplanwithchannel';

            $resp['responseMethod'] = 'dthPlanWithChannel';
            $resp['status'] = true;


            return $resp;
        }

        return $resp;
    }

    public static function getCircleAndOperatorId($table, $id) {
       return @DB::table($table)
                ->select( 'name')
                ->where('id', $id)
                ->first()
                ->name;
    }
}
