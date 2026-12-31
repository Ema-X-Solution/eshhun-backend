<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddLoadTypeIdToRideRequestsTable extends Migration
{
    /**
     * The app sends load_type_id with every booking and nothing stored it, so
     * the load type a rider chose was lost the moment the ride was created.
     *
     * Nullable on purpose: every existing ride has no value for it, and the
     * column is only written by new bookings.
     */
    public function up()
    {
        Schema::table('ride_requests', function (Blueprint $table) {
            $table->unsignedBigInteger('load_type_id')->nullable()->after('sub_service_id');
        });
    }

    public function down()
    {
        Schema::table('ride_requests', function (Blueprint $table) {
            $table->dropColumn('load_type_id');
        });
    }
}
