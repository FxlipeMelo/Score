<?php

namespace App\Exception\Domain;

class GameStatisticsAlreadyExistException extends \DomainException
{
    public function __construct(string $message)
    {
        parent::__construct($message);
    }
}
