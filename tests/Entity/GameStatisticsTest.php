<?php

namespace App\Tests\Entity;

use App\Entity\GameStatistics;
use App\Enum\GameOutcome;
use App\Exception\Domain\InvalidMetricsException;
use App\Exception\Domain\NegativeScoreException;
use App\Tests\Mother\GameStatisticsMother;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\TestWith;
use PHPUnit\Framework\TestCase;

class GameStatisticsTest extends TestCase
{
    //invalid metrics provider method
    public static function metricsParametersProvider(): array
    {
        return [
            'array empty' => [[]],
            'array empty key' => [['' => 1]],
            'array empty key space' => [['  ' => 5]],
            'array empty value' => [['corner' => '   ']],
            'array unkeyed' => [[50]],
            'array value negative' => [['corner' => -5]],
            'array value null' => [['corner' => null]],
            'array value boolean' => [['corner' => true]],
            'array value array' => [['corner' => []]],
        ];
    }

    #[TestWith([['corner' => 5, 'shots' => 15]])]
    #[TestWith([['sack' => 1.5]])]
    #[TestWith([['shots' => 0]])]
    public function testInstanceGameStatisticsValidate(array $metrics): void
    {
        $gameStatistics = GameStatisticsMother::create(homeScore: 2, awayScore: 5, metrics: $metrics);

        $this->assertInstanceOf(GameStatistics::class, $gameStatistics);
        $this->assertSame(2, $gameStatistics->getHomeScore());
        $this->assertSame(5, $gameStatistics->getAwayScore());
        $this->assertSame($metrics, $gameStatistics->getMetrics());
    }

    #[TestWith([-1, 1])]
    #[TestWith([2, -1])]
    #[TestWith([-1, -1])]
    public function testGameStatisticsNegativeScoreInvalidResult(int $homeScore, int $awayScore): void
    {
        $this->expectException(NegativeScoreException::class);

        GameStatisticsMother::create(homeScore: $homeScore, awayScore: $awayScore);
    }

    #[DataProvider('metricsParametersProvider')]
    public function testInvalidFormatForMetrics(array $metrics): void
    {
        $this->expectException(InvalidMetricsException::class);

        GameStatisticsMother::create(metrics: $metrics);
    }

    #[TestWith([2, 0, GameOutcome::HOME_WIN])]
    #[TestWith([1, 2, GameOutcome::AWAY_WIN])]
    #[TestWith([4, 4, GameOutcome::DRAW])]
    #[TestWith([0, 0, GameOutcome::DRAW])]
    public function testGetOutcomeMethodItReturnsWinnerOrDraw(int $homeScore, int $awayScore, GameOutcome $expected): void
    {
        $gameStatistics = GameStatisticsMother::create(homeScore: $homeScore, awayScore: $awayScore);

        $this->assertSame($expected, $gameStatistics->getGameOutcome());
    }
}
