<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Helpers\MApiLogHelper;
use App\Helpers\CommonHelper;
use App\Helpers\MmoneyHelper;
use App\Helpers\TransactionHelper;
use App\Helpers\BranchXHelper;
use App\Jobs\PrimaryFundCredit;
use App\Models\GlobalConfig;
use App\Models\LoadMoneyRequest;
use App\Models\Order;
use App\Helpers\ResponseHelper;
use App\Models\BulkPayoutDetail;
use App\Models\BulkPayout;
use Validations\OrderValidation as Validations;
class EmployeeController extends Controller
{
    public function employeeDashboard()
    {
        // Example: fetch summary data for employee dashboard (customize as needed)
        $data['page_title'] = 'Employee Dashboard';
        $data['primaryBalance'] = 0; // Replace with actual logic
        $data['payoutBalance'] = 0; // Replace with actual logic
        return view('employee.home')->with($data);
    }

    public function allTransaction(Request $request)
    {
        if (Auth::user()->is_admin == '2') {
            $data['page_title'] = "All Transactions";
            $data['site_title'] = "All Transactions";
            $data['view'] = "employee.transaction";
            $data['user'] = DB::table('users')->select('name', 'email', 'id', 'mobile')->where('is_admin', '0')->get();
            $data['transactions'] = DB::table('transactions')
                ->select('tr_identifiers')
                ->groupBy('tr_identifiers')->get();

            $data['serviceListObject'] = DB::table('global_services')
                ->select('service_name AS title', 'service_id')
                ->get();
            $id = 0;
            return view($data['view'], compact('id'))->with($data);
        } else {
            $data['url'] = url('login');
            return view('errors.401')->with($data);
        }
    }

    public function ordersList(Request $request)
    {
        // dd(Auth::user());
        if (Auth::user()->is_admin == '2'||Auth::user()->hasRole('super-admin') || Auth::user()->hasRole('support') || Auth::user()->hasRole('accountant')) {
            $data['page_title'] = "All Orders";
            $data['site_title'] = "All Orders";
            $data['view'] =  "employee.order_admin";
            $data['user'] = DB::table('users')->select('name', 'email', 'id', 'mobile')->where('is_admin', '0')->get();
            $data['roots'] = DB::table('integrations')->select('integration_id', 'name')->get();
            //  $data['contacts'] = DB::table('contacts')->select('contact_id', 'last_name','first_name','id','account_number', 'account_ifsc')->get();
            $qrString = \Request::getRequestUri();
            $getValueBatchId = "";
            if (isset($qrString) && str_contains($qrString, '?')) {
                $getArray = explode("?", $qrString);
                if (isset($getArray[1])) {
                    $getArray1 = explode("=", $getArray[1]);
                    if (isset($getArray1[1])) {
                        $getValueBatchId = $getArray1[1];
                    }
                }
            }
            $data['batchId'] = $getValueBatchId;
            $id = 0;
            return view($data['view'])->with($data);
        } else {
            $data['url'] = url('admin/dashboard');
            return view('errors.401')->with($data);
        }
    }

    public function switching(Request $request, Builder $builder)
    {
        if (Auth::user()->is_admin == '2') {
            $data['page_title'] = "Payout Switching";
            $data['site_title'] = "Payout Switching";
            $data['view'] = ADMIN . '/' . ".switch";
            $data['data'] = DB::table('global_config')->select('slug', 'attribute_1')->where('slug','default_api_payout_route')->first();
            return view($data['view'])->with($data);
        } else {
            $data['url'] = url('admin/dashboard');
            return view('errors.401')->with($data);
        }
    }
    
    public function switchUpdate(Request $request)
    {
        $update =  GlobalConfig::where('slug', 'default_api_payout_route')->update(['attribute_1' => $request->switch]);
        
        $this->message = "Api Switch Successfull";
        $this->status = true;
        $this->alert    = true;
        return $this->populateresponse();

    }



    public function loadMoneyList()
    {
        if (Auth::user()->is_admin =='2') {
            $data['page_title'] = "Load Money";
            $data['site_title'] = "Load Money Request";
            $data['view'] =   "employee.load_money";

            $id = 0;
            return view($data['view'], compact('id'))->with($data);
        } else {
            $data['url'] = url('admin/dashboard');
            return view('errors.401')->with($data);
        }
    }

    /**
     * Load Money Update
     */
    public function loadMoneyListUpdate(Request $request, $action)
    {
        // dd($action);
        if (Auth::user()->is_admin == '2') {
            switch ($action) {
                case 'cancelled':
                    $validator = Validator::make(
                        $request->all(),
                        [
                            'remarks' => "required",
                            'request_id' => "required|numeric",
                        ]
                    );


                    if ($validator->fails()) {
                        $message = json_decode(json_encode($validator->errors()), true);
                        return ResponseHelper::missing('Some params are missing.', $message);
                    }

                    $requestId = $request->request_id;
                    $remarks = $request->remarks;
                    $adminId = Auth::user()->id;

                    $update = DB::table('load_money_request')->where('id', $requestId)
                        ->update([
                            'status' => 'rejected',
                            'admin_id' => $adminId,
                            'remarks' => $remarks,
                            'updated_at' => date('Y-m-d H:i:s'),
                        ]);

                    if ($update) {
                        $this->status = true;
                        $this->modal = true;
                        $this->alert = true;
                        $this->message = "Request Cancelled Successfully";
                        $this->title = "Load Money";
                        $this->redirect = true;
                        return $this->populateresponse();
                    }

                    break;

                case 'approve':
                    $validator = Validator::make(
                        $request->all(),
                        [
                            'remarks' => "nullable",
                            'request_id' => "required|numeric",
                        ]
                    );


                    if ($validator->fails()) {
                        $message = json_decode(json_encode($validator->errors()), true);
                        return ResponseHelper::missing('Some params are missing.', $message);
                    }

                    $requestId = $request->request_id;
                    $remarks = $request->remarks;
                    $adminId = Auth::user()->id;

                    $reqData = LoadMoneyRequest::where('id', $requestId)->first();
                    // dd($reqData);

                    if(!$reqData){
                        return response()->json([
                            'status' => false,
                            'message' => 'Request not found'
                        ], 404);
                    }

                    $reqData->remarks = $remarks;
                    $reqData->admin_id = $adminId;
                    $reqData->status = 'approved';
                    $reqData->updated_at = date('Y-m-d H:i:s');

                    $reqData->save();

                    // dd($reqData);

                    try {
                        PrimaryFundCredit::dispatch($reqData, 'load_money_fee')->onQueue('primary_fund_queue');
                        $this->status = true;
                        $this->modal = true;
                        $this->alert = true;
                        $this->message = "Request Approved Successfully";
                        $this->title = "Load Money";
                        $this->redirect = true;
                        return $this->populateresponse();
                    } catch (Exception $e) {
                        return $e->getMessage();
                    }
                    break;

                default:
                    return abort(404);
                    break;
            }
        } else {
            return abort(404);
        }
    }


    public function viewApiLogs()
    {
        if (Auth::user()->is_admin == '2') {
            $data['page_title'] = "API Logs";
            $data['site_title'] = "API Logs";
            $data['view'] = "employee.api_logs";

            $data['userList'] = DB::table('users')
                ->select('id', 'name', 'email')
                ->where('is_admin', '0')
                ->get();

            $data['method'] = DB::table('apilogs')
                ->select('method')
                ->groupBy('method')
                ->get();
            $data['modal'] = DB::table('apilogs')
                ->select('modal')
                ->groupBy('modal')
                ->get();

            return view($data['view'])->with($data);
        } else {
            $data['url'] = url('admin/dashboard');
            return view('errors.401')->with($data);
        }
    }


public function orderReversed(Request $request)
{
    if (!Auth::user()->is_admin == '2') {
        $this->message = ["message" => "You don't have access to perform this action."];
        $this->message_object = true;
        $this->status = $this::FAILED_STATUS;
        return $this->populateresponse();
    }

    $validation = new Validations($request);
    $validator = $validation->orderReversed();

    $validator->after(function ($validator) use ($request) {
        $Order = Order::where([
            'user_id' => $request->userId,
            'order_ref_id' => $request->orderRefId
        ])->first();

        if (empty($Order)) {
            $validator->errors()->add('message', 'Order is not valid');
        } elseif ($Order->status != 'processed') {
            $validator->errors()->add('message', 'Order is not valid for reversed');
        }
    });

    if ($validator->fails()) {
        return response()->json(
            $this->populate([
                'message' => $validator->errors(),
                'status' => $this::FAILED_STATUS,
                'data' => $validator->errors()
            ])
        );
    }

    try {
        DB::beginTransaction();

        $Order = DB::table('orders')
            ->where('order_ref_id', $request->orderRefId)
            ->select('id', 'user_id', 'batch_id')
            ->first();

        if (!$Order) {
            throw new \Exception("Order not found");
        }

        // Update order directly instead of calling procedure
        DB::table('orders')
            ->where('order_ref_id', $request->orderRefId)
            ->update([
                'status'     => 'reversed',
                'remark'    => $request->remarks,
                'updated_at' => now(),
            ]);

        // update bulk payout details
        BulkPayoutDetail::payStatusUpdate($Order->batch_id, 'reversed', $request->orderRefId, 'Order Reversed', '');
        BulkPayout::updateStatusByBatch($Order->batch_id, []);

        // send callback
        TransactionHelper::sendCallback($Order->user_id, $request->orderRefId, 'reversed');

        DB::commit();

        $this->message = "Order Reversed Successfully";
        $this->status  = true;
        $this->modal   = true;
        $this->alert   = true;
        $this->redirect = true;
        return $this->populateresponse();

    } catch (\Exception $e) {
        DB::rollBack();

        $this->message = $e->getMessage();
        $this->message_object = true;
        $this->status = $this::FAILED_STATUS;

        return response()->json(
            $this->populate([
                'message' => $this->message,
                'status'  => $this::FAILED_STATUS,
                'data'    => []
            ])
        );
    }
}



    public function getApiLogs(Request $request)
    {
        if (Auth::user()->is_admin == '2') {
            $validator = Validator::make(
                $request->all(),
                [
                    'user_id' => 'nullable|min:1|max:99999999',
                    // 'service_type' => 'required'
                ]
            );

            if ($validator->fails()) {
                $message = json_decode(json_encode($validator->errors()), true);
                return ResponseHelper::missing('Some params are missing.', $message);
            }

            return (new MApiLogHelper())->getRecords($request);
        } else {
            $data['url'] = url('admin/dashboard');
            return view('errors.401')->with($data);
        }
    }

    private function setSuccessResponse($case)
    {
        $this->message = "Request raised Successfully to ". $case;
        $this->status = true;
        $this->modal = true;
        $this->alert = true;
        $this->redirect = true;
        return $this->populateresponse();
    }


    private function updateBulkPayout($order, $status, $errorDesc, $bank_reference)
    {
        if ($order->area == '00') {
            BulkPayoutDetail::payStatusUpdate($order->batch_id, $status, $order->order_ref_id, $errorDesc, $bank_reference);
            BulkPayout::updateStatusByBatch($order->batch_id, array('status' => 'processed'));
        }
    }

    // process order status code start here


     private function processOrderStatus($order, $helper)
    {
        if (empty($order->cron_date)) {
            return;
        }
    
      
    
        $requestTransfer = $helper->mMoneyTransferStatus($order->order_ref_id, $order->cron_date, $order->user_id);
        
       
    
        if (empty($requestTransfer['data'])) {
            return;
        }
    
        $data = $requestTransfer['data'];
        $errorDesc = isset($data->status) ? $data->status : '';
        $bank_reference = '';
        $status = 'pending';
        $failedArray = ['Failed', 'Refunded', 'Fail', 'TXF', 'TNF'];
    
        // Normalize statuscode key (some APIs use statuscode or statusCode)
        $statuscode = $data->statuscode ?? $data->statusCode ?? null;
    
        if ($statuscode) {
            \Log::info($statuscode, ['status' => $data->status]);
            if ($statuscode === 'TXN' || ($statuscode == 107 && $data->status == 'SUCCESS') ) {
                 \Log::info('into success');
                $this->handleTxnStatus($order, $data, $errorDesc);
            } elseif (
                in_array($statuscode, $failedArray) ||
                ($statuscode == '107' && $data->status == 'FAILED') ||
                $statuscode == '61'
            ) {
                 \Log::info('into failed');
                $this->handleFailedStatus($order, $data, $errorDesc);
            } elseif ($statuscode === 'ERR' && (empty($data->refno) || $data->refno === '00')) {
                $this->handleErrorStatus($order, $data, $errorDesc);
            }
    
            $this->updateBulkPayout($order, $status, $errorDesc, $bank_reference);
        }
    }


    // process order status code end here



    // update UTR code start here


    public function updateUTR(Request $request)
    {
        if (Auth::user()->is_admin == '2') {
            $validation = new Validations($request);
            $validator = $validation->orderUTR();
            $validator->after(function ($validator) use ($request) {
                $Order = Order::where(['user_id' => $request->userId, 'order_ref_id' => $request->orderRefId])->first();
                if (empty($Order)) {
                    $validator->errors()->add('message', 'Order is not valid');
                }
            });

            if ($validator->fails()) {
                $this->message = $validator->errors();
            } else {
                $Order = DB::table('orders')
                    ->where('order_ref_id', $request->orderRefId)->first();
                 DB::table('orders')
                    ->where('order_ref_id', $request->orderRefId)
                    ->update(['bank_reference'=>$request->utr]);
                $narration ='UTR changed '.$Order->bank_reference.' to '.$request->utr;
                CommonHelper::adminLog($request->orderRefId,'',\Auth::user()->id,$narration,$request->remarks);
                $this->message = "Order UTR updated Successfully";
                $this->status = true;
                $this->modal = true;
                $this->alert = true;
                $this->redirect = true;
                return $this->populateresponse();
            }
            return response()->json(
                $this->populate([
                    'message' => $this->message,
                    'status' => $this::FAILED_STATUS,
                    'data' => $this->message
                ])
            );
        } else {
            $this->message = array("message" => "You don't have access to perform this action.");
            $this->message_object = true;
            $this->status = $this::FAILED_STATUS;
            return $this->populateresponse();
        }
    }



    // update UTR code end here



    // status check controller code 



    public function statusCheck(Request $request)
    {
        // dd('Working');

        // dd(Auth::user());
        if (!Auth::user()->is_admin == '2') {
            $this->message = array("message" => "You don't have access to perform this action.");
            $this->message_object = true;
            $this->status = $this::FAILED_STATUS;
            return $this->populateresponse();
        }
        
        $order = Order::where('order_ref_id', $request->order_ref_id)
                     ->whereIn('status', ['processing', 'processed'])
                     ->first();
        // dd($order);
        
        $route = CommonHelper::defaultPayoutRoute('api_payout_route');
        $case = $route['slug'];
        $integrationId = $route['integration_id'];


        


         
        if (empty($order)) {

            return $this->setSuccessResponse();
        }
        
        if ($case == 'mmoney') {
            // dd("here in mmoney");
            $helper = new MmoneyHelper;
            $this->processOrderStatus($order, $helper);
            return $this->setSuccessResponse();
        }
        
        if ($case == 'branchX') {
            // dd("here in rafi");
            $helper = new BranchXHelper;
            $this->processOrderStatus($order, $helper);
            return $this->setSuccessResponse($case);
        }
    }

    




}