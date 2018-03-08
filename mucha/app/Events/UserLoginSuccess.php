<?php

namespace App\Events;

use App\Models\User;

class UserLoginSuccess
{
    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct(User $user, string $ip)
    {
        $this->user = $user;
        $this->ip = $ip;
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
