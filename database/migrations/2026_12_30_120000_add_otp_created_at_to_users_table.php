<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Prepared only. Do NOT run this on production until Amr approves a schema change.
 *
 * It adds the timestamp used to expire a one-time code. The matching code change
 * (rejecting a code older than 5 minutes in sendOtp/verifyOtp) ships only after
 * this migration has been run, otherwise the app would query a missing column.
 */
class AddOtpCreatedAtToUsersTable extends Migration
{
    public function up()
    {
        if (!Schema::hasColumn('users', 'otp_created_at')) {
            Schema::table('users', function (Blueprint $table) {
                $table->timestamp('otp_created_at')->nullable()->after('otp');
            });
        }
    }

    public function down()
    {
        if (Schema::hasColumn('users', 'otp_created_at')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('otp_created_at');
            });
        }
    }
}
