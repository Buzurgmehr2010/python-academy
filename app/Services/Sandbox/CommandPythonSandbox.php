<?php

namespace App\Services\Sandbox;

use App\Contracts\PythonSandbox;
use Symfony\Component\Process\Exception\ProcessTimedOutException;
use Symfony\Component\Process\Process;

class CommandPythonSandbox extends AbstractPythonSandbox implements PythonSandbox
{
    public function __construct(
        private readonly string $commandTemplate,
        private readonly string $workingDirectory,
        private readonly float $timeoutSeconds,
    ) {}

    public function run(string $code, string $stdin = ''): SandboxExecutionResult
    {
        $workspace = $this->createWorkspace($this->workingDirectory, $code);

        $command = strtr($this->commandTemplate, [
            '{code_path}' => escapeshellarg($workspace['codePath']),
            '{workdir}' => escapeshellarg($workspace['runDirectory']),
        ]);

        $process = Process::fromShellCommandline(
            $command,
            $workspace['runDirectory'],
            ['PYTHONIOENCODING' => 'utf-8'],
            str_replace("\r\n", "\n", $stdin),
            $this->timeoutSeconds,
        );

        $startedAt = microtime(true);

        try {
            $process->run();

            return new SandboxExecutionResult(
                stdout: $process->getOutput(),
                stderr: $process->getErrorOutput(),
                exitCode: $process->getExitCode(),
                timedOut: false,
                wallTimeMs: (int) round((microtime(true) - $startedAt) * 1000),
                driver: 'command',
            );
        } catch (ProcessTimedOutException) {
            return new SandboxExecutionResult(
                stdout: $process->getOutput(),
                stderr: trim($process->getErrorOutput().PHP_EOL.'Execution timed out.'),
                exitCode: null,
                timedOut: true,
                wallTimeMs: (int) round((microtime(true) - $startedAt) * 1000),
                driver: 'command',
            );
        } finally {
            $this->destroyWorkspace($workspace['runDirectory']);
        }
    }
}
