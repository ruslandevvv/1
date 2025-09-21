<?php

namespace App\Shared\Repository;

use App\Shared\Logger\LoggerInterface;

abstract class BaseRepository
{
    protected LoggerInterface $logger;
}