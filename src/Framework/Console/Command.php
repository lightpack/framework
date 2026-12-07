<?php

namespace Lightpack\Console;

/**
 * Base class for all console commands.
 * Provides automatic access to Args, Output, and Prompt utilities.
 */
abstract class Command
{
    public const SUCCESS = 0;
    public const FAILURE = 1;

    /**
     * Short description shown by the `list` command.
     */
    protected string $description = '';

    /**
     * Optional argument/option signature shown next to the command name,
     * e.g. '<name> [--force]'. Positional arguments only; exclude the
     * command name itself.
     */
    protected string $usage = '';

    protected Args $args;
    protected Output $output;
    protected Prompt $prompt;

    /**
     * Initialize command with dependencies
     */
    public function __construct(array $arguments = [])
    {
        $this->args = new Args($arguments);
        $this->output = new Output;
        $this->prompt = new Prompt;
    }

    /**
     * Short description of what the command does.
     */
    public function describe(): string
    {
        return $this->description;
    }

    /**
     * Argument/option signature (without the command name).
     */
    public function usage(): string
    {
        return $this->usage;
    }

    /**
     * Execute the command.
     *
     * Commands may return an integer exit code (0 for success, non-zero for failure)
     * or omit the return entirely, in which case the command is treated as successful.
     */
    abstract public function run();
}
