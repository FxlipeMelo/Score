<?php

namespace App\Entity;

use App\Enum\GameStatus;
use App\Exception\Domain\GameInAnIncorrectStatusException;
use App\Exception\Domain\GameIsNotFinishedException;
use App\Exception\Domain\GameStatisticsAlreadyExistException;
use App\Exception\Domain\HomeAndAwayRegistrationTheSameException;
use App\Exception\Domain\TeamsRegisteredDifferentChampionshipException;
use App\Repository\GameRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: GameRepository::class )]
class Game
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Registration::class)]
    private Registration $homeRegistration;

    #[ORM\ManyToOne(targetEntity: Registration::class)]
    private Registration $awayRegistration;

    #[ORM\Column]
    private \DateTimeImmutable $dateGame;

    #[ORM\Column(enumType: GameStatus::class)]
    private GameStatus $gameStatus;

    #[ORM\OneToOne(cascade: ['persist'], orphanRemoval: true)]
    #[ORM\JoinColumn(nullable: true)]
    private ?GameStatistics $statistics = null;

    public function __construct(\DateTimeImmutable $dateGame, Registration $homeRegistration, Registration $awayRegistration)
    {
        $this->assertHomeAndAwayRegistrationShouldBeDifferent($homeRegistration, $awayRegistration);
        $this->assertAwayRegistrationSameChampionshipThatHomeRegistration($homeRegistration, $awayRegistration);
        $this->dateGame = $dateGame;
        $this->homeRegistration = $homeRegistration;
        $this->awayRegistration = $awayRegistration;
        $this->gameStatus = GameStatus::SCHEDULED;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getHomeRegistration(): Registration
    {
        return $this->homeRegistration;
    }

    public function getAwayRegistration(): Registration
    {
        return $this->awayRegistration;
    }

    public function getDateGame(): \DateTimeImmutable
    {
        return $this->dateGame;
    }

    public function getGameStatus(): GameStatus
    {
        return $this->gameStatus;
    }

    public function getStatistics(): ?GameStatistics
    {
        return $this->statistics;
    }

    private function assertAwayRegistrationSameChampionshipThatHomeRegistration(Registration $homeRegistration, Registration $awayRegistration): void
    {
        if ($homeRegistration->getChampionship() !== $awayRegistration->getChampionship()) {
            throw new TeamsRegisteredDifferentChampionshipException('The home team is registered in a different championship than the away team.');
        }
    }

    private function assertHomeAndAwayRegistrationShouldBeDifferent(Registration $homeRegistration, Registration $awayRegistration): void
    {
        if ($homeRegistration->getTeam() === $awayRegistration->getTeam()) {
            throw new HomeAndAwayRegistrationTheSameException('The home team and away team are the same.');
        }
    }

    public function recordStatistics(GameStatistics $statistics): void
    {
        if ($this->gameStatus !== GameStatus::FINISHED) {
            throw new GameIsNotFinishedException('The game is not finished');
        }

        if ($this->statistics !== null) {
            throw new GameStatisticsAlreadyExistException('The game statistics has already been recorded.');
        }

        $this->statistics = $statistics;
    }

    public function finish(): void
    {
        if ($this->gameStatus !== GameStatus::IN_PROGRESS) {
            throw new GameInAnIncorrectStatusException('The game must be in progress to finish it.');
        }

        $this->gameStatus = GameStatus::FINISHED;
    }

    public function start(): void
    {
        if ($this->gameStatus !== GameStatus::SCHEDULED && $this->gameStatus !== GameStatus::POSTPONED) {
            throw new GameInAnIncorrectStatusException('To start the game, it must be set to "scheduled" or "postponed."');
        }

        $this->gameStatus = GameStatus::IN_PROGRESS;
    }

    public function postpone(): void
    {
        if ($this->gameStatus !== GameStatus::SCHEDULED && $this->gameStatus !== GameStatus::IN_PROGRESS) {
            throw new GameInAnIncorrectStatusException('To postpone the match, the status must be "scheduled" or "in progress."');
        }

        $this->gameStatus = GameStatus::POSTPONED;
    }

    public function cancel(): void
    {
        if ($this->gameStatus !== GameStatus::SCHEDULED && $this->gameStatus !== GameStatus::POSTPONED) {
            throw new GameInAnIncorrectStatusException('To cancel the game, the status must be set to "scheduled" or "postponed".');
        }

        $this->gameStatus = GameStatus::CANCELLED;
    }
}
