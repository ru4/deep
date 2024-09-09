<?php
namespace App\Listeners;

use App\Events\UserRegistered;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Mail\UserPasswordMail;
use Illuminate\Support\Facades\Redis;
use Illuminate\Queue\InteractsWithQueue;

class SendUserPasswordViaEmail implements ShouldQueue
{
    public function handle(UserRegistered $event)
    {
        Log::info('SendUserPasswordViaEmail listener triggered for user: ' . $event->user->email);

        // Your email sending logic here
        Mail::to($event->user->email)->send(new UserPasswordMail($event->user, $event->password));



    }

}
