<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class RideRequestResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        
        return [
            'id'                => $this->id,
            'rider_id'          => $this->rider_id,
            'service_id'        => $this->service_id,
            'load_type_id'      => $this->load_type_id,
            'datetime'          => $this->datetime,
            'is_schedule'       => $this->is_schedule,
            'ride_attempt'      => $this->ride_attempt,
            'otp'               => $this->otp,
            'total_amount'      => $this->total_amount,
            'subtotal'          => $this->subtotal,
            'extra_charges_amount'  => $this->extra_charges_amount,
            'driver_id'         => $this->driver_id,
            'driver_name'       => optional($this->driver)->display_name,
            'rider_name'        => $this->riderName(),
            // Who is actually travelling. When the ride was booked for someone
            // else the driver needs that person's name, not the account
            // holder's, and other_rider_data is where the panel put it.
            'passenger_name'    => $this->passengerName(),
            'service_name'      => optional($this->service)->name,
            'sub_service_name'  => $this->subServiceName(),
            'driver_email'       => optional($this->driver)->email,
            'rider_email'        => optional($this->rider)->email,
            'driver_contact_number' => optional($this->driver)->contact_number,
            'rider_contact_number'  => optional($this->rider)->contact_number,
            'driver_profile_image' => getSingleMedia(optional($this->driver), 'profile_image',null),
            'rider_profile_image' => getSingleMedia(optional($this->rider), 'profile_image',null),
            'start_latitude'    => $this->start_latitude,
            'start_longitude'   => $this->start_longitude,
            'start_address'     => $this->start_address,
            'end_latitude'      => $this->end_latitude,
            'end_longitude'     => $this->end_longitude,
            'end_address'       => $this->end_address,
            'distance_unit'     => $this->distance_unit,
            'start_time'        => $this->rideRequestStartTime() ?? null,
            'end_time'          => $this->rideRequestCompletedTime() ?? null,
            'riderequest_in_driver_id' => $this->riderequest_in_driver_id,
            'distance'          => $this->distance,
            'duration'          => $this->duration,
            'seat_count'        => $this->seat_count,
            // How many helpers the rider asked for: the driver has to know
            // before accepting, not after arriving.
            'helper_count'      => (int) ($this->helper_count ?? 0),
            'total_helper_fee'  => (float) ($this->total_helper_fee ?? 0),
            'reason'            => $this->reason,
            'status'            => $this->status,
            'tips'              => $this->tips,
            'base_fare'         => $this->base_fare,
            'minimum_fare'      => $this->minimum_fare,
            'per_distance'      => $this->per_distance,
            'per_distance_charge' => $this->per_distance_charge,
            'per_minute_drive'  => $this->per_minute_drive,
            'per_minute_drive_charge' => $this->per_minute_drive_charge,
            'per_minute_waiting'=> $this->per_minute_waiting,
            'waiting_time'      => $this->waiting_time,
            'waiting_time_limit'    => $this->waiting_time_limit,
            'per_minute_waiting_charge'  => $this->per_minute_waiting_charge,
            'cancelation_charges'   => $this->cancelation_charges,
            'cancel_by'         => $this->cancel_by,
            'payment_id'        => optional($this->payment)->id,
            'payment_type'      => $this->payment_type,
            'payment_status'    => optional($this->payment)->payment_status ?? 'pending',
            'extra_charges'     => $this->extra_charges,
            'coupon_discount'   => $this->coupon_discount,
            'coupon_code'       => $this->coupon_code,
            'coupon_data'       => $this->coupon_data,
            'is_rider_rated'    => $this->is_rider_rated,
            'is_driver_rated'   => $this->is_driver_rated,
            'max_time_for_find_driver_for_ride_request' => $this->max_time_for_find_driver_for_ride_request,
            'created_at'        => $this->created_at,
            'updated_at'        => $this->updated_at,
            'region_id'         => optional($this->service)->region_id,
            'is_ride_for_other' => $this->is_ride_for_other,
            'other_rider_data'  => $this->other_rider_data ?? null,
        ];
    }

    /**
     * The passenger's name for the driver.
     *
     * A ride booked for someone else carries that person's details in
     * other_rider_data, written by the panel as a list of lines (a name, a
     * phone, a note). The first non-empty line is the name. Without one, the
     * account holder is the passenger.
     */
    public function passengerName()
    {
        if ((int) $this->is_ride_for_other === 1) {
            $data = $this->other_rider_data;

            // The setter JSON-encodes whatever it is given, so the value can be
            // a list of lines, an object, or a plain string. Any of them can
            // hold the name.
            if (is_string($data)) {
                $decoded = json_decode($data, true);
                $data = is_array($decoded) ? $decoded : [$data];
            }

            if (is_array($data)) {
                foreach ($data as $line) {
                    if (is_string($line) && trim($line) !== '') {
                        return trim($line);
                    }
                }
            }
        }

        return $this->riderName();
    }

    /**
     * The rider's name, with a fallback.
     *
     * display_name is empty on an account that was made by the phone/OTP flow
     * and never finished a profile, which is why this used to come back null
     * on a perfectly normal ride. The driver gets whatever identifies the
     * person: the display name, the name fields, the username, the number.
     */
    public function riderName()
    {
        $rider = $this->rider;

        if (!$rider) {
            return null;
        }

        $candidates = [
            $rider->display_name,
            trim(($rider->first_name ?? '') . ' ' . ($rider->last_name ?? '')),
            $rider->username,
            $rider->contact_number,
        ];

        foreach ($candidates as $candidate) {
            if (is_string($candidate) && trim($candidate) !== '') {
                return trim($candidate);
            }
        }

        return null;
    }

    /**
     * The sub-service name, when the ride was booked on one.
     */
    public function subServiceName()
    {
        if (empty($this->sub_service_id)) {
            return null;
        }

        return optional(\App\Models\Service::find($this->sub_service_id))->name;
    }
}
