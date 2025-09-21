<?php

declare(strict_types = 1);

namespace App\Shared\Services;

use App\Shared\Logger\LoggerInterface;

abstract class BaseService
{
    protected LoggerInterface $logger;
}