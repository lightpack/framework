<?php

namespace Lightpack\Console\Commands;

use Lightpack\Console\Command;
use Lightpack\Console\Console;

class ListCommands extends Command
{
    protected string $description = 'List all available commands';

    public function run()
    {
        $commands = Console::getCommands();
        ksort($commands);

        $rows = [];
        $width = 0;

        foreach ($commands as $name => $handler) {
            // Handlers may be class names (before bootstrap) or instances.
            $handler = is_string($handler) ? new $handler : $handler;

            $signature = $handler->usage() === ''
                ? $name
                : "{$name} {$handler->usage()}";

            $rows[] = [$signature, $handler->describe()];
            $width = max($width, strlen($signature));
        }

        // Cap the column so unusually long signatures don't
        // stretch the padding for every other command.
        $width = min($width + 6, 72);

        $this->output->newline();
        $this->output->info('Available commands:');
        $this->output->newline();

        foreach ($rows as [$signature, $description]) {
            $this->output->pad("  {$signature}", $description, $width);
            $this->output->newline();
        }

        $this->output->newline();
        $this->output->line('Docs: https://lightpackphp.com/docs/v0.x/console');
        $this->output->newline();

        return self::SUCCESS;
    }
}
