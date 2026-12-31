<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

use App\Console\Commands\FindDriverForRegularRide;
use App\Services\FCMService;
use DB;
use Illuminate\Support\Facades\Log;


class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected $command = [
        FindDriverForRegularRide::class
    ];
    protected function schedule(Schedule $schedule)
    {
        // $schedule->command('inspire')->hourly();
        $schedule->command('find_driver:for_regular_ride')->everyMinute();

        // The ride notifications are queued now. The host has no supervisor,
        // so the worker is started here, on the same one-minute cron that
        // already runs the driver assignment, and stops itself when the queue
        // is empty so a slow job cannot pile up behind the next minute.
        $schedule->command('queue:work --stop-when-empty --max-time=50 --tries=3')
            ->everyMinute()
            ->withoutOverlapping();
        
        $schedule->call(function () {
            \Log::info('Cron job is working!');
        })->everyMinute();
        
        $schedule->call(function () {

        // Fetch all ride requests whose schedule_time == current minute
        $now = now()->format('Y-m-d H:i:s'); // use full timestamp

        //$now = now();
        $fiveMinutesAgo = now()->subMinutes(5);
        
        $rideRequests = DB::table('ride_requests')
            ->whereBetween('datetime', [$fiveMinutesAgo, $now])
            ->where('is_schedule', 1)
            ->get();

        foreach ($rideRequests as $result) {

            // 1. Get driver FCM tokens
            $deviceTokens = DB::table('users')
                ->join('user_fcm_tokens', 'users.id', '=', 'user_fcm_tokens.user_id')
                ->where('users.user_type', 'driver')
                ->where('users.service_id', $result->service_id)
                ->whereNotNull('user_fcm_tokens.token')
                ->pluck('user_fcm_tokens.token')
                ->all();

            $title = 'New Ride Request';
            $body = 'A new ride request is available. Respond now to accept the ride.';

            if (!empty($deviceTokens)) {

                $fcmresult = FCMService::pushNotificationsToTokens(
                    $deviceTokens,
                    $title,
                    $body,
                    [
                        'ride_request_id' => $result->id,
                    ]
                );

                // Log::info('FCM sent to drivers, shedule', [
                //     'ride_request_id' => $result->id,
                //     'tokens' => $deviceTokens,
                //     'fcm_result' => $fcmresult
                // ]);
                
                Log::info('FCM sent to drivers, schedule: ' . now());
                
            }
            
             DB::table('ride_requests')
            ->where('id', $result->id)
            ->update([
                'status' => 'pending',
                'updated_at' => now()
            ]);


        }
        


    })->everyMinute();
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
