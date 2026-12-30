<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class DriverDocument extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia;

    protected $fillable = [ 'driver_id', 'document_id', 'is_verified', 'expire_date' ];

    protected $casts = [
        'driver_id' => 'integer',
        'document_id' => 'integer',
        'is_verified' => 'integer'
    ];

    public function driver(){
        return $this->belongsTo(User::class,'driver_id', 'id');
    }   
    public function document(){
        return $this->belongsTo(Document::class,'document_id', 'id');
    }

    public static function verifyDriverDocument($driver_id)
    {
        $documents = Document::where('is_required', 1)->where('status', 1)->withCount([
            'driverDocument',
            'driverDocument as is_verified_document' => function ($query) use($driver_id) {
                $query->where('is_verified', 1)->where('driver_id', $driver_id);
            }
            // ->where('has_expiry_date',1)->where('driver_id', $driver_id)
            // ,
            // 'driverDocument as expire_date_document' => function ($query) use($driver_id) {
            //     $query->whereDate('expire_date', Carbon::today());//->where('driver_id', $driver_id);
            // }
            ])
        ->get();
    
        $is_verified = $documents->where('is_verified_document', 1);
    
        if(count($documents) == count($is_verified))
        {
            return true;
        } else {
            return false;
        }
    }

    public function scopeMyDocument($query)
    {
        $user = auth()->user();

        // No signed in user, no documents. The old version fell through to the
        // unfiltered query whenever the account held none of the roles below,
        // which is how a brand new driver was shown every other driver's
        // documents.
        if ($user == null) {
            return $query->whereRaw('1 = 0');
        }

        if($user->hasRole('admin') || $user->hasRole('demo_admin')) {
            // Admins see every driver's documents.
        } elseif ($user->hasRole('fleet')) {
            $query->whereHas('driver',function ($q) use($user) {
                $q->where('fleet_id',$user->id);
            });
        } else {
            // Every other account only ever sees its own rows, whether or not
            // the driver role has been assigned yet.
            $query->where('driver_id', $user->id);
        }

        return $query->whereHas('document', function ($q) {
            $q->where('status',1);
        });
    }
}
