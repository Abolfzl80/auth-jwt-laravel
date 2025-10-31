<?php

namespace App\Listeners;

use App\Events\WelcomeEvent;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class WelcomeLestener implements ShouldQueue
{
    use InteractsWithQueue;
    /**
     * Handle the event.
     */
    public function handle(WelcomeEvent $event): void
    {
        \Log::info("new user Rigstred: " . $event->user);
        \Log::info("hello " . $event->user->name);
    }
}
