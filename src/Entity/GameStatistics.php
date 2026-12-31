<?php

namespace App\Entity;

use App\Enum\GameOutcome;
use App\Exception\Domain\InvalidMetricsException;
use App\Exception\Domain\NegativeScoreException;
use App\Repository\GameStatisticsRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: GameStatisticsRepository::class)]
class GameStatistics
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private int $homeScore;

    #[ORM\Column]
    private int $awayScore;

    #[ORM\Column(type: Types::JSON)]
    private array $metrics;

    public function __construct(
        int $homeScore,
        int $awayScore,
        array $metrics
    )
    {
        $this->assertScoreIsNonNegative($homeScore);
        $this->assertScoreIsNonNegative($awayScore);
        $this->assertFormatForMetrics($metrics);
        $this->homeScore = $homeScore;
        $this->awayScore = $awayScore;
        $this->metrics = $metrics;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getHomeScore(): int
    {
        return $this->homeScore;
    }

    public function getAwayScore(): int
    {
        return $this->awayScore;
    }

    public function getMetrics(): array
    {
        return $this->metrics;
    }

    public function getGameOutcome(): GameOutcome
    {
        return match ($this->homeScore <=> $this->awayScore) {
            0 => GameOutcome::DRAW,
            1 => GameOutcome::HOME_WIN,
            -1 => GameOutcome::AWAY_WIN
        };
    }

    private function assertScoreIsNonNegative(int $score): void
    {
        if ($score < 0) {
            throw new NegativeScoreException('Score is negative');
        }
    }

    private function assertFormatForMetrics(array $metrics): void
    {
        if (empty($metrics) || array_is_list($metrics)) {
            throw new InvalidMetricsException('Metrics should not be empty and it cannot be a list');
        }

        foreach ($metrics as $key => $value) {
            if (!is_string($key) || trim($key) === '') {
                throw new InvalidMetricsException('Metric keys must be non-empty strings.');
            }

            if (!is_int($value) && !is_float($value) || $value < 0) {
                throw new InvalidMetricsException('Metric values must be non-negative numbers.');
            }
        }
    }
}
