<?php

namespace Lightpack\Console\Commands;

use Lightpack\Console\Command;

class SeedCommand extends Command
{
    protected string $description = 'Run database seeders';
    protected string $usage = '[<seeder>] [--force]';

    public function run()
    {
        $this->output->newline();

        $className = $this->args->argument(0) ?? 'DatabaseSeeder';
        $force = $this->args->has('force');

        // Build fully qualified class name
        $fullyQualifiedClass = "Database\\Seeders\\{$className}";

        if (! class_exists($fullyQualifiedClass)) {
            $this->output->error("✖ Seeder class '{$fullyQualifiedClass}' not found");

            return self::FAILURE;
        }

        $confirm = $force || $this->prompt->confirm('Are you sure you want to continue?', false);

        if ($confirm) {
            (new $fullyQualifiedClass)->seed();
            $this->output->newline();
            $this->output->success("✔ Seeded: {$className}");
        } else {
            $this->output->newline();
            $this->output->success("✔ Database seeding cancelled");
        }

        return self::SUCCESS;
    }
}
