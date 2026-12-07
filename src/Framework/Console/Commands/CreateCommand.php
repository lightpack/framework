<?php

namespace Lightpack\Console\Commands;

use Lightpack\Console\Command;
use Lightpack\Console\Views\CommandView;

class CreateCommand extends Command
{
    protected string $description = 'Create a new console command class';
    protected string $usage = '<name> [--force]';

    public function run()
    {
        $className = $this->args->argument(0);
        $force = $this->args->has('force');

        if (null === $className) {
            $this->output->error("Please provide a command class name.");

            return self::FAILURE;
        }

        if (! preg_match('/^[\w]+$/', $className)) {
            $this->output->error("Invalid command class name.");

            return self::FAILURE;
        }

        $directory = './app/Commands';
        $filePath = DIR_ROOT . '/app/Commands/' . $className . '.php';

        if (file_exists($filePath) && ! $force) {
            $this->output->newline();
            $this->output->error("Command already exists: {$directory}/{$className}.php");
            $this->output->line("Use --force to overwrite.");
            $this->output->newline();

            return self::FAILURE;
        }

        $template = CommandView::getTemplate();
        $template = str_replace('__COMMAND_NAME__', $className, $template);

        file_put_contents($filePath, $template);
        $this->output->success("✓ Command created: {$directory}/{$className}.php");

        return self::SUCCESS;
    }
}
