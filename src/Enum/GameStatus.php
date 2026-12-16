<?php

namespace App\Enum;

enum GameStatus: string
{
    case SCHEDULED = 'scheduled';
    case IN_PROGRESS = 'in_progress';
    case FINISHED = 'finished';
    case CANCELLED = 'cancelled';
    case POSTPONED = 'postponed';
}
