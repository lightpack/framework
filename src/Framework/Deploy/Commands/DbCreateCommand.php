<?php

namespace Lightpack\Deploy\Commands;

use Lightpack\Console\Command;
use Lightpack\Deploy\HasDeployConfigTrait;

/**
 * Create a new MySQL database and user on a remote server.
 *
 * Designed for adding a second (or third) application to an already-provisioned
 * server. Each application should have its own dedicated database and user.
 *
 * Uses the lp-mysql-create wrapper (installed during provisioning) which runs
 * MySQL via root socket auth — no root password required.
 *
 * A secure random password is generated for the new database user automatically.
 *
 * Usage:
 *   php console db:create production --db=shopdb
 *   php console db:create production --db=shopdb --user=shopuser
 */
class DbCreateCommand extends Command
{
    use HasDeployConfigTrait;

    protected string $description = 'Create a database on a server';
    protected string $usage = '[<env>] [--db=<name>] [--user=<name>]';

    public function run()
    {
        $config = $this->loadConfig();

        if ($config === null) {
            return self::FAILURE;
        }

        $env = $this->resolveEnvironment($config);
        $envConfig = $this->getEnvConfig($config, $env);

        if ($envConfig === null) {
            $this->printEnvironmentError($config, $env);

            return self::FAILURE;
        }

        $dbName = $this->args->get('db');
        $dbUser = $this->args->get('user');

        if (empty($dbName)) {
            $this->output->newline();
            $this->output->info("→ Creating database on {$env} ({$envConfig['host']})");
            $this->output->newline();

            $dbName = $this->ask('Database name');
        }

        if (empty($dbName) || ! preg_match('/^[a-zA-Z0-9_]+$/', $dbName)) {
            $this->output->error('Database name may only contain letters, numbers, and underscores.');

            return self::FAILURE;
        }

        $dbUser = $dbUser ?? $this->askWithDefault('Database user', $dbName);

        if (! preg_match('/^[a-zA-Z0-9_]+$/', $dbUser)) {
            $this->output->error('Username may only contain letters, numbers, and underscores.');

            return self::FAILURE;
        }

        $dbPass = bin2hex(random_bytes(12));

        $this->output->info("→ Creating database [{$dbName}] on {$env} ({$envConfig['host']}) ...");
        $this->output->newline();

        $remoteScript = $this->buildCreateScript($dbName, $dbUser, $dbPass);
        $sshCommand = $this->buildSshCommand($envConfig, $remoteScript);
        $result = $this->executeRemote($sshCommand, 30);

        $this->output->newline();

        if (! $result['success']) {
            $this->output->error("Failed to create database (exit code: {$result['exit_code']}).");

            return self::FAILURE;
        }

        $isExistingDb = strpos($result['output'], 'DB_EXISTS:') !== false;
        $isExistingUser = strpos($result['output'], 'USER_EXISTS:') !== false;

        if ($isExistingDb) {
            $this->output->warning("→ Database '{$dbName}' already exists.");
        }

        if ($isExistingUser) {
            $this->output->warning("→ User '{$dbUser}' already exists — password is unchanged.");
        }

        if ($isExistingDb || $isExistingUser) {
            $this->output->newline();
        }

        if (! $isExistingDb && ! $isExistingUser) {
            $this->output->success('✓ Database and user created.');
            $this->output->newline();
            $this->output->info('→ Credentials — save these now, they will not be shown again:');
            $this->output->newline();
            $this->output->line("  DB_HOST: 127.0.0.1");
            $this->output->line("  DB_NAME: {$dbName}");
            $this->output->line("  DB_USER: {$dbUser}");
            $this->output->line("  DB_PSWD: {$dbPass}");
            $this->output->newline();
            $this->output->warning("Add these to your .env.{$env} file before deploying.");
        } elseif ($isExistingDb && ! $isExistingUser) {
            $this->output->success('✓ New user created, access granted to existing database.');
            $this->output->newline();
            $this->output->info('→ Credentials — save these now, they will not be shown again:');
            $this->output->newline();
            $this->output->line("  DB_HOST: 127.0.0.1");
            $this->output->line("  DB_NAME: {$dbName}");
            $this->output->line("  DB_USER: {$dbUser}");
            $this->output->line("  DB_PSWD: {$dbPass}");
            $this->output->newline();
            $this->output->warning("Add these to your .env.{$env} file before deploying.");
        } else {
            $this->output->success('✓ Access granted.');
        }

        return self::SUCCESS;
    }

    /**
     * Build the remote bash script.
     *
     * lp-mysql-create is installed by provisioning and runs MySQL via root
     * socket auth — no password ever needs to leave the local machine.
     */
    private function buildCreateScript(string $dbName, string $dbUser, string $dbPass): string
    {
        $nameArg = escapeshellarg($dbName);
        $userArg = escapeshellarg($dbUser);
        $passArg = escapeshellarg($dbPass);

        return <<<BASH
set -e
sudo lp-mysql-create {$nameArg} {$userArg} {$passArg}
echo "Database [{$dbName}] created, user [{$dbUser}] granted access."
BASH;
    }
}
