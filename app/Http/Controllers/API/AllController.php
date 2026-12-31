<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\DriverDocument;
use App\Http\Requests\UserRequest;
use App\Http\Resources\UserResource;
use App\Http\Resources\DriverResource;
use Illuminate\Support\Facades\Password;
use App\Models\AppSetting;
use Carbon\Carbon;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\DriverRequest;
use DB;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use Illuminate\Support\Str;
use App\Services\InfobipService;
use App\Services\WhatsAppService;
use App\Services\FCMService;
use App\Models\Wallet;
use App\Models\WalletHistory;
use App\Http\Resources\WalletHistoryResource;

class AllController extends Controller
{
   
   public function test(Request $request)
    {
        
        return response()->json([
            'status' => 'Notification sent'
        ]);
    }
    
    public function getWallet(Request $request)
    {
        // A guest used to reach auth()->user()->id and get a 500. Answer the
        // way the rest of the API does instead.
        if (auth()->user() == null) {
            return response()->json([
                'is_succeeded' => false,
                'response_data' => [
                    'message' => __('message.action_is_unauthorized'),
                ],
                'error_description_key' => 'UNAUTHENTICATED',
                'error_description' => __('message.action_is_unauthorized'),
            ], 401);
        }

        $wallet = WalletHistory::myWalletHistory();

        $wallet->when(request('user_id'), function ($q) {
            return $q->where('user_id', request('user_id'));
        });
        
        $per_page = config('constant.PER_PAGE_LIMIT');
        if( $request->has('per_page') && !empty($request->per_page)){
            
            if(is_numeric($request->per_page))
            {
                $per_page = $request->per_page;
            }

            if($request->per_page == -1 ){
                $per_page = $wallet->count();
            }
        }

        $wallet = $wallet->orderBy('id','desc')->paginate($per_page);
        $items = WalletHistoryResource::collection($wallet);

        $wallet_data = Wallet::where('user_id', auth()->user()->id)->first();
        $response = [
            'pagination' => json_pagination_response($items),
            'data' => $items,
            'wallet_balance' => $wallet_data
        ];
        
        //return json_custom_response($response);
        return response()->json([
            'is_succeeded' => true,
            'response_data' => $response,
            'error_description_key' => null,
            'error_description' => null
            ], 200);
    }

    
    
    
    
}
