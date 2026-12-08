<?php

namespace App\Jobs;

use App\Models\User;
use App\Notifications\SystemNotification;
use App\Services\FcmService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class NotificationJob implements ShouldQueue
{
    use Queueable;

    protected $user_id;
    protected $title;
    protected $body;
    protected $data;

    /**
     * Create a new job instance.
     */
    public function __construct(
        int $user_id,
        string $title,
        string $body,
        array $data = []
    )
    {
        $this->user_id = $user_id;
        $this->title = $title;
        $this->body = $body;
        $this->data = $data;
    }

    /**
     * Execute the job.
     */
    public function handle(FcmService $fcmService): void
    {
        $user = User::findOrFail($this->user_id);

       foreach ($user->deviceTokens as $device) {
            $fcmService->sendNotification(
                $device->token,
                $this->title,
                $this->body,
                $this->data
            );
        }
    }
}
