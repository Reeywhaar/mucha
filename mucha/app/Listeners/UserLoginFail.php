<?php

namespace App\Listeners;

use App\Events\UserLoginFail as UserLoginFailEvent;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;

class UserLoginFail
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
     * @param  UserLoginFailEvent  $event
     * @return void
     */
    public function handle(UserLoginFailEvent $event)
    {
        \Log::alert("Breakthrough attempt: {$event->email}:{$event->password}@{$event->ip}");
    }
}
