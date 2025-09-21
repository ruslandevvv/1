<?php

declare(strict_types = 1);

namespace App\Infrastructure\Mail;

use App\Domain\User\User;

interface EmailServiceInterface
{
    /**
    * @param User $user
    * @return void
    */
    public function sendWelcomeEmail(User $user): void;
}