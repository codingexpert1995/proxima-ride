<?php

namespace App\Services;

use App\Models\FCMToken;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;

class FCMService
{
    protected $client;

    public function __construct()
    {
        $this->client = new Client();
    }

    /**
     * Get access token using refresh token
     *
     * @return string
     */
    protected function getAccessToken()
    {
        $url = 'https://oauth2.googleapis.com/token';
        $clientId = env('FCM_CLIENT_ID');
        $clientSecret = env('FCM_CLIENT_SECRET');
        $refreshToken = env('FCM_REFRESH_TOKEN');

        $response = $this->client->post($url, [
            'form_params' => [
                'client_id' => $clientId,
                'client_secret' => $clientSecret,
                'grant_type' => 'refresh_token',
                'refresh_token' => $refreshToken,
            ],
        ]);

        $body = json_decode($response->getBody(), true);

        // Log the access token for debugging purposes
        Log::info('FCM Access Token: ' . $body['access_token']);

        return $body['access_token'];
    }

    /**
     * Send notification using FCM
     *
     * @param string $token
     * @param string $title
     * @param string $body
     * @param array $data
     * @return array
     */
    public function sendNotification($userFcmToken, $body, $type = null, $chatId = null){
        $url = 'https://fcm.googleapis.com/v1/projects/proxima-ride-app/messages:send';
        $accessToken = $this->getAccessToken();
        $title = '';
        
        $data = [
            'type' => 'notify',
        ];
        // $data = [];
        // if($type == 'chat'){
        //     $data = [
        //         'type' => $type,
        //         'chatId' => $chatId
        //     ];    
        // }else{
        //     $data = [
        //         'type' => 'notify',
        //     ];
        // }
        
        $notification = [
            'message' => [
                'token' => $userFcmToken,
                'notification' => [
                    'body' => $body,
                    'title' => $title,
                ],
                'data' => $data,
            ],
        ];

        $headers = [
            'Authorization' => 'Bearer ' . $accessToken,
            'Content-Type' => 'application/json',
        ];

        // Log headers and notification payload for debugging purposes
        Log::info('FCM Headers: ', $headers);
        Log::info('FCM Notification: ', $notification);

        $response = $this->client->post($url, [
            'headers' => $headers,
            'json' => $notification,
        ]);

        return json_decode($response->getBody(), true);
    }
}
