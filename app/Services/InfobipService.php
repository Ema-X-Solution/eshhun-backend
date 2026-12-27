<?php

namespace App\Services;

use Infobip\Configuration;
use Infobip\ApiException;
use Infobip\Api\SmsApi;
use Infobip\Model\SmsAdvancedTextualRequest;
use Infobip\Model\SmsDestination;
use Infobip\Model\SmsTextualMessage;

class InfobipService
{
    protected $api;

    public function __construct()
    {
        // Initialize Configuration with API Key and Base URL
        $configuration = new Configuration(
            host: env('INFOBIP_BASE_URL'),
            apiKey: env('INFOBIP_API_KEY')
        );

        // Initialize SMS API
        $this->api = new SmsApi(config: $configuration);
    }

    public function sendMessage($to, $text)
    {
        $message = new SmsTextualMessage(
            destinations: [new SmsDestination(to: $to)],
            from: '447860099299', // Replace with your sender ID or number
            text: $text
        );

        $request = new SmsAdvancedTextualRequest(messages: [$message]);

        try {
            $response = $this->api->sendSmsMessage($request);
            return $response;
        } catch (ApiException $apiException) {
            // Handle the exception (log it, rethrow it, etc.)
            return ['error' => $apiException->getMessage()];
        }
    }
}
