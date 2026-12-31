<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ComplaintComment;
use App\Http\Resources\ComplaintCommentResource;
use App\Notifications\RideNotification;
use App\Notifications\CommonNotification;
use App\Models\User;

class ComplaintCommentController extends Controller
{
    public function getList(Request $request)
    {
        $comment = ComplaintComment::query();

        $current_user = auth()->user();

        if ($current_user == null) {
            return response()->json([
                'is_succeeded' => false,
                'response_data' => [
                    'message' => __('message.action_is_unauthorized'),
                ],
                'error_description_key' => 'UNAUTHENTICATED',
                'error_description' => __('message.action_is_unauthorized'),
            ], 401);
        }

        // An admin reads every thread. Everyone else only reads comments on
        // the complaints they are party to; without this the list handed out
        // every conversation on the platform.
        $isAdmin = method_exists($current_user, 'hasRole') && $current_user->hasRole('admin');

        if (!$isAdmin) {
            $comment->whereHas('complaint', function ($q) use ($current_user) {
                $q->where('rider_id', $current_user->id)
                  ->orWhere('driver_id', $current_user->id);
            });
        }

        $comment->when(request('complaint_id'), function ($q) {
            return $q->where('complaint_id', request('complaint_id'));
        });
        
        if( $request->has('status') && isset($request->status) ) {
            $comment = $comment->where('status',request('status'));
        }
        
        $per_page = config('constant.PER_PAGE_LIMIT');
        if( $request->has('per_page') && !empty($request->per_page)){
            if(is_numeric($request->per_page))
            {
                $per_page = $request->per_page;
            }
            if($request->per_page == -1 ){
                $per_page = $comment->count();
            }
        }

        $comment = $comment->orderBy('id', 'desc')->paginate($per_page);
        $items = ComplaintCommentResource::collection($comment);

        if(count($current_user->unreadNotifications) > 0 ) {
            $current_user->unreadNotifications->where('data.complaint_id',request('complaint_id'))->markAsRead();
        }
        $response = [
            'pagination' => json_pagination_response($items),
            'data' => $items,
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