<?php

namespace App\Services;

use RuntimeException;

class GymVerificationDocumentUnavailable extends RuntimeException
{
    public function __construct(public readonly bool $notFound)
    {
        parent::__construct($notFound ? 'Gym verification document not found.' : 'Gym verification document storage is unavailable.');
    }
}
