<?php

namespace App\Services;

use App\Models\User;
use App\Mail\WelcomeUserMail;
use Illuminate\Support\Facades\Mail;

class UserService
{
    public function sendWelcomeEmails(User $user)
    {
        foreach ($user->emails as $email) {
            Mail::to($email->email)->send(
                new WelcomeUserMail($user->fullName())
            );
        }
    }
}

