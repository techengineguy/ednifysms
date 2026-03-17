<?php

namespace App\Support;

use Illuminate\Notifications\Notifiable;

class ContactNotifiable
{
    use Notifiable;

    public function __construct(
        public string $first_name,
        public string $last_name,
        public string $email,
    ) {}
}

