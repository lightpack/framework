<?php

namespace Lightpack\Console\Commands;

use Lightpack\Console\Command;
use Lightpack\Console\Views\FilterView;

class CreateFilter extends Command
{
    protected string $description = 'Create a new request filter class';
    protected string $usage = '<name> [--force]';

    public function run()
    {
        $className = $this->args->argument(0);
        $force = $this->args->has('force');

        if (null === $className) {
            $this->output->error("Please provide a filter class name.");

            return self::FAILURE;
        }

        if (! preg_match('/^[\w]+$/', $className)) {
            $this->output->error("Invalid filter class name.");

            return self::FAILURE;
        }

        $directory = './app/Filters';
        $filePath = DIR_ROOT . '/app/Filters/' . $className . '.php';

        if (file_exists($filePath) && ! $force) {
            $this->output->newline();
            $this->output->error("Filter already exists: {$directory}/{$className}.php");
            $this->output->line("Use --force to overwrite.");
            $this->output->newline();

            return self::FAILURE;
        }

        $template = FilterView::getTemplate();
        $template = str_replace('__FILTER_NAME__', $className, $template);

        file_put_contents($filePath, $template);
        $this->output->success("✓ Filter created: {$directory}/{$className}.php");

        return self::SUCCESS;
    }
}
