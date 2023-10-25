<?php

namespace Mucha\Events;

class UserLoginFail
{
  public $email;
  public $password;
  public $ip;

  /**
   * Create a new event instance.
   *
   * @return void
   */
  public function __construct(string $email, string $password, string $ip)
  {
    $this->email    = $email;
    $this->password = $password;
    $this->ip       = $ip;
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
