<?php

namespace Lightpack\Console\Commands;

use Lightpack\Console\Command;

class UnlinkStorage extends Command
{
    protected string $description = 'Remove the public/uploads symlink';

    public function run()
    {
        $link = DIR_ROOT . '/public/uploads';

        if (! is_link($link)) {
            $this->output->line("No symlink to remove.");
            $this->output->newline();

            return self::SUCCESS;
        }

        unlink($link);

        $this->output->success("✓ Unlinked storage");

        return self::SUCCESS;
    }
}
