<?php

namespace App\Services;

use GuzzleHttp\Client;
use Google\Auth\ApplicationDefaultCredentials;
use GuzzleHttp\HandlerStack;

class FCMService
{
    // public static function pushNotificationsToTokens(array $tokens, string $title, string $body)
    // {
    //     try {
    //         $scopes = ['https://www.googleapis.com/auth/firebase.messaging'];

    //         $middleware = ApplicationDefaultCredentials::getMiddleware($scopes);
    //         $stack = HandlerStack::create();
    //         $stack->push($middleware);

    //         $client = new Client([
    //             'handler' => $stack,
    //             'auth' => 'google_auth'
    //         ]);

    //         foreach ($tokens as $token) {
    //             try {
    //                 $client->post(
    //                     'https://fcm.googleapis.com/v1/projects/eshhun-b4491/messages:send',
    //                     [
    //                         'json' => [
    //                             'message' => [
    //                                 'token' => $token,
    //                                 'notification' => [
    //                                     'title' => $title,
    //                                     'body' => $body,
    //                                 ],
    //                             ],
    //                         ],
    //                     ]
    //                 );
    //             } catch (\Exception $e) {
    //                 continue;
    //             }
    //         }

    //         response()->noContent();
    //     } catch (\Exception $e) {
    //         throw $e;
    //     }
    // }
    
    // public static function pushNotificationsToTokens(array $tokens, string $title, string $body, array $data = [])
    // {
    //     try {
    //         $scopes = ['https://www.googleapis.com/auth/firebase.messaging'];
    
    //         $middleware = ApplicationDefaultCredentials::getMiddleware($scopes);
    //         $stack = HandlerStack::create();
    //         $stack->push($middleware);
    
    //         $client = new Client([
    //             'handler' => $stack,
    //             'auth' => 'google_auth'
    //         ]);
    
    //         foreach ($tokens as $token) {
    //             try {
    //                 $payload = [
    //                     'message' => [
    //                         'token' => $token,
    //                         'notification' => [
    //                             'title' => $title,
    //                             'body' => $body,
    //                         ],
    //                         'data' => $data, // Include custom key-value pairs here
    //                     ],
    //                 ];
    
    //                 // Print payload for debugging
    //                 \Log::info('FCM Payload: ', $payload);
    
    //                 $client->post(
    //                     'https://fcm.googleapis.com/v1/projects/eshhun-b4491/messages:send',
    //                     [
    //                         'json' => $payload,
    //                     ]
    //                 );
    //             } catch (\Exception $e) {
    //                 \Log::error('FCM Token Error: ' . $e->getMessage());
    //                 continue;
    //             }
    //         }
    
    //         return response()->noContent();
    //     } catch (\Exception $e) {
    //         \Log::error('FCM Error: ' . $e->getMessage());
    //         throw $e;
    //     }
    // }
    
    public static function pushNotificationsToTokens(array $tokens, string $title, string $body, array $data = [])
    {
        try {
            $scopes = ['https://www.googleapis.com/auth/firebase.messaging'];
    
            $middleware = ApplicationDefaultCredentials::getMiddleware($scopes);
            $stack = HandlerStack::create();
            $stack->push($middleware);
    
            $client = new Client([
                'handler' => $stack,
                'auth' => 'google_auth',
                // One HTTP call per device with no ceiling used to hang a
                // request for as long as the network felt like it.
                'timeout' => 8,
                'connect_timeout' => 5,
            ]);
    
            foreach ($tokens as $token) {
                try {
                    // Ensure all data values are strings
                    $stringData = array_map('strval', $data);
    
                    $payload = [
                        'message' => [
                            'token' => $token,
                            'notification' => [
                                'title' => $title,
                                'body' => $body,
                            ],
                            'data' => $stringData,
                        ],
                    ];
                    
                    // $payload = [
                    //     'message' => [
                    //         'token' => $token,
                    //         'apns' => [
                    //             'headers' => [
                    //                 'apns-priority' => '5', // '5' for silent push, '10' for alert
                    //             ],
                    //             'payload' => [
                    //                 'aps' => [
                    //                     'content-available' => 1, // Required for background notifications
                    //                 ],
                    //             ],
                    //         ],
                    //         'android' => [
                    //             'priority' => 'high',
                    //         ],
                    //         'data' => $stringData, // Your custom key-value data (must be all strings)
                    //     ],
                    // ];


    
                    // Log payload for debugging
                    \Log::info('FCM Payload: ', $payload);
    
                    $client->post(
                        'https://fcm.googleapis.com/v1/projects/eshhun-b4491/messages:send',
                        [
                            'json' => $payload,
                        ]
                    );
                } catch (\Exception $e) {
                    \Log::error('FCM Token Error: ' . $e->getMessage());
                    continue;
                }
            }
    
            return response()->noContent();
        } catch (\Exception $e) {
            \Log::error('FCM Error: ' . $e->getMessage());
            throw $e;
        }
    }



    public static function pushNotificationToTopic(string $topic, string $title, string $body)
    {
        try {
            $scopes = ['https://www.googleapis.com/auth/firebase.messaging'];

            $middleware = ApplicationDefaultCredentials::getMiddleware($scopes);
            $stack = HandlerStack::create();
            $stack->push($middleware);

            $client = new Client([
                'handler' => $stack,
                'auth' => 'google_auth'
            ]);

            $client->post(
                'https://fcm.googleapis.com/v1/projects/eshhun-b4491/messages:send',
                [
                    'json' => [
                        'message' => [
                            'topic' => $topic,
                            'notification' => [
                                'title' => $title,
                                'body' => $body,
                            ],
                        ],
                    ],
                ]
            );

            response()->noContent();
        } catch (\Exception $e) {
            throw $e;
        }
    }
}