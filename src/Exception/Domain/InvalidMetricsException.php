<?php

namespace App\Exception\Domain;

class InvalidMetricsException extends \DomainException
{
    public function __construct(string $message)
    {
        parent::__construct($message);
    }
}
