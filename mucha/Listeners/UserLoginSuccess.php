<?php

namespace Mucha\Listeners;

use Mucha\Events\UserLoginSuccess as UserLoginSuccessEvent;
use Illuminate\Support\Facades\Log;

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
    Log::info("Login successful: {$event->user->email}@{$event->ip}");
  }
}
