<?php

namespace App\Exception\Domain;

class GameInAnIncorrectStatusException extends \DomainException
{
    public function __construct(string $message)
    {
        parent::__construct($message);
    }
}
