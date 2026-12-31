<?php

namespace App\Exception\Domain;

class GameIsNotFinishedException extends \DomainException
{
    public function __construct(string $message)
    {
        parent::__construct($message);
    }
}
