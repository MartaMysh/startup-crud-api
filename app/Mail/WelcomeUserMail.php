<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class WelcomeUserMail extends Mailable
{
    use Queueable, SerializesModels;

    public $userName;

    public function __construct($userName)
    {
        $this->userName = $userName;
    }

    public function build()
    {
        $message = "Witamy użytkownika {$this->userName}!";

        return $this
            ->subject("Witamy użytkownika {$this->userName}")
            ->html($message);
    }
}
