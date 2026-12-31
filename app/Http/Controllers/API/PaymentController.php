<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Payment;
use App\Models\RideRequest;
use App\Http\Resources\PaymentResource;
use App\Models\User;
use App\Models\Wallet;
use App\Models\WalletHistory;
use Illuminate\Support\Facades\DB;
use App\Traits\PaymentTrait;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Ixudra\Curl\Facades\Curl;
use Illuminate\Support\Facades\Http;



class PaymentController extends Controller
{
    use PaymentTrait;
    // public function paymentSave(Request $request)
    // {
    //     $data = $request->all();
    //     $data['datetime'] = isset($request->datetime) ? date('Y-m-d H:i:s', strtotime($request->datetime)) : date('Y-m-d H:i:s');
    //     $wallet ="";
    //     if( request('payment_type') == 'wallet' ) {
    //         $wallet = Wallet::where('user_id', request('rider_id'))->first();
    //         // Log::info('wallet'.json_encode($wallet));
    //         if($wallet != null) {
    //             if($wallet->total_amount <= request('total_amount')) {
    //                 $message = __('message.balance_insufficient');
    //                 //return json_message_response($message,400);
    //                 return response()->json([
    //                 'is_succeeded' => false,
    //                 'response_data' => [
    //                     'message' => $message
    //                     ],
    //                 'error_description_key' => 'Balance insufficient',
    //                 'error_description' => 'Insufficient balance to complete the transaction.'
    //                 ], 400);
                    
    //             }
    //         } else {
    //             $message = __('message.not_found_entry',['name' => __('message.wallet')]);
    //             //return json_message_response($message,400);
    //             return response()->json([
    //                 'is_succeeded' => false,
    //                 'response_data' => [
    //                     'message' => $message
    //                     ],
    //                 'error_description_key' => 'Not found entry',
    //                 'error_description' => 'Wallet not found'
    //                 ], 400);
    //         }
    //     }
        
    //     try {
    //         $result = Payment::updateOrCreate(['id' => $request->id],$data);

    //         $clientReferenceId = time();
    //         $sessionData = [
    //             'client_reference_id' => $clientReferenceId,
    //             'mode' => 'payment',
    //             'products' => [
    //                 [
    //                     'name' => 'Paying payment',
    //                     'quantity' => 1,
    //                     'unit_amount' => round($result->total_amount * 1000, 3)
    //                 ]
    //             ],
    //             'success_url' => route('api.payment.successful-payment', ['id' => $request->id]),
    //             'cancel_url' => route('api.payment.cancelled-payment'),
    //         ];
        
    //         $response = Http::withHeaders([
    //             'Content-Type' => 'application/json',
    //             'thawani-api-key' => env('THAWANI_API_KEY')
    //             ])
    //             ->post('https://uatcheckout.thawani.om/api/v1/checkout/session', $sessionData);
        
    //         if (!$response->successful() || !isset($response->json()['success']) || !$response->json()['success']) {
    //             throw new \Exception('Failed to create payment session.');
    //         }
        
    //         $sessionData = $response->json();
    //         $sessionId = $sessionData['data']['session_id'] ?? null;
        
    //         // return response()->json([
    //         //     'payment_url' => 'https://uatcheckout.thawani.om/pay/' . $sessionId . '?key=' . env('THAWANI_PUBLISHABLE_KEY')
    //         // ]);
    //         return response()->json([
    //         'is_succeeded' => true,
    //         'response_data' => [
    //             'payment_url' => 'https://uatcheckout.thawani.om/pay/' . $sessionId . '?key=' . env('THAWANI_PUBLISHABLE_KEY')
    //             ],
    //         'error_description_key' => null,
    //         'error_description' => null
    //         ], 200);
            
    //     } catch(\Exception $e) {
    //         DB::rollBack();
    //         //return json_custom_response($e);
    //         return response()->json([
    //                 'is_succeeded' => false,
    //                 'response_data' => [
    //                     'message' => $e
    //                     ],
    //                 'error_description_key' => 'Server error',
    //                 'error_description' => 'There was an issue processing your request.'
    //                 ], 500);
    //     }
        
        
    // }
    
    // Bank Muscat SmartPay credentials. The values live in .env and are read
    // through config/services.php, never committed to the repository.
    private $working_key;
    private $access_code;
    private $merchant_id;

    public function __construct()
    {
        $this->working_key = config('services.bankmuscat.working_key');
        $this->access_code = config('services.bankmuscat.access_code');
        $this->merchant_id = config('services.bankmuscat.merchant_id');
    }

    private function encrypt($plainText, $key)
    {
        $method = "AES-256-GCM";
        $initVector = openssl_random_pseudo_bytes(16);
        $tag = "";
        $encrypted = openssl_encrypt($plainText, $method, $key, OPENSSL_RAW_DATA, $initVector, $tag);
        return bin2hex($initVector) . bin2hex($encrypted . $tag);
    }
    
    
    
    public function paymentSave(Request $request, $id)
    {
        // Validate required input
        // $rideRequestId = $request->input('ride_request_id');
        $rideRequestId = $id;
        if (!$rideRequestId) {
            return response()->json([
                'is_succeeded' => false,
                'response_data' => null,
                'error_description_key' => 'missing_ride_request_id',
                'error_description' => 'The ride_request_id is required.'
            ], 400);
        }
    
        // Get ride request and user details
        $rideRequest = DB::table('ride_requests')
            ->join('users', 'ride_requests.rider_id', '=', 'users.id')
            ->where('ride_requests.id', $rideRequestId)
            ->select(
                'ride_requests.*',
                'users.first_name',
                'users.last_name',
                'users.email',
                'users.contact_number'
            )
            ->first();
    
        if (!$rideRequest) {
            return response()->json([
                'is_succeeded' => false,
                'response_data' => null,
                'error_description_key' => 'ride_request_not_found',
                'error_description' => 'Ride request not found.'
            ], 404);
        }

        // Only the rider who booked the ride may start a payment for it.
        $current_user = auth()->user();
        if (!$current_user || (int) $rideRequest->rider_id !== (int) $current_user->id) {
            return response()->json([
                'is_succeeded' => false,
                'response_data' => null,
                'error_description_key' => 'FORBIDDEN',
                'error_description' => 'You are not allowed to pay for this ride request.'
            ], 403);
        }
    
        // A ride that is already paid has nothing left to start. Without this
        // the row was rewritten in place: a settled cash payment went back to
        // pending and its type flipped to wallet just because the rider opened
        // the card screen.
        $existing_payment = Payment::where('ride_request_id', $rideRequestId)->first();
        if ($existing_payment && $existing_payment->payment_status === 'paid') {
            return response()->json([
                'is_succeeded' => false,
                'response_data' => null,
                'error_description_key' => 'ride_already_paid',
                'error_description' => __('message.ride_already_paid')
            ], 400);
        }

        // Generate TID and Order ID
        $tid = now()->timestamp . rand(1000, 9999);
        $order_id = uniqid();
    
        // Calculate commission
        $totalAmount = $rideRequest->total_amount;
        
       $service = DB::table('services')->where('id', $rideRequest->service_id)->first();
        
        $commissionType = $service->commission_type ?: 'percentage';
        // $commissionType = $service->commission_type; // 'percentage' or 'fixed'
        $commissionValue = $service->admin_commission; // either percent or fixed amount
        
        // Calculate admin commission based on type
        if ($commissionType === 'percentage') {
            $adminCommission = round($totalAmount * ($commissionValue / 100), 3);
        } else {
            $adminCommission = round($commissionValue, 3);
        }
        
        // Calculate driver fee
        $driverFee = round($totalAmount - $adminCommission, 3);
        

    
        // Static + dynamic params
        $params = [
            'merchant_id' => $this->merchant_id,
            'tid' => $tid,
            'order_id' => $order_id,
            'amount' => $totalAmount,
            'currency' => 'OMR',
            'redirect_url' => "https://eshhun.om/api/payment/successful-payment/$rideRequestId",
            'cancel_url' => "https://eshhun.om/api/payment/cancelled-payment",
            'language' => 'EN',
            'billing_name' => $rideRequest->first_name . ' ' . $rideRequest->last_name,
            'billing_address' => '',
            'billing_city' => '',
            'billing_state' => '',
            'billing_zip' => '',
            'billing_country' => '',
            'billing_tel' => $rideRequest->contact_number,
            'billing_email' => $rideRequest->email,
            'delivery_name' => '',
            'delivery_address' => '',
            'delivery_city' => '',
            'delivery_state' => '',
            'delivery_zip' => '',
            'delivery_country' => '',
            'delivery_tel' => '',
            'merchant_param1' => '',
            'merchant_param2' => '',
            'merchant_param3' => '',
            'merchant_param4' => '',
            'merchant_param5' => '',
            'promo_code' => '',
            'customer_identifier' => '',
            'rider_id' => $rideRequest->rider_id,
            'ride_request_id' => $rideRequestId,
            'payment_type' => 'Bank',
            'payment_status' => 'pending',
        ];
    
        // Save to payments table
        $paymentData = [
            'rider_id' => $rideRequest->rider_id,
            'ride_request_id' => $rideRequestId,
            'total_amount' => $totalAmount,
            'admin_commission' => $adminCommission,
            'driver_fee' => $driverFee,
            // How the ride is being paid, not a hardcoded 'wallet'. The app
            // books a card ride as 'card', and the row used to say wallet.
            'payment_type' => $rideRequest->payment_type ?: 'card',
            'payment_status' => 'pending',
            'txn_id' => $tid,
            'transaction_detail' => json_encode($params),
            'created_at' => now(),
            'updated_at' => now()
        ];
    
        Payment::updateOrCreate(
            ['ride_request_id' => $rideRequestId],
            $paymentData
        );
    
        // Encrypt the merchant data
        $merchant_data = '';
        foreach ($params as $key => $value) {
            $merchant_data .= $key . '=' . urlencode($value) . '&';
        }
        $merchant_data = rtrim($merchant_data, '&');
    
        $encrypted_data = $this->encrypt($merchant_data, $this->working_key);
    
        
        // return '
      
        //  <div style="display: flex; justify-content: center; align-items: center; height: 100vh;">
        //         <form method="post" name="redirect" action="https://spayuattrns.bmtest.om/transaction.do?command=initiateTransaction">
        //             <input type="hidden" name="encRequest" value="' . htmlspecialchars($encrypted_data, ENT_QUOTES) . '">
        //             <input type="hidden" name="access_code" value="' . htmlspecialchars($this->access_code, ENT_QUOTES) . '">
        //             <button type="submit" style="
        //                 background-color: #28a745;
        //                 color: white;
        //                 padding: 10px 20px;
        //                 border: none;
        //                 border-radius: 5px;
        //                 font-size: 12px;
        //                 cursor: pointer; font-size: 45px;
        //             ">Proceed to Payment</button>
        //         </form>
        //     </div>
        // ';
        
        //spayuattrns.bmtest.om
        
        return '
        <div style="display: flex; justify-content: center; align-items: center; height: 100vh;">
            <form method="post" name="redirect" action="https://smartpaytrns.bankmuscat.com/transaction.do?command=initiateTransaction">
                <input type="hidden" name="encRequest" value="' . htmlspecialchars($encrypted_data, ENT_QUOTES) . '">
                <input type="hidden" name="access_code" value="' . htmlspecialchars($this->access_code, ENT_QUOTES) . '">
                <button type="submit" style="
                    background-color: #ffb218;
                    color: white;
                    padding: 10px 20px;
                    border: none;
                    border-radius: 5px;
                    font-size: 14px;
                    cursor: pointer;
                ">Proceed to Payment</button>
            </form>
        </div>
    ';



        
    }


    

    public function handleSuccessfulPayment(Request $request, $id)
    {
        $rideRequestId = $id;

        $current_user = auth()->user();
        $ride = DB::table('ride_requests')->where('id', $rideRequestId)->first();

        if (!$ride) {
            return response()->json([
                'is_succeeded' => false,
                'response_data' => null,
                'error_description_key' => 'ride_request_not_found',
                'error_description' => 'Ride request not found.'
            ], 404);
        }

        // Only a party to the ride may confirm its payment.
        $is_party = $current_user
            && ((int) $ride->rider_id === (int) $current_user->id
                || (!empty($ride->driver_id) && (int) $ride->driver_id === (int) $current_user->id));

        if (!$is_party) {
            return response()->json([
                'is_succeeded' => false,
                'response_data' => null,
                'error_description_key' => 'FORBIDDEN',
                'error_description' => 'You are not allowed to confirm this payment.'
            ], 403);
        }

        // No payment gateway is configured yet, so this endpoint must not move money:
        // it may not mark a payment paid nor credit a driver wallet.
        if (!$this->hasConfiguredPaymentGateway()) {
            \Log::warning('successful-payment blocked: no payment gateway configured', [
                'ride_request_id' => $rideRequestId,
                'user_id' => $current_user ? $current_user->id : null,
            ]);

            return response()->json([
                'is_succeeded' => false,
                'response_data' => null,
                'error_description_key' => 'PAYMENT_GATEWAY_NOT_CONFIGURED',
                'error_description' => 'No payment gateway is configured, so the payment cannot be confirmed yet.'
            ], 400);
        }

        // The gateway's answer is checked before anything is marked paid, and
        // the crediting below happens only once: a second callback for the same
        // payment returns success without moving money again.
        $verification = $this->verifyGatewayResponse($request, $rideRequestId);

        if ($verification !== true) {
            return response()->json([
                'is_succeeded' => false,
                'response_data' => null,
                'error_description_key' => 'PAYMENT_NOT_VERIFIED',
                'error_description' => 'The payment could not be verified with the gateway.',
            ], 400);
        }

        try {
            DB::beginTransaction();

            $payments = Payment::where('ride_request_id', $rideRequestId)->lockForUpdate()->first();

            if (!$payments) {
                DB::rollback();

                return response()->json([
                    'is_succeeded' => false,
                    'response_data' => null,
                    'error_description_key' => 'payment_not_found',
                    'error_description' => 'No payment record for this ride.',
                ], 404);
            }

            if ($payments->payment_status === 'paid') {
                DB::rollback();

                \Log::info('successful-payment: already paid, nothing credited again', [
                    'ride_request_id' => $rideRequestId,
                    'payment_id'      => $payments->id,
                ]);

                return response('', 200);
            }

            $payments->payment_status = 'paid';
            $payments->save();

            $result = $payments;

            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();

            return response()->json([
                'is_succeeded' => false,
                'response_data' => [
                    'message' => $e->getMessage()
                    ],
                'error_description_key' => 'Server error',
                'error_description' => 'There was an issue processing your request.'
                ], 500);
        }

            $ride_request = RideRequest::find($result->ride_request_id);

            $status_code = 200;
            $message = __('message.payment_completed');
            
            if($ride_request->status == 'completed' && $result->payment_status == 'paid')
            {
                $this->walletTransaction($ride_request->id);
            } else {
                $message = __('message.payment_status_message',[ 'id' => $result->ride_request_id, 'status' => __('message.'.$result->payment_status) ]);
            }
    
            if($result->payment_status == 'failed')
            {
                $status_code = 400;
            }

            $history_data = [
                'history_type' => 'payment_status_message',
                'payment_status'=> $result->payment_status,
                'ride_request_id' => $ride_request->id,
                'ride_request' => $ride_request,
            ];
            
            saveRideHistory($history_data);
            

            //return json_message_response($message,$status_code);
            // return response()->json([
            //     'message' => 'Payment successful.'
            // ], 200);
            
            // return response()->json([
            // 'is_succeeded' => true,
            // 'response_data' => [
            //     'message' => 'Payment successful.'
            //     ],
            // 'error_description_key' => null,
            // 'error_description' => null
            // ], 200);
            
            return response('', 200);

        
    }

    public function handleCancelledPayment(Request $request)
    {
        try {
          
            return response()->json([
            'is_succeeded' => true,
            'response_data' => [
                'message' => 'Payment canceled.'
                ],
            'error_description_key' => null,
            'error_description' => null
            ], 400);
            
        } catch (\Exception $e) {
            
            return response()->json([
                    'is_succeeded' => false,
                    'response_data' => [
                        'message' => $e->getMessage()
                        ],
                    'error_description_key' => 'Server error',
                    'error_description' => 'There was an issue processing your request.'
                    ], 500);
        }
    }

    public function getList(Request $request)
    {
        $payment = Payment::myPayment();

        $per_page = config('constant.PER_PAGE_LIMIT');
        if( $request->has('per_page') && !empty($request->per_page)){
            
            if(is_numeric($request->per_page))
            {
                $per_page = $request->per_page;
            }

            if($request->per_page == -1 ){
                $per_page = $payment->count();
            }
        }

        $payment = $payment->orderBy('id','desc')->paginate($per_page);
        $items = PaymentResource::collection($payment);

        $response = [
            'pagination' => json_pagination_response($items),
            'data' => $items,
        ];
        
        return json_custom_response($response);
    }

    public function DriverEarningList(Request $request)
    {
        $type = $request->type;
        $response = [];
        // $today = Carbon::parse('2022-12-28');
        $today = Carbon::now();
        
        if( $type == 'today' ) {

            $today_ride_request = RideRequest::myRide()->where('status','completed')
                        ->whereHas('payment', function ($query) use($today) {
                            $query->where('payment_status','paid')->whereDate('datetime',$today);
                        })->count();

            $total_cash_ride = Payment::myPayment()->where('payment_status','paid')->where('payment_type', 'cash')->whereDate('datetime',$today)->sum('driver_commission');
            $total_wallet_ride = Payment::myPayment()->where('payment_status','paid')->where('payment_type', 'wallet')->whereDate('datetime',$today)->sum('driver_commission');
            $response = [
                'total_cash_ride'   => $total_cash_ride,
                'total_wallet_ride' => $total_wallet_ride,
                'today_earnings'    => $total_cash_ride + $total_wallet_ride,
                'today_ride_request'=> $today_ride_request,
                'today'             => $today,
            ];
        }

        if( $type == 'week' ) {
            $from_date = isset($request->from_date) ? Carbon::parse($request->from_date) : Carbon::parse($today)->startOfWeek()->toDateTimeString();
            $to_date = isset($request->to_date) ? Carbon::parse($request->to_date) : Carbon::parse($today)->endOfWeek()->toDateTimeString();

            $total_ride_request = RideRequest::myRide()->where('status','completed')
                ->whereHas('payment', function ($query) use($from_date,$to_date) {
                    $query->where('payment_status','paid')->whereBetween('datetime',[ $from_date, $to_date ]);
                })->count();

            $total_cash_ride = Payment::myPayment()->where('payment_status', 'paid')->where('payment_type', 'cash')->whereBetween('datetime',[ $from_date, $to_date ])->sum('driver_commission');
            $total_wallet_ride = Payment::myPayment()->where('payment_status', 'paid')->where('payment_type', 'wallet')->whereBetween('datetime',[ $from_date, $to_date ])->sum('driver_commission');
            $total_card_ride = Payment::myPayment()->where('payment_status', 'paid')->whereNotIn('payment_type',[ 'cash', 'wallet'])->whereBetween('datetime',[ $from_date, $to_date ])->sum('driver_commission');

            $week_report = Payment::selectRaw('DATE_FORMAT(datetime , "%w") as days , DATE_FORMAT(datetime , "%Y-%m-%d") as date, driver_commission ' )
                            ->myPayment()->where('payment_status', 'paid')
                            ->whereBetween('datetime',[ $from_date, $to_date ])
                            ->get()->toArray();
            
            $payment_collection = collect($week_report);
            $data = [];
            for($i = 0; $i < 7 ; $i++) {

                $total_amount = $payment_collection->filter(function ($value, $key) use($from_date, $i){
                    return $value['date'] == date('Y-m-d',strtotime($from_date. ' + ' . $i . 'day'));
                })->sum('driver_commission');

                $data[] = [
                    'day' => date('l', strtotime($from_date . ' + ' . $i . 'day')),
                    'amount' => $total_amount,
                    'date' => date('Y-m-d',strtotime($from_date. ' + ' . $i . 'day')),    
                ];
            }

            $dashboard_data['weekly_payment_report'] = $data;
            
            $response = [
                'today_date'        => $today,
                'from_date'         => $from_date,
                'to_date'           => $to_date,
                'week_report'       => $data,
                'total_ride_count'  => $total_ride_request,
                'total_cash_ride'   => $total_cash_ride,
                'total_wallet_ride' => $total_wallet_ride,
                'total_card_ride'   => $total_card_ride,

                'total_earnings'    => $total_cash_ride + $total_wallet_ride + $total_card_ride,
            ];
        }

        if( $type == 'report' )
        {
            $from_date = isset($request->from_date) ? Carbon::parse($request->from_date) : Carbon::parse($today)->startOfMonth()->toDateTimeString();
            $to_date = isset($request->to_date) ? Carbon::parse($request->to_date)->endOfDay()->toDateTimeString() : Carbon::parse($today)->endOfDay()->toDateTimeString();
            $total_ride_request = RideRequest::myRide()->where('status','completed')
                ->whereHas('payment', function ($query) use($from_date,$to_date) {
                    $query->where('payment_status','paid')->whereBetween('datetime',[ $from_date, $to_date ]);
                })->count();
    
            $total_cash_ride = Payment::myPayment()->where('payment_status', 'paid')->where('payment_type', 'cash')->whereBetween('datetime',[ $from_date, $to_date ])->sum('driver_commission');
            $total_wallet_ride = Payment::myPayment()->where('payment_status', 'paid')->where('payment_type', 'wallet')->whereBetween('datetime',[ $from_date, $to_date ])->sum('driver_commission');
            
            $response = [
                'today_date'        => $today,
                'from_date'         => $from_date,
                'to_date'           => $to_date,
                'total_ride_count'  => $total_ride_request,
                'total_cash_ride'   => $total_cash_ride,
                'total_wallet_ride' => $total_wallet_ride,
                'total_earnings'    => $total_cash_ride + $total_wallet_ride,
            ];
        }
        //return json_custom_response($response);
         return response()->json([
            'is_succeeded' => true,
            'response_data' => $response,
            'error_description_key' => null,
            'error_description' => null
            ], 200);
    }
    
    /**
     * A gateway counts as configured only when it is enabled and has real credentials.
     * With none configured, no payment may be marked paid and no wallet may be credited.
     */
    /**
     * Is this callback really from the gateway?
     *
     * The gateway signs the payment it is confirming: an HMAC-SHA256 over
     * "<payment id>|<amount>|<ride request id>" with the secret from the
     * gateway's own configuration, sent as `signature`. The amount the gateway
     * reports must also match the stored payment. With no secret configured
     * nothing can be verified, so nothing is marked paid.
     */
    private function verifyGatewayResponse(Request $request, $rideRequestId)
    {
        $payments = Payment::where('ride_request_id', $rideRequestId)->first();

        if (!$payments) {
            \Log::warning('successful-payment refused: no payment record', ['ride_request_id' => $rideRequestId]);
            return false;
        }

        $signature = $request->input('signature') ?? $request->input('sign');

        if (empty($signature)) {
            \Log::warning('successful-payment refused: no signature', ['ride_request_id' => $rideRequestId]);
            return false;
        }

        // The amount the gateway says it took has to be the amount owed.
        $amount = $request->input('amount');
        if ($amount !== null && $amount !== '' && abs((float) $amount - (float) $payments->total_amount) > 0.001) {
            \Log::warning('successful-payment refused: amount mismatch', [
                'ride_request_id' => $rideRequestId,
                'gateway_amount'  => $amount,
                'payment_amount'  => $payments->total_amount,
            ]);
            return false;
        }

        $gateway = \App\Models\PaymentGateway::where('status', 1)
            ->where('type', '!=', 'cash')
            ->first();

        if (!$gateway) {
            \Log::warning('successful-payment refused: no gateway configured');
            return false;
        }

        $config = $gateway->is_test ? $gateway->test_value : $gateway->live_value;
        $secret = null;

        if (is_array($config)) {
            foreach (['secret', 'secret_key', 'merchant_key', 'signature_key', 'key'] as $key) {
                if (!empty($config[$key])) {
                    $secret = (string) $config[$key];
                    break;
                }
            }
        }

        if (empty($secret)) {
            \Log::warning('successful-payment refused: gateway has no secret to verify with', [
                'gateway_id' => $gateway->id,
                'type'       => $gateway->type,
            ]);
            return false;
        }

        $payload = $payments->id . '|' . $payments->total_amount . '|' . $rideRequestId;
        $expected = hash_hmac('sha256', $payload, $secret);

        if (!hash_equals($expected, (string) $signature)) {
            \Log::warning('successful-payment refused: signature mismatch', [
                'ride_request_id' => $rideRequestId,
                'gateway_id'      => $gateway->id,
            ]);
            return false;
        }

        return true;
    }

    private function hasConfiguredPaymentGateway()
    {
        try {
            $gateways = \App\Models\PaymentGateway::where('status', 1)
                ->where('type', '!=', 'cash')
                ->get();

            foreach ($gateways as $gateway) {
                foreach ([$gateway->live_value, $gateway->test_value] as $values) {
                    if (!is_array($values)) {
                        continue;
                    }
                    foreach ($values as $value) {
                        if ($value !== null && $value !== '') {
                            return true;
                        }
                    }
                }
            }
        } catch (\Throwable $e) {
            \Log::warning('payment gateway check failed: ' . $e->getMessage());
        }

        return false;
    }

    public function getPaymentDetails($ride_request_id)
    {
        $current_user = auth()->user();
        $ride = DB::table('ride_requests')->where('id', $ride_request_id)->first();

        if (!$ride) {
            return response()->json([
                'status' => false,
                'message' => 'No payment records found for this ride_request_id.'
            ], 404);
        }

        $is_party = $current_user
            && ((int) $ride->rider_id === (int) $current_user->id
                || (!empty($ride->driver_id) && (int) $ride->driver_id === (int) $current_user->id));

        if (!$is_party) {
            return response()->json([
                'is_succeeded' => false,
                'response_data' => null,
                'error_description_key' => 'FORBIDDEN',
                'error_description' => 'You are not allowed to view this payment.'
            ], 403);
        }

        $payments = DB::table('payments')
            ->where('ride_request_id', $ride_request_id)
            ->get();
    
        if ($payments->isEmpty()) {
            return response()->json([
                'status' => false,
                'message' => 'No payment records found for this ride_request_id.'
            ], 404);
        }
    
      
        return response()->json([
            'is_succeeded' => true,
            'response_data' => $payments,
            'error_description_key' => null,
            'error_description' => null
            ], 200);
    }
}


