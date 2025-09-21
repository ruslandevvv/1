<?php

declare(strict_types = 1);

namespace App\Application\User;

use App\Domain\User\User;

interface WelcomeEmailNotifierInterface
{
    /**
     * @param User $user
     * @return void
     */
    public function notify(User $user): void;
}


