<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\WithdrawRequest;
use App\DataTables\WithdrawRequestDataTable;
use App\Models\Wallet;
use App\Models\WalletHistory;
use App\Http\Requests\WithdrawRequestRequest;
use Illuminate\Support\Facades\DB;
use App\Notifications\CommonNotification;
use App\Models\User;
use App\Models\UserBankAccount;

class WithdrawRequestController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(WithdrawRequestDataTable $dataTable)
    {
        $pageTitle = __('message.list_form_title',['form' => __('message.withdrawrequest')] );
        $auth_user = authSession();
        $assets = ['datatable'];
        $button = ''; //'<a href="'.route('withdrawrequest.create').'" class="float-right btn btn-sm btn-primary"><i class="fa fa-plus-circle"></i> '.__('message.add_form_title',['form' => __('message.withdrawrequest')]).'</a>';
        return $dataTable->render('global.datatable', compact('pageTitle','button','auth_user'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $pageTitle = __('message.add_form_title',[ 'form' => __('message.withdrawrequest')]);
        
        return view('withdrawrequest.form', compact('pageTitle'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(WithdrawRequestRequest $request)
    {
        $data = $request->all();
        $data['user_id'] = auth()->user()->id ?? $request->user_id;

        $withdrawrequest_exist = WithdrawRequest::where('user_id', $data['user_id'])->where('status', 0)->exists();
        if($withdrawrequest_exist) {
            $message = __('message.already_withdrawrequest');
            if(request()->is('api/*')){
                //return json_message_response( $message, 400 );
                return response()->json([
                'is_succeeded' => false,
                'response_data' => [
                    'message' => $message
                    ],
                'error_description_key' => 'Already Request',
                'error_description' => 'Request has been sent'
                ], 400);
            }
        }
        $withdrawrequest = WithdrawRequest::create($data);

        $message = __('message.save_form',['form' => __('message.withdrawrequest')]);
        
        if(request()->is('api/*')){
            //return json_message_response( $message );
            return response()->json([
            'is_succeeded' => true,
            'response_data' => [
                'message' => $message
                ],
            'error_description_key' => null,
            'error_description' => null
            ], 200);
        }

        return redirect()->route('withdrawrequest.index')->withSuccess($message);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $pageTitle = __('message.update_form_title',[ 'form' => __('message.withdrawrequest')]);
        $data = WithdrawRequest::findOrFail($id);
        
        return view('withdrawrequest.form', compact('data', 'pageTitle', 'id'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */

    public function update(Request $request, $id)
    {

    }

    public function updateStatus(Request $request)
    {
        // Approving or rejecting a withdrawal is an admin action. The route is
        // open to any signed-in user, so the check has to live here.
        $actor = auth()->user();

        if ($actor == null || !method_exists($actor, 'hasRole') || !$actor->hasRole('admin')) {
            if (request()->is('api/*')) {
                return response()->json([
                    'is_succeeded' => false,
                    'response_data' => [
                        'message' => __('message.action_is_unauthorized'),
                    ],
                    'error_description_key' => 'FORBIDDEN',
                    'error_description' => __('message.action_is_unauthorized'),
                ], 403);
            }

            abort(403, __('message.action_is_unauthorized'));
        }

        // The API route carries the id in the path; the panel posts it in the
        // body. Take the path id when there is one.
        $withdraw_id = $request->route('id') ?? $request->id;

        $withdrawrequest = WithdrawRequest::find($withdraw_id);

        if ($withdrawrequest == null) {
            if (request()->is('api/*')) {
                return response()->json([
                    'is_succeeded' => false,
                    'response_data' => [
                        'message' => __('message.not_found_entry', ['name' => __('message.withdrawrequest')]),
                    ],
                    'error_description_key' => 'Not found',
                    'error_description' => 'Withdraw request not found',
                ], 400);
            }

            return redirect()->back()->withErrors(__('message.not_found_entry', ['name' => __('message.withdrawrequest')]));
        }

        $data = $request->all();
        
        $data['user_id'] = $withdrawrequest->user_id;
        $user = User::find($withdrawrequest->user_id);
        if( $data['status'] == 1 )
        {
            $wallet = Wallet::where('user_id', $withdrawrequest->user_id)->first();
            if( $wallet != null ) {
                if( $wallet->total_amount <= $withdrawrequest->amount ) {
                    $message = __('message.wallet_balance_insufficient');
                    //return json_custom_response(['status' => false, 'message' => $message ]);
                    return response()->json([
                    'is_succeeded' => false,
                    'response_data' => [
                        'message' => $message
                        ],
                    'error_description_key' => 'Balance insufficient',
                    'error_description' => 'Not enough balance.'
                    ], 400);
                }
                try 
                {
                    DB::beginTransaction();
                    $withdrawrequest->fill($data)->update();

                    // The fee comes off the amount being withdrawn, not off
                    // the whole balance: the driver asked for this amount, and
                    // the wallet keeps the rest untouched. Before this the fee
                    // was only shown on the withdraw screen and never actually
                    // charged, so the two screens disagreed about the balance.
                    $fee_percent = (float) (SettingData('wallet', 'withdraw_fee_percentage') ?? 5);
                    if ($fee_percent < 0) {
                        $fee_percent = 0;
                    }
                    $withdraw_amount = (float) $withdrawrequest->amount;
                    $withdraw_fee = round($withdraw_amount * $fee_percent / 100, 3);
                    $withdraw_payout = round($withdraw_amount - $withdraw_fee, 3);

                    $wallet->user_id           = $withdrawrequest->user_id;
                    $wallet->total_amount      = $wallet->total_amount - $withdraw_amount;
                    $wallet->total_withdrawn   = $wallet->total_withdrawn + $withdraw_payout;
                    $wallet->currency          = $withdrawrequest->currency;
                    
                    $wallet->save();
                    
                    $wallet_history_data = [
                        'user_id'           => $withdrawrequest->user_id,
                        'type'              => 'debit',
                        'transaction_type'  => 'withdraw',
                        'amount'            => $withdraw_amount,
                        'balance'           => $wallet->total_amount,
                        'currency'          => $withdrawrequest->currency,
                        'datetime'          => date('Y-m-d H:i:s'),
                        'data'              => [
                            'withdraw_request_id' => $withdrawrequest->id,
                            'fee_percent'         => $fee_percent,
                            'fee'                 => $withdraw_fee,
                            'paid_out'            => $withdraw_payout,
                        ],
                    ];
        
                    WalletHistory::create($wallet_history_data);
                    DB::commit();
                } catch(\Exception $e) {
                    DB::rollBack();
                    return json_custom_response($e);
                }
            }
        } else {
            // WithdrawRequest data...
            $withdrawrequest->fill($request->all())->update();
        }

        $status = 'decline';
        if( $withdrawrequest->status == 1 ) {
            $status = 'approved';
            $message = __('message.withdrawrequest_approved');
        }

        if( $withdrawrequest->status == 2 ) {
            $message = __('message.withdrawrequest_declined');
        }
        $notification_data = [
            'id'   => $withdrawrequest->id,
            'type' => $status,
            'subject' => __('message.withdrawrequest'),
            'message' => $message,
        ];
        $user->notify(new CommonNotification($notification_data['type'], $notification_data));
        $message = __('message.update_form',['form' => __('message.withdrawrequest')]);

        if(request()->is('api/*')){
            //return json_message_response( $message );
            return response()->json([
            'is_succeeded' => true,
            'response_data' => [
                'message' => $message
                ],
            'error_description_key' => null,
            'error_description' => null
            ], 200);
        }

        if(request()->ajax()) {
            return json_custom_response(['status' => true, 'message' => $message ]);
        }

        if(auth()->check()){
            return redirect()->route('withdrawrequest.index')->withSuccess($message);
        }
        return redirect()->back()->withSuccess($message);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        if(env('APP_DEMO')){
            $message = __('message.demo_permission_denied');
            if(request()->ajax()) {
                return response()->json(['status' => true, 'message' => $message ]);
            }
            return redirect()->route('withdrawrequest.index')->withErrors($message);
        }
        $withdrawrequest = WithdrawRequest::find($id);
        $status = 'errors';
        $message = __('message.not_found_entry', ['name' => __('message.withdrawrequest')]);

        if($withdrawrequest != '') {
            $withdrawrequest->delete();
            $status = 'success';
            $message = __('message.delete_form', ['form' => __('message.withdrawrequest')]);
        }
        
        if(request()->is('api/*')){
            //return json_message_response( $message );
            return response()->json([
            'is_succeeded' => true,
            'response_data' => [
                'message' => $message
                ],
            'error_description_key' => null,
            'error_description' => null
            ], 200);
            
        }

        if(request()->ajax()) {
            return response()->json(['status' => true, 'message' => $message ]);
        }

        return redirect()->back()->with($status,$message);
    }

    public function userBankDetail($id)
    {
        $title = __('message.detail_form_title', [ 'form' => __('message.bank') ]);
        
        $data = UserBankAccount::where('user_id',$id)->first();
        
        return view('withdrawrequest.bankdetail', compact('title','data'));
        
    }
}
