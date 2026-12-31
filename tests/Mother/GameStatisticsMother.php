<?php

namespace App\Tests\Mother;

use App\Entity\GameStatistics;

class GameStatisticsMother
{
    public static function create(
        int $homeScore = 0,
        int $awayScore = 0,
        array $metrics = ['corner' => 5, 'shots' => 15]
    ): GameStatistics
    {
        return new GameStatistics($homeScore, $awayScore, $metrics);
    }
}
