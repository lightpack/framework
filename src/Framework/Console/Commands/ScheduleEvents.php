<?php

namespace Lightpack\Console\Commands;

use Lightpack\Console\Command;
use Lightpack\Schedule\Schedule;

class ScheduleEvents extends Command
{
    protected string $description = 'Run due scheduled events';

    /** @var Schedule */
    protected $schedule;

    public function run()
    {
        $this->schedule = schedule();
        $this->schedule->run();

        return self::SUCCESS;
    }
}
