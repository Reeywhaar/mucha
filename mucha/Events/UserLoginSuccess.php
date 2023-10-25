<?php

namespace Mucha\Events;

use Mucha\Models\User;

class UserLoginSuccess
{
  public $user;
  public $ip;

  /**
   * Create a new event instance.
   *
   * @return void
   */
  public function __construct(User $user, string $ip)
  {
    $this->user = $user;
    $this->ip   = $ip;
  }

  /**
   * Get the channels the event should broadcast on.
   *
   * @return \Illuminate\Broadcasting\Channel|array
   */
  public function broadcastOn()
  {
    return [];
  }
}
