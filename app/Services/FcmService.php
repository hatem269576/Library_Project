<?php

namespace App\Services;

use Kreait\Firebase\Messaging\CloudMessage;

class FcmService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function sendNotification(
        string $device_token,
        string $title,
        string $body,
        array $data=[])
    {
        $messaging = app('firebase.messaging');

        $message = CloudMessage::withTarget('token',$device_token)
        ->withNotification([
            'title' => $title,
            'body' => $body
        ])->withData($data);

        return $messaging->send($message);
    }
}
