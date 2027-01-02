<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Service;
use App\Models\Region;
use Grimzy\LaravelMysqlSpatial\Types\Point;
use App\Http\Resources\ServiceResource;
use App\Http\Resources\EstimateServiceResource;
use App\Http\Requests\ETARequest;
use App\Models\Coupon;
use DB;
use Illuminate\Support\Facades\Log;

class ServiceController extends Controller
{
    public function getList(Request $request)
    {
        $service = Service::query();

        $service->when(request('region_id'), function ($q) {
            return $q->where('region_id', request('region_id'));
        });

        $service->when(request('name'), function ($q) {
            return $q->where('name', 'LIKE', '%' . request('name') . '%');
        });

        if( $request->has('latitude') && isset($request->latitude) && $request->has('longitude') && isset($request->longitude) )
        {
            $point = new Point($request->latitude, $request->longitude);
            
            $service->whereHas('region',function ($q) use($point) {
                $q->where('status', 1)->contains('coordinates', $point);
            });
        }

        $per_page = config('constant.PER_PAGE_LIMIT');
        if( $request->has('per_page') && !empty($request->per_page)){
            if(is_numeric($request->per_page))
            {
                $per_page = $request->per_page;
            }
            if($request->per_page == -1 ){
                $per_page = $service->count();
            }
        }

        $service = $service->orderBy('name','asc')->paginate($per_page);
        $items = ServiceResource::collection($service);

        $response = [
            'pagination' => json_pagination_response($items),
            'data' => $items,
        ];
        
        return json_custom_response($response);
    }
    
    public function getService()
    {
        $services = DB::table('services')
        ->whereNull('parent_id')
        ->leftJoin('media', function($join) {
            $join->on('media.model_id', '=', 'services.id')
                 ->where('media.model_type', '=', 'App\Models\Service');
        })
        ->select('services.*', 'media.id as media_id', 'media.file_name') // Assuming file_name is stored in media
        ->get();

        $services = $services->map(function($service) {
            if ($service->media_id && $service->file_name) {
                $service->image_url = url("storage/app/public/{$service->media_id}/{$service->file_name}");
            } else {
                $service->image_url = null;
            }
            return $service;
        });
    
        // return response()->json([
        //     'status' => 'success',
        //     'data' => $services
        // ], 200);
        
        return response()->json([
        'is_succeeded' => true,
        'response_data' => $services,
        'error_description_key' => null,
        'error_description' => null
        ], 200);
        
    }
    public function getServiceSub($id)
    {
        $services = DB::table('services')
        ->where('services.parent_id', $id)
        ->leftJoin('media', function($join) {
            $join->on('media.model_id', '=', 'services.id')
                 ->where('media.model_type', '=', 'App\Models\Service');
        })
        ->select('services.*', 'media.id as media_id', 'media.file_name') // Assuming file_name is stored in media
        ->get();

        $services = $services->map(function($service) {
            if ($service->media_id && $service->file_name) {
                $service->image_url = url("storage/app/public/{$service->media_id}/{$service->file_name}");
            } else {
                $service->image_url = null;
            }
            return $service;
        });
    
        // return response()->json([
        //     'status' => 'success',
        //     'data' => $services
        // ], 200);
        
        return response()->json([
        'is_succeeded' => true,
        'response_data' => $services,
        'error_description_key' => null,
        'error_description' => null
        ], 200);
    }
  

    
    // public function estimatePriceTime(ETARequest $request)
    // {
    //     $service = Service::query();

    //     $service->when(request('region_id'), function ($q) {
    //         return $q->where('region_id', request('region_id'));
    //     });

    //     $service->when(request('id'), function ($q) {
    //         return $q->where('id', request('id'));
    //     });

    //     if( $request->has('pick_lat') && isset($request->pick_lat) && $request->has('pick_lng') && isset($request->pick_lng) )
    //     {
    //         $point = new Point($request->pick_lat, $request->pick_lng);
            
    //         $service->whereHas('region',function ($q) use($point) {
    //             $q->where('status', 1)->contains('coordinates', $point);
    //         });
    //     }
        
    //     if( $request->has('coupon_code') && request('coupon_code') != null ) {
    //         $response = verify_coupon_code(request('coupon_code'));

    //         if($response['status'] != 200)
    //         {
    //             //return json_custom_response($response, $response['status']);
    //             return response()->json([
    //             'is_succeeded' => true,
    //             'response_data' => [
    //                 'response' => $response,
    //                 'status' => $response['status']
    //             ],
    //             'error_description_key' => null,
    //             'error_description' => null
    //             ], 200);
    //         }
    //     }
        
    //     $per_page = config('constant.PER_PAGE_LIMIT');
    //     if( $request->has('per_page') && !empty($request->per_page)){
    //         if(is_numeric($request->per_page))
    //         {
    //             $per_page = $request->per_page;
    //         }
    //         if($request->per_page == -1 ){
    //             $per_page = $service->count();
    //         }
    //     }

    //     $service = $service->orderBy('name','asc')->paginate($per_page);

    //     $place_details = mighty_get_distance_matrix(request('pick_lat'), request('pick_lng'), request('drop_lat'), request('drop_lng'));
    //     // distance in meter
    //     $dropoff_distance_in_meters = distance_value_from_distance_matrix($place_details);
        
    //     $distance_in_unit = 0;
    //     if ($dropoff_distance_in_meters) {
    //         // Region->distance_unit == km ( convert meter to km )
    //         $distance_in_unit = $dropoff_distance_in_meters / 1000;
    //         // echo $dropoff_distance_in_meters;
    //     }
    //     $dropoff_time_in_seconds = duration_value_from_distance_matrix($place_details);
    //     // find driver

    //     $coupon_code = request('coupon_code');
        
    //     $coupon = Coupon::where('code', $coupon_code)->first();
    //     // dd($coupon);
    //     $status = isset($coupon_code) ? 400 : 200;
    //     if($coupon != null) {
    //         $status = Coupon::isValidCoupon($coupon);
    //     }
    //     if( $status != 200 ) {
    //         $response = couponVerifyResponse($status);
    //         return json_custom_response($response,$status);
    //     }
    //     $request['distance_in_unit'] = $distance_in_unit;
    //     $request['dropoff_distance_in_meters'] = $dropoff_distance_in_meters ;
    //     $request['dropoff_time_in_seconds'] = $dropoff_time_in_seconds ;
    //     $request['coupon'] = $coupon;

    //     $items = EstimateServiceResource::collection($service);

    //     $response = [
    //         'pagination' => json_pagination_response($items),
    //         'data' => $items,
    //         'message' => $items->total() <= 0 ? __('message.service_not_available') : null
    //     ];
        
    //     //return json_custom_response($response);
    //     return response()->json([
    //     'is_succeeded' => true,
    //     'response_data' => $response,
    //     'error_description_key' => null,
    //     'error_description' => null
    //     ], 200);
    // }
    
    public function estimatePriceTime(ETARequest $request)
    {
        $service = Service::query();
    
        $service->when(request('region_id'), function ($q) {
            return $q->where('region_id', request('region_id'));
        });
    
        $service->when(request('id'), function ($q) {
            return $q->where('id', request('id'));
        });
    
        if ($request->has('pick_lat') && isset($request->pick_lat) && $request->has('pick_lng') && isset($request->pick_lng)) {
            $point = new Point($request->pick_lat, $request->pick_lng);
            
            $service->whereHas('region', function ($q) use ($point) {
                $q->where('status', 1)->contains('coordinates', $point);
            });
        }
    
        if ($request->has('coupon_code') && request('coupon_code') != null) {
            $response = verify_coupon_code(request('coupon_code'));
    
            if ($response['status'] != 200) {
                return response()->json([
                    'is_succeeded' => true,
                    'response_data' => [
                        'response' => $response,
                        'status' => $response['status']
                    ],
                    'error_description_key' => null,
                    'error_description' => null
                ], 200);
            }
        }
    
        $service = $service->orderBy('name', 'asc')->get(); // Removed pagination
    
        $place_details = mighty_get_distance_matrix(request('pick_lat'), request('pick_lng'), request('drop_lat'), request('drop_lng'));
        
        // Distance calculations
        $dropoff_distance_in_meters = distance_value_from_distance_matrix($place_details);

        // The map lookup failed: no distance, so every fare below would be
        // built on zero kilometres and the rider would be shown a price for a
        // trip nobody measured. Say so instead, so the app can ask them to try
        // again rather than book a fare the server will refuse.
        if ($dropoff_distance_in_meters === null || (float) $dropoff_distance_in_meters <= 0) {
            return response()->json([
                'is_succeeded' => false,
                'response_data' => [
                    'message' => __('message.estimate_unavailable'),
                ],
                'error_description_key' => 'ESTIMATE_UNAVAILABLE',
                'error_description' => __('message.estimate_unavailable'),
            ], 400);
        }

        $distance_in_unit = $dropoff_distance_in_meters / 1000;
        
        $dropoff_time_in_seconds = duration_value_from_distance_matrix($place_details);
    
        // Coupon validation
        $coupon_code = request('coupon_code');
        $coupon = Coupon::where('code', $coupon_code)->first();
        $status = isset($coupon_code) ? 400 : 200;
    
        if ($coupon != null) {
            $status = Coupon::isValidCoupon($coupon);
        }
        
        if ($status != 200) {
            $response = couponVerifyResponse($status);
            return json_custom_response($response, $status);
        }
    
        // Assign values
        //
        // These go through request() rather than the injected $request: on a
        // multipart body the form request's copy is not the instance
        // EstimateServiceResource reads, so a multipart caller priced the trip
        // from the distance values it sent up itself, and from nothing once its
        // own map call stopped answering. request() is the instance the resource
        // reads, so the measurement made here is what the fare uses.
        request()->merge([
            'distance_in_unit' => $distance_in_unit,
            'dropoff_distance_in_meters' => $dropoff_distance_in_meters,
            'dropoff_time_in_seconds' => $dropoff_time_in_seconds,
            'coupon' => $coupon,
        ]);
    
        $items = EstimateServiceResource::collection($service);
    
        $response = [
            'data' => $items,
            'message' => $items->count() <= 0 ? __('message.service_not_available') : null
        ];
        
    Log::info('estimatePriceTime function started', ['request' => $request->all()]);

    
        return response()->json([
            'is_succeeded' => true,
            'response_data' => $response,
            'error_description_key' => null,
            'error_description' => null
        ], 200);
    }

}