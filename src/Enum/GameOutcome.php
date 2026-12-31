<?php

namespace App\Enum;

enum GameOutcome:string
{
    case HOME_WIN = 'home_win';
    case AWAY_WIN = 'away_win';
    case DRAW = 'draw';
}
