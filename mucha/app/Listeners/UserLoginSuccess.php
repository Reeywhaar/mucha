<?php

namespace App\Listeners;

use App\Events\UserLoginSuccess as UserLoginSuccessEvent;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;

class UserLoginSuccess
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     *
     * @param  UserLoginSuccessEvent  $event
     * @return void
     */
    public function handle(UserLoginSuccessEvent $event)
    {
        \Log::info("Login successful: {$event->user->uid}@{$event->ip}");
    }
}
