<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Wallet;
use App\Models\WithdrawRequest;
use App\Http\Resources\WithdrawRequestResource;

class WithdrawRequestController extends Controller
{
    // public function getList(Request $request)
    // {
    //     $withdraw = WithdrawRequest::myWithdrawRequest();

    //     $withdraw->when(request('user_id'), function ($q) {
    //         return $q->where('user_id', request('user_id'));
    //     });
        
    //     $per_page = config('constant.PER_PAGE_LIMIT');
    //     if( $request->has('per_page') && !empty($request->per_page)){
            
    //         if(is_numeric($request->per_page))
    //         {
    //             $per_page = $request->per_page;
    //         }

    //         if($request->per_page == -1 ){
    //             $per_page = $withdraw->count();
    //         }
    //     }

    //     $withdraw = $withdraw->orderBy('id','desc')->paginate($per_page);
    //     $items = WithdrawRequestResource::collection($withdraw);

    //     $wallet_data = Wallet::where('user_id', auth()->user()->id)->first();
    //     $response = [
    //         'pagination' => json_pagination_response($items),
    //         'data' => $items,
    //         'wallet_balance' => $wallet_data
    //     ];
        
    //     //return json_custom_response($response);
    //     return response()->json([
    //         'is_succeeded' => true,
    //         'response_data' => $response,
    //         'error_description_key' => null,
    //         'error_description' => null
    //         ], 200);
    // }
    
    public function getList(Request $request)
    {
        $withdraw = WithdrawRequest::myWithdrawRequest();
    
        // Filter by user_id if provided
        $withdraw->when($request->user_id, function ($q) use ($request) {
            return $q->where('user_id', $request->user_id);
        });
    
        // Pagination logic
        $per_page = config('constant.PER_PAGE_LIMIT');
    
        if ($request->has('per_page') && !empty($request->per_page)) {
    
            if (is_numeric($request->per_page)) {
                $per_page = $request->per_page;
            }
    
            if ($request->per_page == -1) {
                $per_page = $withdraw->count();
            }
        }
    
        // Get withdraw list
        $withdraw = $withdraw->orderBy('id', 'desc')->paginate($per_page);
        $items = WithdrawRequestResource::collection($withdraw);
    
        // Get wallet data
        $wallet_data = Wallet::where('user_id', auth()->user()->id)->first();
    
        // 🔥 Reduce 5% from total_amount (only for response)
        if ($wallet_data && $wallet_data->total_amount > 0) {
            $deductionPercent = 5;
            $deductionAmount = ($wallet_data->total_amount * $deductionPercent) / 100;
            $wallet_data->total_amount = round($wallet_data->total_amount - $deductionAmount, 4);
        }
    
        // Response format remains same
        $response = [
            'pagination' => json_pagination_response($items),
            'data' => $items,
            'wallet_balance' => $wallet_data
        ];
    
        return response()->json([
            'is_succeeded' => true,
            'response_data' => $response,
            'error_description_key' => null,
            'error_description' => null
        ], 200);
    }

}