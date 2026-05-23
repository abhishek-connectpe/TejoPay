<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Integration;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;


class MarketController extends Controller
{
    public function index($id = 0)
    {
        $data['page_title'] = "Test Orders";
        $data['site_title'] = "Order List";
        $data['id'] = $id;
        $data['integrations'] = Integration::where('is_active', '1')->get();
        $data['products'] = Product::where('is_active', '1')->get();
        $data['userData'] = DB::table('users')
            ->select(DB::raw('id, CONCAT(name, " (", email, ")") as userName'))
            ->where('is_admin', '0')
            ->get();
              $data['data'] = DB::table('global_config')->select('slug', 'attribute_1')->where('slug','default_api_payout_route')->first();
        
         $data['accessibles'] = DB::table('user_integrations')
        ->where('user_id', Auth::user()->id)
        ->pluck('integration_id')
        ->toArray();

        
        // dd($data['accessibles']);
        
        return view('user.market_api', compact('id'))->with($data);
    }
    public function storeUserApiRequest(Request $request)
{
    $request->validate([
        'id'         => 'required|exists:market_apis,id',
        'ip_address' => 'required|ip',
        'use_case'   => 'required|string',
    ]);

    try {
        DB::beginTransaction();

        // Insert API request into the database
        $userApiRequestId = DB::table('user_api_requests')->insertGetId([
            'user_id'    => auth()->id(), // Assuming authenticated user
            'api_id'     => $request->id,
            'ip_address' => $request->ip_address,
            'usecase'   => $request->use_case,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::commit();

        return response()->json([
            'message' => 'Redirecting to payment page',
            'id'      => $userApiRequestId
        ], 201);

    } catch (\Exception $e) {
        DB::rollBack();
        return response()->json([
            'message' => 'Failed to submit access request',
            'error'   => $e->getMessage()
        ], 500);
    }
}

}
