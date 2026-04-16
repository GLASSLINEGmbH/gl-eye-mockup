<?php

declare(strict_types=1);

namespace Src\Application\Users\Providers;

use Illuminate\Support\ServiceProvider;
use Src\Application\Bus\Contracts\CommandBusContract;
use Src\Application\Bus\Contracts\QueryBusContract;
use Src\Application\Users\Commands\CreateUser\CreateUserCommand;
use Src\Application\Users\Commands\CreateUser\CreateUserHandler;
use Src\Application\Users\Commands\DeactivateUser\DeactivateUserCommand;
use Src\Application\Users\Commands\DeactivateUser\DeactivateUserHandler;
use Src\Application\Users\Commands\DeleteUser\DeleteUserCommand;
use Src\Application\Users\Commands\DeleteUser\DeleteUserHandler;
use Src\Application\Users\Commands\RestoreUser\RestoreUserCommand;
use Src\Application\Users\Commands\RestoreUser\RestoreUserHandler;
use Src\Application\Users\Commands\UpdateUser\UpdateUserCommand;
use Src\Application\Users\Commands\UpdateUser\UpdateUserHandler;
use Src\Application\Users\Queries\GetUser\GetUserHandler;
use Src\Application\Users\Queries\GetUser\GetUserQuery;
use Src\Application\Users\Queries\GetUserInviteInitialData\GetUserInviteInitialDataHandler;
use Src\Application\Users\Queries\GetUserInviteInitialData\GetUserInviteInitialDataQuery;
use Src\Application\Users\Queries\ListUsers\ListUsersHandler;
use Src\Application\Users\Queries\ListUsers\ListUsersQuery;

/**
 * Service provider for the Users application layer.
 *
 * Registers command and query handlers with the bus.
 */
final class UsersApplicationServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->registerCommandHandlers();
        $this->registerQueryHandlers();
    }

    protected function registerCommandHandlers(): void
    {
        $commandBus = app(CommandBusContract::class);
        $commandBus->register([
            CreateUserCommand::class => CreateUserHandler::class,
            \Src\Application\Users\Commands\CreateInvitation\CreateInvitationCommand::class => \Src\Application\Users\Commands\CreateInvitation\CreateInvitationHandler::class,
            UpdateUserCommand::class => UpdateUserHandler::class,
            DeactivateUserCommand::class => DeactivateUserHandler::class,
            RestoreUserCommand::class => RestoreUserHandler::class,
            DeleteUserCommand::class => DeleteUserHandler::class,
        ]);
    }

    protected function registerQueryHandlers(): void
    {
        $queryBus = app(QueryBusContract::class);
        $queryBus->register([
            GetUserQuery::class => GetUserHandler::class,
            ListUsersQuery::class => ListUsersHandler::class,
            GetUserInviteInitialDataQuery::class => GetUserInviteInitialDataHandler::class,
        ]);
    }
}
