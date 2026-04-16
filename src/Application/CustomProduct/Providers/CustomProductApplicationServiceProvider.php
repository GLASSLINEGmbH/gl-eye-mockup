<?php

declare(strict_types=1);

namespace Src\Application\CustomProduct\Providers;

use Illuminate\Support\ServiceProvider;
use Src\Application\Bus\Contracts\CommandBusContract;
use Src\Application\CustomProduct\CommandHandlers\CreateCustomProductHandler;
use Src\Application\CustomProduct\CommandHandlers\DeleteCustomProductHandler;
use Src\Application\CustomProduct\CommandHandlers\UpdateCustomProductHandler;
use Src\Application\CustomProduct\Commands\CreateCustomProductCommand;
use Src\Application\CustomProduct\Commands\DeleteCustomProductCommand;
use Src\Application\CustomProduct\Commands\UpdateCustomProductCommand;

final class CustomProductApplicationServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->registerCommandHandlers();
    }

    protected function registerCommandHandlers(): void
    {
        $commandBus = app(CommandBusContract::class);
        $commandBus->register([
            CreateCustomProductCommand::class => CreateCustomProductHandler::class,
            UpdateCustomProductCommand::class => UpdateCustomProductHandler::class,
            DeleteCustomProductCommand::class => DeleteCustomProductHandler::class,
        ]);
    }
}
