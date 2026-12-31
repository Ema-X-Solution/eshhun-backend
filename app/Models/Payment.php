<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [ 'rider_id', 'ride_request_id', 'datetime', 'total_amount', 'admin_commission', 'driver_commission', 'received_by', 'driver_fee', 'driver_tips', 'fleet_commission', 'payment_type', 'txn_id', 'payment_status', 'transaction_detail' ];

    protected $casts = [
        'rider_id'          => 'integer',
        'ride_request_id'   => 'integer',
        'total_amount'      => 'double',
        'admin_commission'   => 'double',
        'driver_fee'        => 'double',
        'driver_tips'       => 'double',
        'driver_commission' => 'double',
        'fleet_commission'   => 'double',
    ];

    public function rider() {
        return $this->belongsTo(User::class, 'rider_id', 'id');
    }

    public function riderequest(){
        return $this->belongsTo(RideRequest::class, 'ride_request_id', 'id');
    }

    public function scopeMyPayment($query)
    {
        $user = auth()->user();

        // No account, no rows. Falling through to the unfiltered query handed
        // every payment on the platform to anyone whose account held none of
        // the roles below.
        if ($user == null) {
            return $query->whereRaw('1 = 0');
        }

        if($user->hasAnyRole(['admin','demo_admin']) ) {
            return $query;
        }

        // The role is checked first, and the account type after it, because an
        // app account made through the phone flow may not carry the spatie
        // role yet.
        if($user->hasRole('rider') || $user->user_type === 'rider') {
            return $query->where('rider_id', $user->id);
        }

        if($user->hasRole('driver') || $user->user_type === 'driver') {
            return $query->whereHas('riderequest',function ($q) use($user) {
                $q->where('driver_id',$user->id);
            });
        }

        return $query->whereRaw('1 = 0');
    }

    public function getDataAttribute($value)
    {
        $val = isset($value) ? json_decode($value, true) : null;
        return $val;
    }

    public function setDataAttribute($value)
    {
        $this->attributes['data'] = isset($value) ? json_encode($value) : null;
    }

    public function walletTransfer($payment)
    {
        
    }
}
