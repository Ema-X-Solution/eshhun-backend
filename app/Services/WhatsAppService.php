<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class WhatsAppService
{
    protected $baseUrl;
    protected $apiKey;

    public function __construct()
    {
        $this->baseUrl = env('INFOBIP_BASE_URL'); // Make sure to set this in your .env file
        $this->apiKey = env('INFOBIP_API_KEY'); // Make sure to set this in your .env file
    }

    public function sendMessage($from, $to, $messageId, $text, $callbackData = null, $notifyUrl = null, $urlOptions = [])
    {
        $response = Http::withHeaders([
            'Authorization' => 'App ' . $this->apiKey, // Ensure 'App' prefix is correct
            'Content-Type' => 'application/json',
            'Accept' => 'application/json'
        ])->post("{$this->baseUrl}/whatsapp/1/message/text", [
            'from' => $from,
            'to' => $to,
            'messageId' => $messageId,
            'content' => [
                'text' => $text
            ],
            'callbackData' => $callbackData,
            'notifyUrl' => $notifyUrl,
            'urlOptions' => $urlOptions
        ]);

        return $response->json();
    }
}
