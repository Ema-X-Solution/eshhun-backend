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
use App\Services\TwilioService;
use App\Services\FCMService;


class UserController extends Controller
{
    protected $infobipService;
    protected $whatsAppService;
    protected $twilioService;

    public function __construct(InfobipService $infobipService, WhatsAppService $whatsAppService, TwilioService $twilioService)
    {
        $this->infobipService = $infobipService;
        $this->whatsAppService = $whatsAppService;
        $this->twilioService = $twilioService;
    }
    
   public function testPush(Request $request)
    {
        // Example test data
        $FcmToken = $request->input('tokens');
        //$FcmToken = ['dp0DamLdTxKcLtVAPBgltY:APA91bEh3D04PrMlM5AsaOXmLepzwqA_k5YNtOEQ3_d6tpZhVZIWLU_c47TLDMByYHLvl2NpFD0lzW3ySgyjm-V8CP4pSRO_-7JN147iZtTcTJ0nGcpuhQk']; // You can pass an array of FCM tokens
        $title = 'Test Notification';
        $body = 'This is a test push notification';
    
        // Dummy ride request ID (mocked)
        $rideRequestId = 12345;
    
        // Call push method
        $result = FCMService::pushNotificationsToTokens(
            $FcmToken,
            $title,
            $body,
            [
                'ride_request_id' => $rideRequestId,
            ]
        );
    
        // Return response for testing
        return response()->json([
            'status' => 'Notification sent',
            'result' => $result,
            'tokens' => $FcmToken,
            'title' => $title,
            'body' => $body,
            'payload' => ['ride_request_id' => $rideRequestId],
        ]);
    }
    
    public function sendSms(Request $request)
    {
        $request->validate([
            'from' => 'required|string',
            'to' => 'required|string',
            'messageId' => 'required|string',
            'text' => 'required|string',
            'callbackData' => 'nullable|string',
            'notifyUrl' => 'nullable|url',
            'urlOptions' => 'nullable|array'
        ]);

        $response = $this->whatsAppService->sendMessage(
            $request->input('from'),
            $request->input('to'),
            $request->input('messageId'),
            $request->input('text'),
            $request->input('callbackData'),
            $request->input('notifyUrl'),
            $request->input('urlOptions', [])
        );

        return response()->json($response);
    }
    
    
    public function sendOtp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'contact_number' => 'required|digits:8',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'is_succeeded' => false,
                'response_data' => [
                    'message' => $validator->errors()->first()
                ],
                'error_description_key' => 'Validation error',
                'error_description' => $validator->errors()->first(),
            ], 422);
        }

        $user = User::where('contact_number', $request->contact_number)->first();

        if (!$user) {
            $user = User::create([
                'contact_number' => $request->contact_number,
                'user_type' => $request->user_type,
                'status' => 'pending',
            ]);
        }

        if ($user->user_type != $request->user_type) {
            return response()->json([
                'is_succeeded' => false,
                'response_data' => [
                    'message' => 'User type is different'
                ],
                'error_description_key' => null,
                'error_description' => null,
            ], 400);
        }

        $userStatus = $user->verified_otp ? 'Old User' : 'New User';
        // Review accounts keep the fixed code only while REVIEW_MODE is on.
        // Every use is logged so the bypass can be audited.
        $isReviewAccount = is_review_account($request->contact_number);
        $otp = $isReviewAccount ? (int) review_otp() : rand(1000, 9999);

        if ($isReviewAccount) {
            \Log::info('review account OTP bypass used', [
                'contact_number' => (string) $request->contact_number,
                'ip' => $request->ip(),
                'user_id' => $user->id,
            ]);
        }
        $user->otp = $otp;
        $user->otp_created_at = now();
        $user->save();

        if ($isReviewAccount) {
            return response()->json([
                'is_succeeded' => true,
                'response_data' => [
                    'user' => $userStatus,
                    'SID' => [
                        'success' => true,
                        'sid' => 'PLAY_REVIEW_ACCOUNT',
                    ],
                ],
                'error_description_key' => null,
                'error_description' => null,
            ]);
        }

        try {
            $phone = '+968' . $request->contact_number;
            $sid = $this->twilioService->sendOtpSms($phone, (string) $otp);

            return response()->json([
                'is_succeeded' => true,
                'response_data' => [
                    'user' => $userStatus,
                    'SID' => $sid
                ],
                'error_description_key' => null,
                'error_description' => null,
            ]);
        } catch (RequestException $e) {
            return response()->json([
                'is_succeeded' => false,
                'response_data' => [
                    'message' => $e->getMessage()
                ],
                'error_description_key' => 'Server error',
                'error_description' => 'Error: ' . $e->getMessage(),
            ], 500);
        }
    }
    
    public function driverCheck(Request $request)
    {
        $user = Auth::user();
        
        if($user){
        
        return response()->json([
            'is_succeeded' => true,
            'response_data' => [
                'is_verified_driver' => $user->is_verified_driver
            ],
            'error_description_key' => null,
            'error_description' => null,
            ]);
            
        }
        else{
            
             return response()->json([
            'is_succeeded' => false,
            'response_data' => [
                'message' => 'Unauthenticated'
            ],
            'error_description_key' => null,
            'error_description' => null,
            ]);
        }
            
        
    }

    // Method to verify OTP
    public function verifyOtp(Request $request)
    {
        // Validate the request inputs
        $validator = Validator::make($request->all(), [
            'contact_number' => 'required|digits:8',
            'otp' => 'required|digits:4',
        ]);
    
        // Return validation errors if validation fails
        if ($validator->fails()) {
            return response()->json([
                'is_succeeded' => false,
                'response_data' => [
                    'message' => $validator->errors()->first()
                    ],
                'error_description_key' => 'Validation error',
                'error_description' => $validator->errors()->first(),
            ], 422);
        }
        
        $isReviewBypass = is_review_account($request->contact_number)
            && (string) $request->otp === review_otp();

        if ($isReviewBypass) {
            \Log::info('review account OTP bypass used on verify', [
                'contact_number' => (string) $request->contact_number,
                'ip' => $request->ip(),
            ]);

            $user = User::where('contact_number', $request->contact_number)
            ->first();
            
        }
        else{
        $user = User::where('contact_number', $request->contact_number)
            ->where('otp', $request->otp)
            ->first();
        }
            
        // $media = DB::table('media')->where('model_id', $user->id)->where('collection_name', 'profile_image')->first();
 
        // if ($media) {
        //   $profie_url = '/storage/app/public' .$media->id. '/' .$media->file_name;
        // }else{
        //     $profie_url = null;
        // }
    
        // if (!$user) {
        //     return response()->json([
        //         'is_succeeded' => false,
        //         'response_data' => [
        //             'message' => 'Wrong otp'
        //             ],
        //         'error_description_key' => 'Invalid OTP',
        //         'error_description' => 'Invalid OTP or contact number.',
        //     ], 400);
        // }
        
        // A code is only valid for 5 minutes. A code issued before this check
        // existed has no timestamp, so it counts as expired and the user simply
        // asks for a new one.
        // Review and test accounts are exempt from the 5-minute window: the fixed
        // code has to keep working for store reviewers and manual testing. Every
        // bypass use is logged above.
        if ($user && !$isReviewBypass) {
            $issued_at = $user->otp_created_at;
            if ($issued_at === null || $issued_at->lt(now()->subMinutes(5))) {
                \Log::info('expired OTP rejected', [
                    'contact_number' => (string) $request->contact_number,
                    'issued_at' => $issued_at ? $issued_at->toDateTimeString() : null,
                    'ip' => $request->ip(),
                ]);

                return response()->json([
                    'is_succeeded' => false,
                    'response_data' => [
                        'message' => 'Wrong otp'
                    ],
                    'error_description_key' => 'Invalid OTP',
                    'error_description' => 'Invalid OTP or contact number.',
                ], 400);
            }
        }

        if (!$user) {
            return response()->json([
                'is_succeeded' => false,
                'response_data' => [
                    'message' => 'Wrong otp'
                ],
                'error_description_key' => 'Invalid OTP',
                'error_description' => 'Invalid OTP or contact number.',
            ], 400);
        }
        
        $media = DB::table('media')
            ->where('model_id', $user->id)
            ->where('collection_name', 'profile_image')
            ->first();
        
        if ($media) {
            $profie_url = '/storage/app/public' .$media->id. '/' .$media->file_name;
        } else {
            $profie_url = null;
        }

    
        $user->verified_otp = now();
        $user->save();
        
        $fcm = [
            'user_id' => $user->id,
            'device_id' => $request->device_id,
            'name' => $request->device_name,
            'token' => $request->token
        ];
        
        $exists = DB::table('user_fcm_tokens')
            ->where('user_id', $user->id)
            ->where('device_id', $request->device_id)
            ->where('token', $request->token)
            ->exists();
        
        // One device, one account: the rows left behind by whoever was signed
        // in here before are dropped, so this phone stops receiving their
        // pushes.
        if (!empty($request->device_id)) {
            DB::table('user_fcm_tokens')
                ->where('device_id', $request->device_id)
                ->where('user_id', '!=', $user->id)
                ->delete();
        }

        if (!$exists) {
            DB::table('user_fcm_tokens')->insert($fcm);
        }
    
        $token = $user->createToken('authToken')->plainTextToken;

        $userData = $user->toArray();
    
        return response()->json([
            'is_succeeded' => true,
            'response_data' => [
                'user' => $userData,
                'profile_image' => $profie_url,
                'token' => $token
            ],
            'error_description_key' => null,
            'error_description' => null,
        ]);
    }


  
    public function register(UserRequest $request)
    {
        $input = $request->all();
        $password = $input['password'];

        // Public registration only ever creates a rider. Drivers go through
        // driver-register after OTP verification; admins only from the panel.
        $userType = 'rider';

        $payload = [
            'first_name'     => $input['first_name'] ?? null,
            'last_name'      => $input['last_name'] ?? null,
            'email'          => $input['email'] ?? null,
            'contact_number' => $input['contact_number'] ?? null,
            'username'       => $input['username'] ?? ($input['email'] ?? ($input['contact_number'] ?? null)),
            'password'       => Hash::make($password),
            'user_type'      => $userType,
            'status'         => 'active',
        ];

        $payload['display_name'] = trim(($payload['first_name'] ?? '') . ' ' . ($payload['last_name'] ?? ''));
        if ($payload['display_name'] === '') {
            $payload['display_name'] = $payload['username'];
        }

        $user = User::create($payload);
        $user->assignRole($userType);

        if ($request->has('user_detail') && $request->user_detail != null) {
            $user->userDetail()->create($request->user_detail);
        }

        if ($userType === 'driver' && $user->userWallet()->doesntExist()) {
            $user->userWallet()->create(['total_amount' => 0]);
        }

        $this->storeFcmToken($user, $request);

        $token = $user->createToken('auth_token')->plainTextToken;
        $profile_image = getSingleMedia($user, 'profile_image', null);
        $user->api_token = $token;
        $user->profile_image = $profile_image;

        return response()->json([
            'is_succeeded' => true,
            'message' => __('message.save_form', ['form' => __('message.'.$userType)]),
            'response_data' => [
                'user' => $user,
                'profile_image' => $profile_image,
                'token' => $token,
            ],
            'data' => $user,
            'error_description_key' => null,
            'error_description' => null,
        ]);
    }

    public function driverRegister(DriverRequest $request)
    {
        // The phone and OTP flow already created the account before this screen,
        // so a password is optional here and only stored when one is sent.
        $validator = Validator::make($request->all(), [
            'contact_number' => 'required|max:20',
            'password' => 'nullable|string|min:6',
            'email' => 'nullable|email',
            'first_name' => 'nullable|string',
            'last_name' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'is_succeeded' => false,
                'response_data' => [
                    'message' => $validator->errors()->first(),
                ],
                'error_description_key' => 'Validation error',
                'error_description' => $validator->errors()->first(),
            ], 422);
        }

        // Only the profile fields this screen owns. Role, status, verification
        // and availability are the server's to set: the request used to be
        // written straight onto the user, so a driver could register itself as
        // verified, active, or an admin.
        $input = $request->only([
            'first_name', 'last_name', 'email', 'contact_number',
            'address', 'gender', 'service_id', 'profile_image',
        ]);

        $input = array_filter($input, function ($value) {
            return $value !== null && $value !== '';
        });

        $input['user_type'] = 'driver';
        $input['display_name'] = trim(($request->first_name ?? '') . ' ' . ($request->last_name ?? ''));
        $input['is_available'] = 1;

        if (!empty($request->password)) {
            $input['password'] = Hash::make($request->password);
        }

        // The route is authenticated, so the account being completed is the one
        // the token belongs to. The posted contact_number can no longer choose
        // whose profile is written.
        $user = $request->user();

        if ($user == null) {
            return response()->json([
                'is_succeeded' => false,
                'response_data' => [
                    'message' => 'Unauthenticated.',
                ],
                'error_description_key' => 'Unauthenticated',
                'error_description' => 'Unauthenticated.',
            ], 401);
        }

        // A rider completing driver registration starts pending until the
        // panel approves them, which is what this endpoint did before. An
        // existing driver re-sending the form keeps the status they have.
        if ($user->user_type !== 'driver') {
            $input['status'] = 'pending';
        }

        // A username is set once, when the account has none. Overwriting an
        // existing one would rename an account that may already be in use.
        if (empty($user->username)) {
            $input['username'] = $request->username ?? ($request->email ?? $request->contact_number);
        }

        $user->update($input);

        if (!$user->hasRole($input['user_type'])) {
            $user->assignRole($input['user_type']);
        }

        if ($request->has('user_detail') && $request->user_detail != null) {
            $user->userDetail()->create($request->user_detail);
        }

        if ($request->filled('bank_name') || $request->filled('account_number')) {
            DB::table('user_bank_accounts')->insert([
                'user_id' => $user->id,
                'bank_name' => $request->bank_name,
                'bank_code' => $request->bank_code,
                'account_holder_name' => $request->account_holder_name,
                'account_number' => $request->account_number,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        if ($user->userWallet()->doesntExist()) {
            $user->userWallet()->create(['total_amount' => 0]);
        }

        $this->storeFcmToken($user, $request);

        $token = $user->createToken('auth_token')->plainTextToken;
        $user->api_token = $token;
        $user->is_verified_driver = (int) $user->is_verified_driver;
        $user->profile_image = getSingleMedia($user, 'profile_image', null);

        $bankDetails = DB::table('user_bank_accounts')
            ->where('user_id', $user->id)
            ->first();

        return response()->json([
            'is_succeeded' => true,
            'response_data' => [
                'message' => __('message.save_form', ['form' => __('message.driver')]),
                'user' => $user,
                'data' => $user,
                'token' => $token,
                'bank' => $bankDetails,
            ],
            'error_description_key' => null,
            'error_description' => null,
        ], 200);
    }
    
    


    public function login(Request $request)
    {
        if (Auth::attempt([
            'email' => request('email'),
            'password' => request('password'),
            'user_type' => request('user_type'),
        ])) {
            $user = Auth::user();

            if ($user->status == 'banned') {
                $message = __('message.account_banned');
                return json_message_response($message, 400);
            }

            if (request('player_id') != null) {
                $user->player_id = request('player_id');
            }

            if (request('fcm_token') != null) {
                $user->fcm_token = request('fcm_token');
            }

            $user->save();

            $success = $user;
            $success['api_token'] = $user->createToken('auth_token')->plainTextToken;
            $success['profile_image'] = getSingleMedia($user, 'profile_image', null);
            $is_verified_driver = false;
            if ($user->user_type == 'driver') {
                $is_verified_driver = $user->is_verified_driver;
            }
            $success['is_verified_driver'] = (int) $is_verified_driver;
            unset($success['media']);

            return json_custom_response(['data' => $success], 200);
        }

        $message = __('auth.failed');
        return json_message_response($message, 400);
    }

    protected function storeFcmToken(User $user, Request $request): void
    {
        if (!$request->filled('token') && !$request->filled('fcm_token')) {
            return;
        }

        $token = $request->input('token', $request->input('fcm_token'));
        $deviceId = $request->input('device_id');

        $query = DB::table('user_fcm_tokens')->where('user_id', $user->id)->where('token', $token);
        if ($deviceId) {
            $query->where('device_id', $deviceId);
        }

        if (!$query->exists()) {
            DB::table('user_fcm_tokens')->insert([
                'user_id' => $user->id,
                'device_id' => $deviceId,
                'name' => $request->input('device_name'),
                'token' => $token,
            ]);
        }
    }

    public function changePassword(Request $request){
        $user = User::where('id',Auth::user()->id)->first();

        if($user == "") {
            $message = __('message.user_not_found');
            return json_message_response($message,400);   
        }
           
        $hashedPassword = $user->password;

        $match = Hash::check($request->old_password, $hashedPassword);

        $same_exits = Hash::check($request->new_password, $hashedPassword);
        if ($match)
        {
            if($same_exits){
                $message = __('message.old_new_pass_same');
                return json_message_response($message,400);
            }

			$user->fill([
                'password' => Hash::make($request->new_password)
            ])->save();
            
            $message = __('message.password_change');
            return json_message_response($message,200);
        }
        else
        {
            $message = __('message.valid_password');
            return json_message_response($message,400);
        }
    }

    // public function updateProfile(UserRequest $request)
    // {   
    //     $user = Auth::user();
    //     if($request->has('id') && !empty($request->id)){
    //         $user = User::where('id',$request->id)->first();
    //     }
    //     if($user == null){
    //         return json_message_response(__('message.no_record_found'),400);
    //     }

    //     $user->fill($request->all())->update();

    //     if(isset($request->profile_image) && $request->profile_image != null ) {
    //         $user->clearMediaCollection('profile_image');
    //         $user->addMediaFromRequest('profile_image')->toMediaCollection('profile_image');
    //     }

    //     $user_data = User::find($user->id);
        
    //     if($user_data->userDetail != null && $request->has('user_detail') ) {
    //         $user_data->userDetail->fill($request->user_detail)->update();
    //     } else if( $request->has('user_detail') && $request->user_detail != null ) {
    //         $user_data->userDetail()->create($request->user_detail);
    //     }
        
    //     if($user_data->userBankAccount != null && $request->has('user_bank_account')) {
    //         $user_data->userBankAccount->fill($request->user_bank_account)->update();
    //     } else if( $request->has('user_bank_account') && $request->user_bank_account != null ) {
    //         $user_data->userBankAccount()->create($request->user_bank_account);
    //     }
        
    //     $message = __('message.updated');
    //     // $user_data['profile_image'] = getSingleMedia($user_data,'profile_image',null);
    //     unset($user_data['media']);

    //     if( $user_data->user_type == 'driver') {
    //         $user_resource = new DriverResource($user_data);
    //     } else {
    //         $user_resource = new UserResource($user_data);
    //     }

    //     $response = [
    //         'data' => $user_resource,
    //         'message' => $message
    //     ];
    //     return json_custom_response( $response );
    // }
    
    /**
     * The signed-in user's own profile.
     *
     * This is the read side of update-profile: the app opens the profile and
     * the bank screens with this call instead of keeping its own copy of the
     * account. The account comes from the token, never from the request, and
     * the driver payload already carries the bank account.
     */
    public function profile(Request $request)
    {
        $user = Auth::user();

        if ($user === null) {
            return response()->json([
                'is_succeeded' => false,
                'response_data' => [
                    'message' => 'Unauthenticated',
                ],
                'error_description_key' => 'unauthenticated',
                'error_description' => 'User is not authenticated',
            ], 401);
        }

        $user->load(['userDetail', 'userBankAccount']);

        $user_resource = $user->user_type === 'driver'
            ? new DriverResource($user)
            : new UserResource($user);

        return json_custom_response([
            'is_succeeded' => true,
            'response_data' => [
                'user' => $user_resource,
            ],
            'error_description_key' => null,
            'error_description' => null,
        ]);
    }

    public function updateProfile(Request $request)
    {
        // A profile update only ever touches the authenticated account.
        $user = Auth::user();
    
        // If the user is not found, return a 'no record found' response
        if ($user === null) {
            return response()->json([
                'is_succeeded' => false,
                'response_data' => [
                    'message' => 'No registered user'
                    ],
                'error_description_key' => 'User not found',
                'error_description' => 'User id does not match.',
            ], 400);
            //return json_message_response(__('message.no_record_found'), 400);
        }
        
        if ($request->filled('first_name') || $request->filled('last_name')) {
            $firstName = $request->first_name ?? $user->first_name;
            $lastName  = $request->last_name ?? $user->last_name;
     
            $data['display_name'] = trim($firstName . ' ' . $lastName);
        }
    
        $user->fill($data)->save();
    
        // Update user fields
        $user->fill($request->except([
            'profile_image', 'user_detail', 'user_bank_account',
            'id', 'user_type', 'status', 'is_verified_driver',
            'service_id', 'fleet_id', 'password', 'otp', 'email_verified_at',
        ]))->save();
    
        // Handle profile image upload
        if ($request->hasFile('profile_image')) {
            $user->clearMediaCollection('profile_image');
            $user->addMediaFromRequest('profile_image')->toMediaCollection('profile_image');
        }
    
        // Update or create user details
        if ($request->has('user_detail')) {
            if ($user->userDetail) {
                $user->userDetail->fill($request->user_detail)->save();
            } else {
                $user->userDetail()->create($request->user_detail);
            }
        }
    
        // Update or create user bank account
        if ($request->has('user_bank_account')) {
            if ($user->userBankAccount) {
                $user->userBankAccount->fill($request->user_bank_account)->save();
            } else {
                $user->userBankAccount()->create($request->user_bank_account);
            }
        }
    
        // Prepare the response message and data
        $message = __('message.updated');
        $user->load(['userDetail', 'userBankAccount']); // Reload user with relations
    
        // Load appropriate resource
        $user_resource = $user->user_type === 'driver' ? new DriverResource($user) : new UserResource($user);
    
        // Return the custom JSON response
        return json_custom_response([
            'is_succeeded' => true,
            'response_data' => [
                'user' => $user_resource,
            ],
            'error_description_key' => null,
            'error_description' => null,
        ]);
    }


    public function logout(Request $request)
    {
        $user = Auth::user();

        if($request->is('api*')){
            // The old code nulled whatever column name arrived in ?clear=,
            // which let a caller blank any field on their own row.

            // Signing out must stop this device's pushes for this account, or
            // the phone keeps receiving them after the account is gone from it.
            $user->player_id = null;
            $user->fcm_token = null;
            $user->save();

            DB::table('user_fcm_tokens')->where('user_id', $user->id)->delete();

            $user->currentAccessToken()->delete();
            
            return response()->json([
            'is_succeeded' => true,
            'response_data' => $user,
            'error_description_key' => null,
            'error_description' => null,
            ]);
            //return json_message_response('Logout successfully');
        }
    }

    public function forgetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $response = Password::sendResetLink(
            $request->only('email')
        );

        return $response == Password::RESET_LINK_SENT
            ? response()->json(['message' => __($response), 'status' => true], 200)
            : response()->json(['message' => __($response), 'status' => false], 400);
    }
    
    public function socialLogin(Request $request)
    {
        $input = $request->all();

        if($input['login_type'] === 'mobile'){
            $user_data = User::where('username', $input['username'])->where('login_type','mobile')->first();
        } else {
            $user_data = User::where('email',$input['email'])->first();
        }
        
        if( $user_data != null ) {
            if( !in_array($user_data->user_type, ['admin',request('user_type')] )) {
                $message = __('auth.failed');
                return json_message_response($message,400);
            }

            if( $user_data->status == 'banned' ) {
                $message = __('message.account_banned');
                return json_message_response($message,400);
            }
        
            if( !isset($user_data->login_type) || $user_data->login_type  == '' )
            {
                if($request->login_type === 'google')
                {
                    $message = __('validation.unique',['attribute' => 'email' ]);
                } else {
                    $message = __('validation.unique',['attribute' => 'username' ]);
                }
                return json_message_response($message,400);
            }
            $message = __('message.login_success');
        } else {

            if($request->login_type === 'google')
            {
                $key = 'email';
                $value = $request->email;
            } else {
                $key = 'username';
                $value = $request->username;
            }

            if($request->login_type === 'mobile' && $user_data == null ){
                $otp_response = [
                    'status' => true,
                    'is_user_exist' => false
                ];
                return json_custom_response($otp_response);
            }
            
            $validator = Validator::make($input,[
                'email' => 'required|email|unique:users,email',
                'username'  => 'required|unique:users,username',
                'contact_number' => 'max:20|unique:users,contact_number',
            ]);

            if ( $validator->fails() ) {
                $data = [
                    'status' => false,
                    'message' => $validator->errors()->first(),
                    'all_message' =>  $validator->errors()
                ];
    
                return json_custom_response($data, 422);
            }

            $password = !empty($input['accessToken']) ? $input['accessToken'] : $input['email'];

            // A social sign-up creates a rider and nothing else. The request
            // used to be written straight into the users table, so it could
            // choose its own role (admin included), status and verification.
            $user = User::create([
                'first_name'     => $request->first_name,
                'last_name'      => $request->last_name,
                'email'          => $request->email,
                'username'       => $request->username,
                'contact_number' => $request->contact_number,
                'login_type'     => $request->login_type,
                'display_name'   => trim(($request->first_name ?? '') . ' ' . ($request->last_name ?? '')),
                'password'       => Hash::make($password),
                'user_type'      => 'rider',
            ]);
            if($user->userWallet == null) {
                $user->userWallet()->create(['total_amount' => 0 ]);
            }
            $user->assignRole('rider');

            $user_data = User::where('id',$user->id)->first();
            $message = __('message.save_form',['form' => 'rider' ]);
        }

        $user_data['api_token'] = $user_data->createToken('auth_token')->plainTextToken;
        $user_data['profile_image'] = getSingleMedia($user_data, 'profile_image', null);

        $is_verified_driver = false;
        if($user_data->user_type == 'driver') {
            $is_verified_driver = $user_data->is_verified_driver; // DriverDocument::verifyDriverDocument($user_data->id);
        }
        $user_data['is_verified_driver'] = (int) $is_verified_driver;
        $response = [
            'status' => true,
            'message' => $message,
            'data' => $user_data
        ];
        return json_custom_response($response);
    }

    public function updateUserStatus(Request $request)
    {
        // A user may only change their own status/availability/location.
        $user_id = auth()->id();
        
        $user = User::where('id',$user_id)->first();

        if($user == "") {
            $message = __('message.user_not_found');
            //return json_message_response($message,400);
            return response()->json([
                'is_succeeded' => false,
                'response_data' => [
                    'message' => 'User not found'
                    ],
                'error_description_key' => 'User not found',
                'error_description' => 'User id does not match.'
            ], 400);
        }
        // A user may change whether they are online, available and where they
        // are. Status is not theirs to set freely: the app's online/offline
        // toggle is the only legitimate writer, so only that pair is accepted,
        // and only for an account that is already active or inactive. A banned
        // or pending account cannot lift its own status.
        if ($request->has('status')) {
            $requested = $request->status;

            if (in_array($user->status, ['active', 'inactive'], true)
                && in_array($requested, ['active', 'inactive'], true)) {
                $user->status = $requested;
            }
        }
        if($request->has('is_online')) {
            $user->is_online = $request->is_online;
        }
        if($request->has('is_available')) {
            $user->is_available = $request->is_available;
        }
        if($request->has('latitude')) {
            $user->latitude = $request->latitude;
        }
        if($request->has('longitude')) {
            $user->longitude = $request->longitude;
        }
        if($request->has('latitude') && $request->has('longitude') ) {
            $user->last_location_update_at = date('Y-m-d H:i:s');
        }
        if($request->has('player_id')) {
            $user->player_id = $request->player_id;
        }
        $user->save();

        if( $user->user_type == 'driver') {
            $user_resource = new DriverResource($user);
        } else {
            $user_resource = new UserResource($user);
        }
        $message = __('message.update_form',['form' => __('message.status') ]);
        $response = [
            'data' => $user_resource,
            'message' => $message
        ];
        //return json_custom_response($response);
        return response()->json([
                'is_succeeded' => true,
                'response_data' => $user_resource,
                'error_description_key' => null,
                'error_description' => null
            ], 200);
    }

    public function updateAppSetting(Request $request)
    {
        $data = $request->all();
        AppSetting::updateOrCreate(['id' => $request->id],$data);
        $message = __('message.save_form',['form' => __('message.app_setting') ]);
        $response = [
            'data' => AppSetting::first(),
            'message' => $message
        ];
        return json_custom_response($response);
    }

    public function getAppSetting(Request $request)
    {
        if($request->has('id') && isset($request->id)){
            $data = AppSetting::where('id',$request->id)->first();
        } else {
            $data = AppSetting::first();
        }

        return json_custom_response($data);
    }

    public function deleteUserAccount(Request $request)
    {
        $id = auth()->id();
        $user = User::where('id', $id)->first();
        $message = __('message.not_found_entry',['name' => __('message.account') ]);

        if( $user != '' ) {
            $user->delete();
            $message = __('message.account_deleted');
        }
        
        //return json_custom_response(['message'=> $message, 'status' => true]);
        return response()->json([
                'is_succeeded' => true,
                'response_data' => [
                    'message' => 'Account deleted'
                    ],
                'error_description_key' => null,
                'error_description' => null
            ], 200);
    }
    
    public function getLocation($id)
    {
        $current_user = auth()->user();

        $user = DB::table('users')->where('id', $id)->first();

        if (!$user) {
            return response()->json(['message' => 'User not found'], 404);
        }

        // A user may read their own location, and a rider and driver on the same
        // active ride may read each other's location.
        $is_self = (int) $user->id === (int) $current_user->id;

        $is_ride_partner = false;
        if (!$is_self) {
            $is_ride_partner = DB::table('ride_requests')
                ->whereIn('status', ['accepted', 'in_progress'])
                ->where(function ($q) use ($current_user, $user) {
                    $q->where(function ($q2) use ($current_user, $user) {
                        $q2->where('rider_id', $current_user->id)->where('driver_id', $user->id);
                    })->orWhere(function ($q2) use ($current_user, $user) {
                        $q2->where('driver_id', $current_user->id)->where('rider_id', $user->id);
                    });
                })
                ->exists();
        }

        if (!$is_self && !$is_ride_partner) {
            return response()->json([
                'is_succeeded' => false,
                'response_data' => null,
                'error_description_key' => 'FORBIDDEN',
                'error_description' => 'You are not allowed to read this location.',
            ], 403);
        }

        $user_location = [
            'user_lat' => $user->latitude,
            'user_lan' => $user->longitude,
        ];

        return response()->json([
                'is_succeeded' => true,
                'response_data' => [
                    'location' => $user_location
                    ],
                'error_description_key' => null,
                'error_description' => null
            ], 200);
    }

    public function updateLocation(Request $request)
    {
        $current_user = auth()->user();

        // A user may only move their own location; user_id in the request is ignored.
        $user = DB::table('users')->where('id', $current_user->id)->first();

        if (!$user) {
            return response()->json(['message' => 'User not found'], 404);
        }
        
        
        // Update user location
        DB::table('users')
            ->where('id', $current_user->id)
            ->update([
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
            ]);
        
        // Return updated location
        $user_location = [
            'user_lat' => $request->latitude,
            'user_lan' => $request->longitude,
        ];
        
        return response()->json([
            'is_succeeded' => true,
            'response_data' => [
                'location' => $user_location
            ],
            'error_description_key' => null,
            'error_description' => null
        ], 200);

        
    }
    
    public function updateBank(Request $request)
    {
        $current_user = auth()->user();

        // The account being changed is always the authenticated user's own.
        $user_id = $current_user->id;

        $validator = Validator::make($request->all(), [
            'bank_name' => 'required|string|max:100',
            'account_holder_name' => 'required|string|max:150',
            'account_number' => 'required|string|max:40',
            'bank_code' => 'nullable|string|max:50',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'is_succeeded' => false,
                'response_data' => [
                    'message' => $validator->errors()->first()
                ],
                'error_description_key' => 'Validation error',
                'error_description' => $validator->errors()->first(),
            ], 422);
        }

        $before = DB::table('user_bank_accounts')->where('user_id', $user_id)->first();

        $values = [
            'bank_name' => $request->bank_name,
            'bank_code' => $request->bank_code,
            'account_holder_name' => $request->account_holder_name,
            'account_number' => $request->account_number,
            'updated_at' => now(),
        ];

        // A driver who has never saved bank details has no row yet, and the
        // old code only ever ran an UPDATE, so the first save reported
        // "No changes made or account not found" and nothing was stored.
        if ($before) {
            DB::table('user_bank_accounts')->where('user_id', $user_id)->update($values);
        } else {
            DB::table('user_bank_accounts')->insert($values + [
                'user_id' => $user_id,
                'created_at' => now(),
            ]);
        }

        // Re-saving the same details is a success too. MySQL reports zero
        // affected rows when nothing changed, which used to come back as an
        // error even though the stored account was exactly what was asked for.
        \Log::info('bank account changed', [
            'user_id' => $user_id,
            'changed_by' => $current_user->id,
            'had_account_before' => $before ? true : false,
            'previous_bank_name' => $before->bank_name ?? null,
            'new_bank_name' => $request->bank_name,
            'new_account_last4' => substr(preg_replace('/\D/', '', (string) $request->account_number), -4),
            'ip' => $request->ip(),
        ]);

        $saved = DB::table('user_bank_accounts')->where('user_id', $user_id)->first();

        return response()->json([
            'is_succeeded' => true,
            'response_data' => [
                'message' => 'Bank account updated successfully',
                'bank' => $saved,
            ],
            'error_description_key' => null,
            'error_description' => null,
        ], 200);
    }
    
    
    
}
