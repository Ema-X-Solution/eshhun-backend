<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PaymentGatewayResource extends JsonResource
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
            'id'        => $this->id,
            'title'     => $this->title,
            'type'      => $this->type,
            'status'    => $this->status,
            'is_test'   => $this->is_test,
            // test_value and live_value are the gateway's own secret keys.
            // They are never sent to a client.
            'gateway_image' =>  getSingleMedia($this, 'gateway_image', null),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,            
        ];
    }
}
