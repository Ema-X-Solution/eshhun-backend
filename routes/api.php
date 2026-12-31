<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers;
use App\Http\Controllers\API;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/
Route::get('/test',[API\AllController::class, 'test']);
Route::get('get/wallet',[API\AllController::class, 'getWallet']);


Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});


Route::post('send-otp',[API\UserController::class, 'sendOtp'])->middleware('throttle:otp-send');
Route::post('verify-otp',[API\UserController::class, 'verifyOtp'])->middleware('throttle:otp-verify');

// test/push is gone from the public routes: it pushed to any token a caller named.


Route::post('register',[API\UserController::class, 'register']);
Route::post('login',[API\UserController::class,'login']);
Route::post('forget-password',[ API\UserController::class,'forgetPassword']);
Route::post('social-login',[ API\UserController::class, 'socialLogin' ]);


//Route::post('update-profile', [ API\UserController::class, 'updateProfile']);


Route::get('document-list', [ API\DocumentController::class, 'getList' ] );

Route::get('service-list', [ API\ServiceController::class, 'getList' ]);

Route::get('get-service', [ API\ServiceController::class, 'getService' ]);

Route::get('get-sub-service/{id}', [ API\ServiceController::class, 'getServiceSub' ]);

Route::get('riderequest-load-type/{id}', [ API\RideRequestController::class, 'loadType' ] );



// Every call bills a Google distance-matrix request, so it is rate limited.
Route::post('estimate-price-time', [ API\ServiceController::class, 'estimatePriceTime' ])->middleware('throttle:60,1');
Route::get('appsetting', [ API\DashboardController::class, 'appsetting'] );
Route::get('near-by-driver',[ App\Http\Controllers\HomeController::class, 'driverListMap' ]);

//need middleware in future


Route::get('payment/cancelled-payment', [API\PaymentController::class, 'handleCancelledPayment'])->name('api.payment.cancelled-payment');


Route::group(['middleware' => ['auth:sanctum']], function () {
    Route::post('update/location',[API\UserController::class, 'updateLocation']);
    Route::get('get/location/{id}',[API\UserController::class, 'getLocation']);
    Route::post('update/bank-detail',[API\UserController::class, 'updateBank']);
    Route::get('riderequest/list/{id}', [ API\RideRequestController::class, 'getRide' ] );
    Route::match(['get', 'post'],'payment/successful-payment/{id}', [API\PaymentController::class, 'handleSuccessfulPayment'])->name('api.payment.successful-payment');
    Route::get('cancel/riderequest/{id}', [ API\RideRequestController::class, 'cancelRide' ] );
    Route::get('/payment/details/{ride_request_id}', [API\PaymentController::class, 'getPaymentDetails']);
    Route::get('save-payment/{id}', [ API\PaymentController::class, 'paymentSave'] );

    Route::post('check/driver',[API\UserController::class, 'driverCheck']);

    Route::post('driver-register',[API\UserController::class, 'driverRegister']);

    Route::post('send-sms',[API\UserController::class, 'sendSms']);

    Route::get('driver-document-list', [ API\DriverDocumentController::class, 'getList' ] );
    Route::post('driver-document-save', [ App\Http\Controllers\DriverDocumentController::class, 'store' ] );
    Route::post('driver-document-update/{id}', [ App\Http\Controllers\DriverDocumentController::class, 'update' ] );
    Route::post('driver-document-delete/{id}', [ App\Http\Controllers\DriverDocumentController::class, 'destroy' ] );

    Route::post('verify-coupon', [ API\RideRequestController::class, 'verifyCoupon'] );
    Route::post('save-riderequest', [ App\Http\Controllers\RideRequestController::class, 'store'] );
    Route::post('riderequest-update/{id}', [ App\Http\Controllers\RideRequestController::class, 'update' ] );
    Route::get('riderequest-list', [ API\RideRequestController::class, 'getList'] );
    Route::get('riderequest-available', [ API\RideRequestController::class, 'availableRides'] );
    Route::get('riderequest-detail', [ API\RideRequestController::class, 'getDetail'] );
    Route::post('riderequest-delete/{id}', [ App\Http\Controllers\RideRequestController::class, 'destroy' ] );
    Route::get('coupon-list', [ API\CouponController::class, 'getList'] );
    


    Route::post('riderequest-respond', [ App\Http\Controllers\RideRequestController::class, 'acceptRideRequest' ] );
    Route::post('complete-riderequest', [ API\RideRequestController::class, 'completeRideRequest' ] );

    Route::get('wallet-detail', [ API\WalletController::class, 'getWallatDetail'] );
    // save-wallet is gone from the app API: it could add balance from a
    // request. Wallet balances move through payments, refunds and withdrawals.
    Route::get('wallet-list', [ API\WalletController::class, 'getList'] );
    Route::post('notification-list', [ API\NotificationController::class, 'getList'] );

    Route::get('payment-gateway-list', [ API\PaymentGatewayController::class, 'getList'] );

    Route::get('sos-list', [ API\SosController::class, 'getList'] );
    Route::post('save-sos', [ App\Http\Controllers\SosController::class, 'store'] );
    Route::post('sos-update/{id}', [ App\Http\Controllers\SosController::class, 'update' ] );
    Route::post('sos-delete/{id}', [ App\Http\Controllers\SosController::class, 'destroy'] );
    Route::post('admin-sos-notify', [ API\SosController::class, 'adminSosNotify'] );

    Route::post('save-ride-rating', [ API\RideRequestController::class, 'rideRating'] );
    
   


    Route::get('withdrawrequest-list', [ API\WithdrawRequestController::class, 'getList'] );
    Route::post('save-withdrawrequest', [ App\Http\Controllers\WithdrawRequestController::class, 'store'] );
    Route::post('update-status/{id}', [ App\Http\Controllers\WithdrawRequestController::class, 'updateStatus' ] );

    Route::post('save-complaint', [ App\Http\Controllers\ComplaintController::class, 'store'] );
    Route::post('update-complaint/{id}', [ App\Http\Controllers\ComplaintController::class, 'update'] );

    Route::get('complaintcomment-list', [ API\ComplaintCommentController::class, 'getList'] );
    Route::post('save-complaintcomment', [ App\Http\Controllers\ComplaintCommentController::class, 'store'] );
    Route::post('update-complaintcomment/{id}', [ App\Http\Controllers\ComplaintCommentController::class, 'update' ] );

    Route::get('admin-dashboard', [ API\DashboardController::class, 'adminDashboard'] );
    Route::get('rider-dashboard', [ API\DashboardController::class, 'riderDashboard'] );

    Route::get('current-riderequest', [ API\DashboardController::class, 'currentRideRequest'] );

    Route::post('earning-list', [ API\PaymentController::class, 'DriverEarningList'] );
    
    Route::get('profile', [ API\UserController::class, 'profile']);
    Route::post('update-profile', [ API\UserController::class, 'updateProfile']);
    Route::post('change-password',[ API\UserController::class, 'changePassword']);
    Route::post('update-user-status', [ API\UserController::class, 'updateUserStatus']);
    
    Route::post('delete-user-account', [ API\UserController::class, 'deleteUserAccount']);

    Route::get('additional-fees-list', [ API\AdditionalFeesController::class, 'getList'] );
    Route::get('logout',[ API\UserController::class, 'logout']);
});

Route::get('place-autocomplete-api', [ API\RideRequestController::class, 'placeAutoComplete' ] );
Route::get('place-detail-api', [ API\RideRequestController::class, 'placeDetail' ] );
