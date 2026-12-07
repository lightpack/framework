<?php

namespace Lightpack\Console;

use Lightpack\Console\Commands\CreateCommand;
use Lightpack\Console\Commands\CreateConfig;
use Lightpack\Console\Commands\CreateController;
use Lightpack\Console\Commands\CreateEnv;
use Lightpack\Console\Commands\CreateEvent;
use Lightpack\Console\Commands\CreateFactory;
use Lightpack\Console\Commands\CreateFilter;
use Lightpack\Console\Commands\CreateJob;
use Lightpack\Console\Commands\CreateMail;
use Lightpack\Console\Commands\CreateMigration;
use Lightpack\Console\Commands\CreateModel;
use Lightpack\Console\Commands\CreateProvider;
use Lightpack\Console\Commands\CreateRequest;
use Lightpack\Console\Commands\CreateSeeder;
use Lightpack\Console\Commands\CreateTool;
use Lightpack\Console\Commands\CreateTransformer;
use Lightpack\Console\Commands\GenerateAppKey;
use Lightpack\Console\Commands\LinkStorage;
use Lightpack\Console\Commands\ListCommands;
use Lightpack\Console\Commands\ProcessJobs;
use Lightpack\Console\Commands\RetryFailedJobs;
use Lightpack\Console\Commands\RouteListCommand;
use Lightpack\Console\Commands\RunMigrationDown;
use Lightpack\Console\Commands\RunMigrationUp;
use Lightpack\Console\Commands\ScheduleEvents;
use Lightpack\Console\Commands\SeedCommand;
use Lightpack\Console\Commands\ServeCommand;
use Lightpack\Console\Commands\UnlinkStorage;
use Lightpack\Console\Commands\WatchCommand;
use Lightpack\Deploy\Commands\DbBackupCommand;
use Lightpack\Deploy\Commands\DbCreateCommand;
use Lightpack\Deploy\Commands\DbDropCommand;
use Lightpack\Deploy\Commands\DbRestoreCommand;
use Lightpack\Deploy\Commands\DeployCommand;
use Lightpack\Deploy\Commands\EnvPullCommand;
use Lightpack\Deploy\Commands\LogsTailCommand;
use Lightpack\Deploy\Commands\LogsViewCommand;
use Lightpack\Deploy\Commands\ProvisionCommand;
use Lightpack\Deploy\Commands\RollbackCommand;
use Lightpack\Deploy\Commands\ScheduleRemoveCommand;
use Lightpack\Deploy\Commands\ScheduleSetupCommand;
use Lightpack\Deploy\Commands\ScheduleStatusCommand;
use Lightpack\Deploy\Commands\ServerQueueListCommand;
use Lightpack\Deploy\Commands\ServerQueueLogsTailCommand;
use Lightpack\Deploy\Commands\ServerQueueLogsViewCommand;
use Lightpack\Deploy\Commands\ServerQueueRestartCommand;
use Lightpack\Deploy\Commands\ServerQueueSetupCommand;
use Lightpack\Deploy\Commands\ServerQueueStartCommand;
use Lightpack\Deploy\Commands\ServerQueueStatusCommand;
use Lightpack\Deploy\Commands\ServerQueueStopCommand;
use Lightpack\Deploy\Commands\ServerRunCommand;
use Lightpack\Deploy\Commands\SiteAddCommand;
use Lightpack\Deploy\Commands\SiteRemoveCommand;
use Lightpack\Deploy\Commands\SslCommand;
use Lightpack\Lang\Commands\CreateLangCommand;

class Console
{
    private static $commands = [
        'create:env' => CreateEnv::class,
        'create:event' => CreateEvent::class,
        'create:model' => CreateModel::class,
        'create:filter' => CreateFilter::class,
        'create:command' => CreateCommand::class,
        'link:storage' => LinkStorage::class,
        'list' => ListCommands::class,
        'unlink:storage' => UnlinkStorage::class,
        'create:provider' => CreateProvider::class,
        'create:migration' => CreateMigration::class,
        'create:controller' => CreateController::class,
        'create:transformer' => CreateTransformer::class,
        'create:factory' => CreateFactory::class,
        'migrate:up' => RunMigrationUp::class,
        'migrate:down' => RunMigrationDown::class,
        'create:request' => CreateRequest::class,
        'jobs:run' => ProcessJobs::class,
        'create:job' => CreateJob::class,
        'create:mail' => CreateMail::class,
        'create:seeder' => CreateSeeder::class,
        'create:config' => CreateConfig::class,
        'db:seed' => SeedCommand::class,
        'schedule:events' => ScheduleEvents::class,
        'app:deploy' => DeployCommand::class,
        'app:rollback' => RollbackCommand::class,
        'server:provision' => ProvisionCommand::class,
        'server:site:add' => SiteAddCommand::class,
        'server:site:remove' => SiteRemoveCommand::class,
        'server:site:ssl' => SslCommand::class,
        'server:logs:view' => LogsViewCommand::class,
        'server:logs:tail' => LogsTailCommand::class,
        'server:queue:setup' => ServerQueueSetupCommand::class,
        'server:queue:list' => ServerQueueListCommand::class,
        'server:queue:start' => ServerQueueStartCommand::class,
        'server:queue:stop' => ServerQueueStopCommand::class,
        'server:queue:restart' => ServerQueueRestartCommand::class,
        'server:queue:status' => ServerQueueStatusCommand::class,
        'server:queue:logs:tail' => ServerQueueLogsTailCommand::class,
        'server:queue:logs:view' => ServerQueueLogsViewCommand::class,
        'server:schedule:setup' => ScheduleSetupCommand::class,
        'server:schedule:remove' => ScheduleRemoveCommand::class,
        'server:schedule:status' => ScheduleStatusCommand::class,
        'db:backup' => DbBackupCommand::class,
        'db:restore' => DbRestoreCommand::class,
        'db:create' => DbCreateCommand::class,
        'db:drop' => DbDropCommand::class,
        'server:env:pull' => EnvPullCommand::class,
        'server:run' => ServerRunCommand::class,
        'app:key' => GenerateAppKey::class,
        'app:serve' => ServeCommand::class,
        'watch' => WatchCommand::class,
        'jobs:retry' => RetryFailedJobs::class,
        'create:tool' => CreateTool::class,
        'create:lang' => CreateLangCommand::class,
        'route:list' => RouteListCommand::class,
    ];

    public static function register(string $command, Command $handler)
    {
        self::$commands[$command] = $handler;
    }

    public static function getCommandHandler(string $command, array $arguments = [])
    {
        if (! isset(self::$commands[$command])) {
            fputs(STDERR, "Invalid command: {$command}. Run 'list' to see all commands.\n");
            exit(1);
        }

        // Remove command name from arguments (first element)
        $commandArguments = array_slice($arguments, 1);

        return new self::$commands[$command]($commandArguments);
    }

    public static function run(?string $command = null, array $arguments = [])
    {
        if ($command === null) {
            $command = 'list';
        }

        $handler = self::getCommandHandler($command, $arguments);
        $exitCode = $handler->run() ?? 0;
        exit($exitCode);
    }

    public static function getCommands()
    {
        return self::$commands;
    }

    public static function bootstrap()
    {
        foreach (self::$commands as $command => $handler) {
            self::register($command, new $handler);
        }
    }
}
