<?php

namespace App\Http\Controllers;

use App\Helpers\CommonHelper;
use App\Helpers\ResponseHelper;
use App\Models\Recharge;
use Illuminate\Http\Request;
use App\Models\Agent;
use App\Models\Provider;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class InstantpayController extends Controller
{
    public function outletOnBoarding(Request $request)
    {


        $method = "POST";
        $header = array(

            'Accept: application/json',

            'Content-Type: application/json',

            'X-Ipay-Endpoint-Ip:' . $request->ip(),

            'X-Ipay-Client-Secret: 051093090b6671f1be11b91eed4091a220c37c51d321f064a25260f6a697114f',

            'X-Ipay-Client-Id: YWY3OTAzYzNlM2ExZTJlOUWx2c0hIFCZJmVsLIO8Mxw=',

            'X-Ipay-Auth-Code: 1',

        );

        switch ($request->type) {

            case "outletotp":
                $validator = Validator::make($request->all(),[
                    
                    'company'=>'required',
                    'mobile' => 'required',
                    'pan' => 'required',
                    'email' => 'required',
                    'adhar' => 'required',
                    'bankAccountNumber' => 'required',
                    'bankIfsc' => 'required'
                    ]);
                if ($validator->fails()) {
                    $message = json_decode(json_encode($validator->errors()), true);
                    return ResponseHelper::missing('Some params are missing.', $message);
                }
                $url = "https://api.instantpay.in/user/outlet/signup/initiate";

                $parametter['mobile'] = $request->mobile;

                $parametter['pan'] = $request->pan;

                $parametter['email'] = $request->email;

                $parametter['aadhaar'] = self::encAadhar($request);

                $parametter['latitude'] = "25.1559936";

                $parametter['longitude'] = "82.5720832";

                $parametter['bankAccountNo'] = $request->bankAccountNumber;

                $parametter['bankIfsc']   = $request->bankIfsc;

                $parametter['consent'] = "Y";

                $datas = json_encode($parametter);

                break;
            case "outletregister":
                
                $validator = Validator::make($request->all(),[
                    'otpReferenceID' => 'required',
                    'otp' => 'required',
                    'mobile' => 'required',
                    'pan' => 'required',
                    'email' => 'required',
                    'adhar' => 'required',
                    'bankAccountNumber' => 'required',
                    'bankIfsc' => 'required'
                    ]);
                if ($validator->fails()) {
                    $message = json_decode(json_encode($validator->errors()), true);
                    return ResponseHelper::missing('Some params are missing.', $message);
                }
                //$geodata = geoip($request->ip());

                $url = "https://api.instantpay.in/user/outlet/signup/validate";

                $parametter['otpReferenceID'] = $request->otpReferenceID;

                $parametter['otp'] = $request->otp;

                $parametter['hash'] = $request->hash;



                $datas = json_encode($parametter);



                break;
        }

        $result = CommonHelper::curl($url, $method, $datas, $header, 'yes', Auth::user()->id, 'outletotp', 'outletotp');
        return $this->output(json_encode($result), $request);
    }

    public function output($response, $post)
    {

        //   dd($post->myprovider);

        $user = DB::table('users')->where('id', $post->user_id)->first();
        $dj = json_decode($response);
        $data = json_decode($dj->response);

        //dd([$data->statuscode]);

        if (isset($data->statuscode)) {

            switch ($data->statuscode) {

                case 'OTP':
                    switch ($post->type) {
                        case 'addbeneficiary':
                            if (isset($data->statuscode) && $data->statuscode == 'OTP') {
                                $ref = isset($data->data->otpReference) ? $data->data->otpReference : "";
                                $message = $data->status;
                            } else {
                                $message = $data->status;
                            }

                            return response()->json(['status' => 'TXN', 'message' => $message, "benename" => $ref]);

                            break;

                        case 'benedelete':

                        case 'registration':

                            if (isset($data->data->otpReference)) {

                                return response()->json([

                                    'status' => 'TXNOTP',

                                    'message' => 'Transaction Successfull4',

                                    'rid' => $data->data->otpReference,

                                    'otpRef' => $data->data->otpReference,



                                ]);
                            } else {

                                return response()->json([

                                    'status' => 'TXN',

                                    'message' => 'Transaction Successfull5',

                                ]);
                            }

                            break;
                    }

                case 'TXN':
                    switch ($post->type) {
                        case "beneAddValidate":
                            if (isset($data->statuscode) && $data->statuscode == 'TXN') {
                                $message = $data->status;
                                return response()->json(['status' => 'TXN', 'message' => 'Beneficiary Add' . $message]);
                            } else {
                                $message = $data->status;
                                return response()->json(['status' => 'TXF', 'message' => 'Beneficiary Add' . $message]);
                            }
                            break;

                        case 'addbeneficiary':
                            if (isset($data->statuscode) && $data->statuscode == 'TXN') {
                                $ref = $data->data;
                                $message = $data->status;
                            } else {
                                $ref = $data->data;
                                $message = $data->status;
                            }

                            return response()->json(['status' => 'TXN', 'message' => $message, "benename" => $ref]);

                            break;
                        case 'outletotp':

                            return response()->json([

                                'status' => 'TXN',

                                'message' => 'Transaction Successfull',

                                'otpReferenceID' => $data->data->otpReferenceID,

                                'hash' => $data->data->hash

                            ]);

                            break;
                    }

                case 'TUP':

                    switch ($post->type) {

                        case 'verification':

                        case 'registrationValidate':

                            if (isset($data->data->firstName)) {

                                $benedatas = [];

                                if (isset($data->data->beneficiaries) && sizeof($data->data->beneficiaries) && $data->data->beneficiaries) {

                                    foreach ($data->data->beneficiaries as $beneficiary) {

                                        $benedata['beneid'] = $beneficiary->id;

                                        $benedata['benename'] = $beneficiary->name;

                                        $benedata['benebank'] = $beneficiary->bank;

                                        $benedata['beneaccount'] = $beneficiary->account;

                                        $benedata['benemobile'] = $beneficiary->mobile ?? '';

                                        $benedata['beneifsc'] = $beneficiary->ifsc;

                                        $benedata['beneverify'] = $beneficiary->status ?? '';

                                        $benedatas[] = $benedata;
                                    }
                                }



                                return response()->json([

                                    'status' => 'TXN',

                                    'message' => $data->status,

                                    "rid" => $data->data->mobile ?? '',

                                    "name" => $data->data->firstName . ' ' . $data->data->lastName,

                                    "mobile" => $data->data->mobile,

                                    "kyc" => $data->data->kycstatus ?? '',

                                    'totallimit' => $data->data->limitAvailable,

                                    'availlimit' => $data->data->limitAvailable - $data->data->limitConsumed,

                                    'benelist' => $benedatas,

                                ]);
                            } else {



                                return response()->json([

                                    'status' => 'TXNOTP',

                                    'message' => 'Transaction Successfull1',

                                    'rid' => $data->data->beneficiaries->id,

                                ]);
                            }

                            break;



                        case 'outletotp':

                            return response()->json([

                                'status' => 'TXN',

                                'message' => 'Transaction Successfull',

                                'otpReferenceID' => $data->data->otpReferenceID,

                                'hash' => $data->data->hash

                            ]);



                            break;



                        case 'benevalidate':

                        case 'registration':

                        case 'benedeletevalidate':

                        case 'mobilechange':

                            return response()->json([

                                'status' => 'TXN',

                                'message' => 'Transaction Successfull2',

                            ]);

                            break;



                        case 'mobilechangeverify':

                            $count = Outlet::where('mobile', $post->mobile)->update(['mobile' => $post->newmobile]);

                            return response()->json([

                                'status' => 'TXN',

                                'message' => 'Transaction Successfull3',

                            ]);

                            break;



                        case 'registration':

                            if (isset($data->data->remitter->is_verified) && $data->data->remitter->is_verified == 0) {

                                return response()->json([

                                    'status' => 'TXNOTP',

                                    'message' => 'Transaction Successfull4',

                                    'rid' => $data->data->remitter->id,

                                ]);
                            } else {

                                return response()->json([

                                    'status' => 'TXN',

                                    'message' => 'Transaction Successfull5',

                                ]);
                            }

                            break;



                        case 'outletregister':

                            // dd($data->data->outletId);

                            $post['outlet_id'] = $data->data->outletId;

                            $count = DB::table('instantpay_merchants')->where('outletId', $data->data->outletId)->count();



                            if ($count == 0) {

                                $insert = [
                                    'user_id' => Auth::user()->id,
                                    'mobile' => $post->mobile,
                                    'pan' => $post->pan,
                                    'adhar' => $post->adhar,
                                    'email' => $post->email,
                                    'shopname' => $post->company,
                                    'status' => 'pending',
                                    'outletid' => $data->data->outletId,
                                    'bankAccountNumber' => $post->bankAccountNumber,
                                    'bankIfsc' => $post->bankIfsc,
                                    'name' => $data->data->name,

                                    'gender' => $data->data->gender,

                                    'pincode' => $data->data->pincode,

                                    'state' => $data->data->state,

                                    'districtName' => $data->data->districtName,

                                    'address' => $data->data->address,

                                    'ipay_uuid' => $data->ipay_uuid,

                                ];



                                DB::table('instantpay_merchants')->insert($insert);
                            }

                            // return response()->json([

                            //     'status' => 'TXN',

                            //     'message' => 'Transaction Successfull6',

                            // ]);
                            $this->status = true;
                            $this->modal = true;
                            $this->message = "Transaction Successfull";
                            $this->redirect = true;
                            return $this->populateresponse();

                            break;



                            // case 'benedelete':

                            //     return response()->json(["status" => "TXN", 'transid' => $post->bid, 'rid' => $post->rid], 200);

                            //     break;



                        case 'beneaccvalidate':

                            //dd($data);

                            //$bank = Mahabank::where('bankid', $post->benebank)->first();

                            $bank = \DB::table('instbanks')->where('bankid', $post->benebank)->first();

                            //dd($bank);

                            $balance = User::where('id', $user->id)->first();

                            $insert = [

                                'api_id' => $this->api->id,

                                'provider_id' => '56',

                                'option1' => $post->name,

                                'mobile' => $post->mobile,

                                'number' => $post->beneaccount,

                                'option2' => isset($data->data->payee->name) ? $data->data->payee->name : $post->benename,

                                'option3' => $bank->name ?? '',

                                'option4' => $post->beneifsc,

                                'txnid' => $post->txnid,

                                'refno' => isset($data->data->txnReferenceId) ? $data->data->txnReferenceId : "none",

                                'payid' => isset($data->data->poolReferenceId) ? $data->data->poolReferenceId : "none",

                                'amount' => $post->amount,

                                'charge' => $post->charge,

                                'remark' => "Money Transfer",

                                'status' => 'success',

                                'user_id' => $user->id,

                                'credit_by' => $user->id,

                                'product' => 'dmt',

                                'trans_type' => 'debit',

                                'balance' => $balance->instantwallet,

                                'description' => $post->benemobile,

                            ];



                            User::where('id', $post->user_id)->decrement('instantwallet', $post->charge + $post->amount);

                            $report = Instantreport::create($insert);

                            // dd($data);

                            return response()->json([

                                'status' => 'TXN',

                                'message' => 'Transaction Successfull7',

                                "benename" => $data->data->payee->name,

                            ]);

                            break;



                        case 'transfer':

                            //  dd($data);

                            $charge = \Myhelper::getCommission($post->amount, $user->scheme_id, $post->myprovider, $user->role->slug);

                            $post['profit'] = $post->charge - $charge;

                            User::where('id', $post->user_id)->increment('instantwallet', $post->profit);

                            Instantreport::where('id', $post->report)->update([

                                'status' => 'success',

                                'profit' => $post->profit,

                                'payid' => (isset($data->data->poolReferenceId)) ? $data->data->poolReferenceId : 'waiting for confirmation  from bank',

                                'refno' => (isset($data->data->txnReferenceId)) ? $data->data->txnReferenceId : 'waiting for confirmation  from bank',

                            ]);

                            \Myhelper::commission(Instantreport::where('id', $post->report)->first());



                            return $output = [

                                'statuscode' => 'TXN',

                                'status' => 'Success',

                                'message' => 'Transaction Successfull8',

                                'amount' => $post->amount,

                                'id' => $post->txnid,

                                'utr' => (isset($data->data->txnReferenceId)) ? $data->data->txnReferenceId : 'waiting for confirmation  from bank',

                            ];

                            break;
                    }

                    break;

                    // case 'OTP':

                    //     switch ($post->type) {

                    //         case 'benedelete':

                    //         case 'registration':

                    //             if (isset($data->data->otpReference)) {

                    //                 return response()->json([

                    //                     'status' => 'TXNOTP',

                    //                     'message' => 'Transaction Successfull4',

                    //                     'rid' => $data->data->otpReference,

                    //                     'otpRef' => $data->data->otpReference,



                    //                 ]);

                    //             } else {

                    //                 return response()->json([

                    //                     'status' => 'TXN',

                    //                     'message' => 'Transaction Successfull5',

                    //                 ]);

                    //             }



                    //             break;





                    //     }



                    // break;

                case 'RNF':

                    if ($post->type == "verification") {

                        return response()->json([

                            'status' => 'RNF',

                            'message' => 'Remitter Not Found',

                        ]);
                    }

                    break;



                default:

                    switch ($post->type) {

                        case 'transfer':



                            if (in_array($data->statuscode, ["RPI", "UAD", "IAC", "IAT", "AAB", "ISP", "DID", "DTX", "IAN", "IRA", "DTB", "RBT", "SPE", "SPD", "UED", "IEC", "IRT", "ITI", "TSU", "IPE", "ISE", "TRP", "OUI", "ODI", "TDE", "DLS", "RNF", "RAR", "IVC", "IUA", "SNA", "ERR", "FAB", "TRP", "ERR", "UFC", "OLR", "OTP", "EOP", "ONV", "RAB"])) {

                                User::where('id', $post->user_id)->increment('instantwallet', $post->charge + $post->amount);

                                Instantreport::where('id', $post->report)->update([

                                    'status' => 'failed',

                                    'payid' => (isset($data->data->ipay_id)) ? $data->data->ipay_id : 'failed',

                                    'refno' => (isset($data->status)) ? $data->status : 'failed',

                                ]);

                                return $output = [

                                    'statuscode' => 'TXF',

                                    'status' => 'Failed',

                                    'message' => (isset($data->status)) ? $data->status : 'Transaction Failed',

                                    'amount' => $post->amount,

                                    'id' => $post->txn_id,

                                    'utr' => (isset($data->data->opr_id)) ? $data->data->opr_id : 'failed',

                                ];
                            } elseif (isset($data->statuscode) && in_array($data->statuscode, ["IAB"])) {

                                $charge = \Myhelper::getCommission($post->amount, $user->scheme_id, $post->myprovider, $user->role->slug);



                                $post['gst'] = 0;

                                User::where('id', $post->user_id)->increment('instantwallet', $post->charge - $post->gst - $charge);

                                Instantreport::where('id', $post->report)->update([

                                    'status' => "pending",

                                    'payid' => (isset($data->ipay_uuid)) ? $data->ipay_uuid : 'waiting for confirmation  from bank',

                                    'refno' => (isset($data->orderid)) ? $data->orderid : 'waiting for confirmation  from bank',

                                    'remark' => (isset($data->status)) ? $data->status : "waiting for confirmation  from bank",

                                    'gst' => $post->gst,

                                    'profit' => $post->charge - $charge,

                                ]);

                                \Myhelper::commission(Instantreport::where('id', $post->report)->first());

                                return ['statuscode' => 'TUP', 'status' => 'Transaction Under Process', 'message' => "Transaction Under Process", 'rrn' => (isset($data->ipay_uuid)) ? $data->ipay_uuid : $report->txnid, 'payid' => $post->reportid];
                            } else {

                                $charge = \Myhelper::getCommission($post->amount, $user->scheme_id, $post->myprovider, $user->role->slug);

                                $post['profit'] = $post->charge - $charge;



                                User::where('id', $post->user_id)->increment('instantwallet', $post->profit);

                                Instantreport::where('id', $post->report)->update([

                                    'status' => 'pending',

                                    'profit' => $post->profit,

                                    'payid' => (isset($data->data->ipay_id)) ? $data->data->ipay_id : 'waiting for confirmation  from bank',

                                    'refno' => (isset($data->data->opr_id)) ? $data->data->opr_id : 'waiting for confirmation  from bank',

                                ]);

                                \Myhelper::commission(Instantreport::where('id', $post->report)->first());

                                return $output = [

                                    'statuscode' => 'TUP',

                                    'status' => 'Pending',

                                    'message' => (isset($data->status)) ? $data->status : 'Transaction Failed',

                                    'amount' => $post->amount,

                                    'id' => $post->txnid,

                                    'utr' => (isset($data->data->opr_id)) ? $data->data->opr_id : 'waiting for confirmation  from bank',

                                ];
                            }

                            break;



                        default:
                            
                            $this->status = $this::FAILED_STATUS;
                            $this->message = array("message" => $data->status);
                            $this->message_object = true;
                            return $this->populateresponse();
                            // return response()->json([

                            //     'status' => 'ERR',

                            //     'message' => $data->status,

                            // ], 400);

                            break;
                    }
                    $this->status = $this::FAILED_STATUS;
                    $this->message = array("message" => $data->status);
                    $this->message_object = true;
                    return $this->populateresponse();
                    // return response()->json([

                    //     'status' => 'ERR',

                    //     'message' => $data->status,

                    // ], 400);

                    break;
            }
        } else {

            if ($post->type == "transfer") {

                Instantreport::where('id', $post->report)->update([

                    'status' => 'pending',

                    'payid' => (isset($data->data->ipay_id)) ? $data->data->ipay_id : 'waiting for confirmation  from bank',

                    'refno' => (isset($data->data->opr_id)) ? $data->data->opr_id : 'waiting for confirmation  from bank',

                ]);

                \Myhelper::commission(Instantreport::where('id', $post->report)->first());

                return $output = [

                    'statuscode' => 'TUP',

                    'status' => 'Pending',

                    'message' => (isset($data->status)) ? $data->status : 'Transaction Failed',

                    'amount' => $post->amount,

                    'id' => $post->txnid,

                    'utr' => (isset($data->data->opr_id)) ? $data->data->opr_id : 'waiting for confirmation  from bank',

                ];
            } else {

                return response()->json([

                    'status' => 'ERR',

                    'message' => "Something went wrong",

                ], 400);
            }
        }
    }

    public static function encAadhar($post)
    {
        $aadhaarNumber = $post->adhar;
        $encryptionKey = "77723914a980660277723914a9806602";
        $ivlen = openssl_cipher_iv_length('aes-256-cbc');
        $iv = openssl_random_pseudo_bytes($ivlen);
        $ciphertext = openssl_encrypt($aadhaarNumber, 'aes-256-cbc', $encryptionKey, OPENSSL_RAW_DATA, $iv);
        $encryptedData = base64_encode($iv . $ciphertext);

        return $encryptedData;
    }
}
