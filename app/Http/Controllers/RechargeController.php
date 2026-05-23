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

class RechargeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

        /**
         * Show the application dashboard.
         *
         * @return \Illuminate\Contracts\Support\Renderable
         */
        public function index()
        {
            $data['page_title'] =  "Recharge Dashboard";
            $data['site_title'] =  "Recharge Dashboard";
            $data['view']       = USER.".recharge.dashboard";
            $data['view']       = USER.".recharge.dashboard";
            
            $data['lockedAmount'] = isset(\DB::table('orders')->select(DB::raw("SUM(amount + fee + tax) as paidsum"))->where(['user_id' => Auth::user()->id, 'status' => 'processing'])->first()->paidsum) ? \DB::table('orders')->select(DB::raw("SUM(amount + fee + tax) as paidsum"))->where(['user_id' => Auth::user()->id, 'status' => 'processing'])->first()->paidsum : 0;
            
            $data['commission']  = Recharge::select(DB::raw('sum(commission) as totalAmount,count(id) as totalCount'))
                ->where(['status' =>  'processed'])
                ->whereDate('created_at', date('Y-m-d'))
                ->where('user_id', Auth::user()->id)
                ->first();
                
            $data['txnData']  = Recharge::select(DB::raw('sum(amount) as totalAmount,count(id) as totalCount'))
                ->where(['status' =>  'processed'])
                ->whereDate('created_at', date('Y-m-d'))
                ->where('user_id', Auth::user()->id)
                ->first();     
            
            $data['txnDatas']  =  DB::table('recharges')
                ->where(['user_id' => Auth::user()->id])
                ->orderBy('id', 'desc')
                ->limit(10)
                ->get();
            
            $type = 'dth';    
            return view($data['view'])->with($data);
        }
          /**
     * Display a listing of the resource.
     */
    public function aepsmerchants()
    {
        $data['page_title'] =  "AEPS Merchants Listing";
        $data['site_title'] =  "AEPS Merchants";
        $data['view']       = USER.'/'."aeps.aepsmerchants";
        return view($data['view'])->with($data);
    }
          /**
     * Display a listing of the resource.
     */
    public function transaction()
    {
        $data['page_title'] =  "AEPS Transaction Listing";
        $data['site_title'] =  "AEPS Transaction";
        $data['view']       = USER.'/'."aeps.aepstransactions";
        return view($data['view'])->with($data);
    }

    public function settlement()
    {
        $data['page_title'] =  "Recharge Settlement Listing";
        $data['site_title'] =  "Recharge Settlement";
        $data['view']       = USER.'/'."recharge.rechargesettlement";
        return view($data['view'])->with($data);
    }



    /**
     * dashboard card data
     */
    public function dashboardCardData(Request $request)
    {

        $validator = Validator::make(
            $request->all(),
            [
                'startDate' => 'required|date|before_or_equal:endDate',
                'endDate' => 'required|date'
            ]
        );


        if ($validator->fails()) {
            $message = json_decode(json_encode($validator->errors()), true);
            return ResponseHelper::missing($message);
        }

        $userId = Auth::user()->id;
        $startDate = trim($request->startDate);
        $endDate = trim($request->endDate);


        $amount = DB::connection('slave')
            ->table('aeps_transactions')
            ->select(DB::raw('sum(transaction_amount) as totAmt'), DB::raw('sum(fee+tax) as feeAndTax'))
            ->where('user_id', $userId)
            ->where('status', 'success')
            ->whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate)
            ->whereIn('transaction_type', ['cw', 'ap'])
            ->first();

        $merchant = DB::connection('slave')
            ->table('agents')
            ->leftJoin('aeps_transactions', 'aeps_transactions.merchant_code', 'agents.merchant_code')
            ->where('agents.user_id', $userId)
            ->whereDate('aeps_transactions.created_at', '>=', $startDate)
            ->whereDate('aeps_transactions.created_at', '<=', $endDate)
            ->distinct('agents.merchant_code')
            ->count();

        $commission = DB::connection('slave')
            ->table('aeps_transactions')
            ->select(DB::raw('sum(commission) as totalAmount,count(id) as totalCount'))
            ->where(['status' =>  'success'])
            ->where('user_id',  $userId)
            ->where('commission', '!=', 0)
            ->whereIn('transaction_type', ['cw', 'ms'])
            ->whereDate('aeps_transactions.created_at', '>=', $startDate)
            ->whereDate('aeps_transactions.created_at', '<=', $endDate)
            ->first();


        $returnData['merchant'] = CommonHelper::numberFormat($merchant);
        $returnData['amount'] = CommonHelper::numberFormat(@$amount->totAmt - @$amount->feeAndTax);
        $returnData['commissionAmount'] = CommonHelper::numberFormat(@$commission->totalAmount);
        $returnData['commissionCount'] = CommonHelper::numberFormat(@$commission->totalCount);

        return ResponseHelper::success('success', $returnData);
    }
    
    public function doRecharge()
    {
        $data['page_title'] = "Recharge";
        $data['site_title'] =  "Recharge";
        $data['view']       = USER.".recharge.recharge";
        $data['type'] = 'mobile';
        $data['providers'] = Provider::where('type', 'mobile')->where('status', "1")->orderBy('name')->get();
        $data['states'] = DB::table('mst_circles')->get();
        $data['outlet'] = DB::table('instantpay_merchants')->where('user_id',Auth::user()->id)->first();
        return view($data['view'],$data);
    }
    
    public function getplan(Request $request)
    {
        $url = "https://api.instantpay.in/marketplace/utilityPayments/rechargePlans";  
        $provider = DB::table('providers')->where('id',$request->providername)->first();
        $circle = DB::table('mst_circles')->where('id',$request->circle)->first();
        $parameter = [
                        "subProductCode"=> !empty($provider->recharge1)?$provider->recharge1:'',
                        "telecomCircle" => !empty($circle->state_code)?$circle->state_code:'',
                        "externalRef"=> 'REF'.time(),
                        "latitude"=> "27.897394",
                        "longitude"=> "78.088013"
                    ];

       // $token = $this->getToken($post->user_id."MP".Carbon::now()->timestamp);
        $header = array(
            "Cache-Control: no-cache",
            "Content-Type: application/json",
            "X-Ipay-Auth-Code: 1",
            'X-Ipay-Endpoint-Ip:' . $request->ip(),
            'X-Ipay-Client-Secret: 051093090b6671f1be11b91eed4091a220c37c51d321f064a25260f6a697114f',
            'X-Ipay-Client-Id: YWY3OTAzYzNlM2ExZTJlOUWx2c0hIFCZJmVsLIO8Mxw=',
            "X-Ipay-Outlet-Id: 366354",
        );

        $query = json_encode($parameter);
        $method = "GET"; 
        
        $result = CommonHelper::curl($url, $method, $query, $header, 'yes', Auth::user()->id, 'getPlan', 'getPaln');
        // dd($url, $parameter, $result);
        //  \DB::table('rp_log')->insert([
        //                     'ServiceName' => "Get Plan",
        //                     'header' => json_encode($header),
        //                     'body' => json_encode($query),
        //                     'response' => $result['response'],
        //                     'url' => $url,
        //                     'created_at' => date('Y-m-d H:i:s')
        //                 ]);
        if($result['response'] != ''){
            $response = json_decode($result['response']);
            if(isset($response->statuscode) && $response->statuscode == "TXN"){
                return response()->json(['status' => "success", "data" => $response->data], 200);
            }
            return response()->json(['status' => "failed", "message" => "Something went wrong"]);
        }else{
            return response()->json(['status' => "failed", "message" => "Something went wrongs"]);
        }
    }
    
    public function getBillerList(Request $request)
    {
        $url = 'https://api.instantpay.in/marketplace/utilityPayments/billers';
        $parameters = [
            "pagination" => [
                "pageNumber" => 1,
                "recordsPerPage" => 100
            ],
            "filters"=>[
                "categoryKey" => "C00",
                "updatedAfterDate" => ""
            ]
        ];
        
        $header = array(
            "Cache-Control: no-cache",
            "Content-Type: application/json",
            "X-Ipay-Auth-Code: 1",
            'X-Ipay-Endpoint-Ip:' . $request->ip(),
            'X-Ipay-Client-Secret: 051093090b6671f1be11b91eed4091a220c37c51d321f064a25260f6a697114f',
            'X-Ipay-Client-Id: YWY3OTAzYzNlM2ExZTJlOUWx2c0hIFCZJmVsLIO8Mxw=',
            "X-Ipay-Outlet-Id: 366354",
        );
        
        $query = json_encode($parameters);
        $method = "POST"; 
        
        $result = CommonHelper::curl($url, $method, $query, $header, 'yes', 1, 'getBillerList', 'getBillerList');
        if($result['response'] != ''){
            $response = json_decode($result['response']);
            if(isset($response->statuscode) && $response->statuscode == "TXN"){
                return response()->json(['status' => "success", "data" => $response->data], 200);
            }
            return response()->json(['status' => "failed", "message" => !empty($response->status)?$response->status:"Something went wrong"]);
        }else{
            return response()->json(['status' => "failed", "message" => "Something went wrongs"]);
        }
    }
}
