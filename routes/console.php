<?php

use App\Jobs\NotificationJob;
use App\Models\Order;
use App\Notifications\SystemNotification;
use Carbon\Carbon;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('reminders:return', function () {
    $orders = Order::with(['user', 'books'])
        ->whereIn('borrowing_status', ['sent', 'received'])
        ->get();

    foreach ($orders as $order) {
        foreach ($order->books as $book) {
            $days = (int) today()->diffInDays(Carbon::parse($book->pivot->return_date), false);

            if (! in_array($days, [3, 1, 0])) {
                continue;
            }

            $title = 'Return Reminder';
            $body = $days === 0
                ? "Today is the return date for: {$book->title}"
                : "{$days} day(s) left to return: {$book->title}";
            $data = ['order_id' => (string) $order->id, 'type' => 'return_reminder'];

            $order->user->notify(new SystemNotification($title, $body, $data));
            NotificationJob::dispatch($order->user_id, $title, $body, $data);
        }
    }
});

Schedule::command('reminders:return')->dailyAt('10:00');