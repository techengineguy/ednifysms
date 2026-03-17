<?php

namespace App\Contracts;

interface ZeptoNotification
{
    public function toZepto(object $notifiable): void;
}

