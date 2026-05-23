<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\validate;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;


class EmployeeController extends Controller
{
    public function EmployeeOnboarding(){
        
        if (Auth::user()->hasRole('super-admin')) {
            $data['page_title'] = "Employee Onboarding";
            $data['site_title'] = "Employee Onboarding";
            $data['view']       = ADMIN . '/employee/em_onboarding';
            $data['userdata']   = User::where('is_admin', '2')->get();
    
            return view($data['view'])->with($data);
       }else {
            $data['url'] = url('admin/dashboard');
            return view('errors.401')->with($data);
        }

        
        // return view('admin.employee.em_onboarding');
    }
    public function EmployeeOperational(){
        $data['page_title'] =  "Operational";
        $data['site_title'] =  "Operational";
        $data['view']       = ADMIN . '/' . ".employee.em_operational";
       
        return view($data['view'])->with($data);
        
        
    }
    
    
    public function addEmployeeOnboarding(Request $request){
        
   
        
    
        $validator = $request->validate([
            'name'           => 'required|string|max:255',
            'mobile'         => 'required|string|regex:/^[0-9]{10}$/',
            'email'          => 'required|email',
            'pan'            => 'nullable|string|regex:/^[A-Z]{5}[0-9]{4}[A-Z]{1}$/',
            'aadhar_name'    => 'required|string',
            'aadhar_number'  => 'required|integer|regex:/^[0-9]{12}$/',
            'beneficiary_name' => 'required|string|max:255',
            'bank_account_number' => 'required',
            'ifsc' => 'required',
            'password'       => 'required', 
            'c_password'     => 'required|same:password',
        ]);

       
       if($validator['password'] !== $validator['c_password']){
           return response()->json([
               'message' => 'Password is not matched',
               
            ]);
       }
       
        
       
       
       try{
           
           $email = User::where('email',$validator['email'])->first();
           
           if($email){
               return response()->json([
                   'message' => 'This email is already ragistered',
                   'status' => false,
                   
                ]);
           }
           
        
           $data = User::create([
               'name' => $validator['name'],
               'mobile' => $validator['mobile'],
               'email' => $validator['email'],
               'pan' => $validator['pan'],
               'aadhar_name' => $validator['aadhar_name'],
               'aadhar_number' => $validator['aadhar_number'],
               'password' => Hash::make($validator['password']),
               'is_admin' => 1,
               'is_active' => 1,
               
              
            ]);
            try{
                if(!empty($data)){
                    DB::table('user_bank_infos')->insert([
                        'user_id'=>$data->id,
                        'beneficiary_name'=>$validator['beneficiary_name'],
                        'account_number'=>$validator['bank_account_number'],
                        'ifsc'=>$validator['ifsc'],
                    ]);
                }

            }catch(Exception $e){
                return response()->json([
                    'status' => false,
                    'message' => $e->getMessage(),
                        
                ]);
                    

            }
            
            return response()->json([
                'message' => 'Reseller Onboarded successfully',
                'data' => $data,
                'status' => true
                
            ]);
            
       }catch(Exception $e){
           
           return response()->json([
               'message' => 'Internal server error',
               'status' => 'Failed',
               'error' => $e->getMessage(),
            ]);
       }
        
        

        
    }
    
    public function showForm(Request $request){
         if (Auth::user()->hasRole('super-admin')) {
        if($request->id == null){
            $data['page_title'] =  "Employee Onboarding";
            $data['view']  = "admin.employee.showOnboardingForm";
            return view($data['view'])->with($data);
        }else{
            $user = Auth::user();
            
            if(!$user){
                return response()->json([
                    'status' => false,
                    'message' => 'Please logged in',
                    
                ]);
            }
            
            $data = User::where('id',$request->id)->first();
            
           
            
            return response()->json([
                'status' => true,
                'data' => $data,
                
            ]);
        }
         }else{
             $data['url'] = url('admin/dashboard');
            return view('errors.401')->with($data);
         }
    }
    
    
public function adminApproval(Request $request)
{
    try {
        $request->validate([
            'id' => 'required|integer'
        ]);

        $id = $request->id;

        $recordcheck = User::find($id);

        if (!$recordcheck) {
            return response()->json([
                'success' => false,
                'message' => 'User does not exist',
            ], 404);
        }

        // Toggle status
        $recordcheck->signup_status = $recordcheck->signup_status == 1 ? '0' : '1';
        $recordcheck->save();

        return response()->json([
            'message' => 'Employee Status Updated Successfully',
            'status' => true,
            
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'message' => 'Internal server error',
            'status' => false,
            'error' => $e->getMessage(), // useful for debugging
        ], 500);
    }
}

    
    
    public function updateEmployee(Request $request){
        
        // dd($request->all());
        try{
            if(!$request->id){
                return response()->json([
                    'status' => false,
                    'message' => 'User id is not found',
                    
                ]);
            }
            $validator = $request->validate([
            'name'           => 'required|string|max:255',
            'mobile'         => 'required|string|regex:/^[0-9]{10}$/',
            'email'          => 'required|email',
            'id'            => 'required|integer'
           
      
            ]);
            
            
            
            $checkuser = User::where('id',$request->id)->first();
            
            if(!$checkuser){
                return response()->json([
                    'message' => 'user does not exist',
                    'status' => false,
                    
                ]);
            }
            
            
            $updationdata = User::where('id',$request->id)->where('is_admin','2')->update(
            
                [
                    'name' => $validator['name'],
                    'mobile' => $validator['mobile'],
                    'email' => $validator['email'],
                    
                ]
                );
                
            return response()->json([
                'message' => 'Employee updation successfully',
                'status' => true,
                'data' => $updationdata,
                
            ]);
            
            
        }catch(Exception $e){
            return response()->json([
                'message' => 'Internal server error',
                'status' => false,
            ]);
            
        }
    }
    
    
  public function getEmployeePermission(Request $request)
{
    try {
        $user = Auth::user();

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User does not exist',
            ]);
        }

        $id = $request->id;
        if (!$id) {
            return response()->json([
                'status' => false,
                'message' => 'User id is not found'
            ]);
        }

        // all permissions (grouped by type)
        $allPermissions = DB::table('permissions')
            ->whereNotNull('type')
            ->get()
            ->groupBy('type');

        // get user
        $employee = \App\Models\User::find($id);
        if (!$employee) {
            return response()->json([
                'status' => false,
                'message' => 'Employee not found',
            ]);
        }

        // employee’s assigned permissions (IDs)
        $assignedPermissions = $employee->permissions->pluck('id')->toArray();

        return response()->json([
            'status' => true,
            'permissions' => $allPermissions,
            'assigned' => $assignedPermissions,
            'id' => $id,
            'message' => 'Employee Permission data fetched successfully',
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'status' => false,
            'message' => $e->getMessage(),
        ]);
    }
}


public function submitPermission(Request $req)
{
    try {
        $req->validate([
            'user_id'     => 'required|integer|exists:users,id',
            'permissions' => 'required|array'
        ]);

        $user = Auth::user();

        if (!$user) {
            return response()->json([
                'status'  => false,
                'message' => 'User does not exist'
            ]);
        }
        // dd($req->user_id);
        $isexist = DB::table('user_permissions')
            ->where('user_id', $req->user_id)
            ->count();
        // dd($isexist);
        if($isexist>0){
            return response()->json([
                'status' => false,
                'message' => "Permission already given",
 
            ]);
        }else{
            foreach ($req->permissions as $permission) {
                DB::table('user_permissions')->insert([
                    'user_id'    => $req->user_id,
                    'permission_id' => $permission
                ]);
            }
        }
       

        return response()->json([
            'status'  => true,
            'message' => 'Permissions saved successfully'
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'status'  => false,
            'message' => $e->getMessage(),
        ]);
    }
}


}
