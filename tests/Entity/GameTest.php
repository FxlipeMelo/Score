<?php

namespace App\Tests\Entity;

use App\Enum\GameStatus;
use App\Exception\Domain\GameInAnIncorrectStatusException;
use App\Exception\Domain\GameIsNotFinishedException;
use App\Exception\Domain\GameStatisticsAlreadyExistException;
use App\Exception\Domain\HomeAndAwayRegistrationTheSameException;
use App\Exception\Domain\TeamsRegisteredDifferentChampionshipException;
use App\Tests\Mother\ChampionshipMother;
use App\Tests\Mother\GameMother;
use App\Tests\Mother\GameStatisticsMother;
use App\Tests\Mother\RegistrationMother;
use PHPUnit\Framework\TestCase;

class GameTest extends TestCase
{
    public function testAwayRegistrationCannotBeRegisteredInADifferentChampionshipThanHomeRegistration(): void
    {
        $championship1 = ChampionshipMother::create();
        $championship2 = ChampionshipMother::create();
        $homeRegistration = RegistrationMother::create(championship: $championship1);
        $awayRegistration = RegistrationMother::create(championship: $championship2);

        $this->expectException(TeamsRegisteredDifferentChampionshipException::class);

        GameMother::create(homeRegistration: $homeRegistration, awayRegistration: $awayRegistration);
    }

    public function testAwayRegistrationAndTheHomeRegistrationCannotBeTheSame(): void
    {
        $registration = RegistrationMother::create();

        $this->expectException(HomeAndAwayRegistrationTheSameException::class);

        GameMother::create(homeRegistration: $registration, awayRegistration: $registration);
    }

    public function testInstanceGameValidate(): void
    {
        $championship = ChampionshipMother::create();
        $homeRegistration = RegistrationMother::create(championship: $championship);
        $awayRegistration = RegistrationMother::create(championship: $championship);

        $game = GameMother::create(homeRegistration: $homeRegistration, awayRegistration: $awayRegistration);

        $this->assertSame($homeRegistration, $game->getHomeRegistration());
        $this->assertSame($championship, $game->getAwayRegistration()->getChampionship());
        $this->assertSame(GameStatus::SCHEDULED, $game->getGameStatus());
        $this->assertNull($game->getStatistics());
    }

    public function testRecordStatisticsInGameSuccessfully(): void
    {
        $game = GameMother::create();
        $game->start();
        $game->finish();
        $statistics = GameStatisticsMother::create();
        $game->recordStatistics($statistics);

        $this->assertSame(GameStatus::FINISHED, $game->getGameStatus());
        $this->assertSame($statistics, $game->getStatistics());
    }

    public function testRecordStatisticsInGameNotFinished(): void
    {
        $game = GameMother::create();

        $this->expectException(GameIsNotFinishedException::class);

        $game->recordStatistics(GameStatisticsMother::create());
    }

    public function testRecordStatisticsInGameWithTheStatisticsAlreadyFilledIn(): void
    {
        $game = GameMother::create();
        $game->start();
        $game->finish();
        $game->recordStatistics(GameStatisticsMother::create());

        $this->expectException(GameStatisticsAlreadyExistException::class);

        $game->recordStatistics(GameStatisticsMother::create());
    }

    public function testChangingGameStatusToInProgress(): void
    {
        $game = GameMother::create();
        $game->start();

        $this->assertSame(GameStatus::IN_PROGRESS, $game->getGameStatus());
    }

    public function testCannotStartAFinishedGame(): void
    {
        $game = GameMother::create();
        $game->start();
        $game->finish();

        $this->expectException(GameInAnIncorrectStatusException::class);

        $game->start();
    }

    public function testChangingGameStatusToFinished(): void
    {
        $game = GameMother::create();
        $game->start();
        $game->finish();

        $this->assertSame(GameStatus::FINISHED, $game->getGameStatus());
    }

    public function testCannotFinishAScheduledGame(): void
    {
        $game = GameMother::create();

        $this->expectException(GameInAnIncorrectStatusException::class);

        $game->finish();
    }

    public function testChangingGameStatusToPostponed(): void
    {
        $game = GameMother::create();
        $game->postpone();

        $this->assertSame(GameStatus::POSTPONED, $game->getGameStatus());
    }

    public function testCannotPostponeAFinishedGame(): void
    {
        $game = GameMother::create();
        $game->start();
        $game->finish();

        $this->expectException(GameInAnIncorrectStatusException::class);

        $game->postpone();
    }

    public function testChangingGameStatusToCancelled(): void
    {
        $game = GameMother::create();
        $game->cancel();

        $this->assertSame(GameStatus::CANCELLED, $game->getGameStatus());
    }

    public function testCannotCancelAnInProgressGame(): void
    {
        $game = GameMother::create();
        $game->start();

        $this->expectException(GameInAnIncorrectStatusException::class);

        $game->cancel();
    }
}
