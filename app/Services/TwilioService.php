<?php

namespace App\Services;

use Exception;
use Twilio\Rest\Client;

class TwilioService
{
    protected Client $client;
    protected string $from;

    public function __construct()
    {
        $this->client = new Client(
            config('services.twilio.sid'),
            config('services.twilio.token')
        );

        $this->from = config('services.twilio.sms_from');
    }

    public function sendOtpSms(string $to, string $otp): array
    {
        try {
            $message = $this->client->messages->create(
                $to,
                [
                    'from' => $this->from,
                    'body' => "Your OTP is {$otp}. Do not share this code.",
                ]
            );

            return [
                'success' => true,
                'sid' => $message->sid,
            ];
        } catch (Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }
}
