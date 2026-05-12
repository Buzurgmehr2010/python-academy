<?php

namespace App\Services\Sandbox;

use App\Contracts\PythonSandbox;
use RuntimeException;
use Symfony\Component\Process\Exception\ProcessTimedOutException;
use Symfony\Component\Process\ExecutableFinder;
use Symfony\Component\Process\Process;

class NsJailPythonSandbox extends AbstractPythonSandbox implements PythonSandbox
{
    public function __construct(
        private readonly string $binary,
        private readonly string $pythonBinary,
        private readonly string $workingDirectory,
        private readonly float $timeoutSeconds,
        private readonly int $memoryLimitMb,
        private readonly int $cpuLimitSeconds,
        private readonly int $maxOpenFiles,
        private readonly int $uid,
        private readonly int $gid,
        private readonly ?string $seccompPolicyPath = null,
    ) {}

    public function run(string $code, string $stdin = ''): SandboxExecutionResult
    {
        $workspace = $this->createWorkspace($this->workingDirectory, $code);
        $binary = $this->resolveBinary();

        $arguments = [
            $binary,
            '-Mo',
            '-q',
            '--chroot', '/',
            '--cwd', '/sandbox',
            '--user', (string) $this->uid,
            '--group', (string) $this->gid,
            '--time_limit', (string) max(1, (int) ceil($this->timeoutSeconds)),
            '--rlimit_as', (string) max(64, $this->memoryLimitMb),
            '--rlimit_cpu', (string) max(1, $this->cpuLimitSeconds),
            '--rlimit_nofile', (string) max(16, $this->maxOpenFiles),
            '-R', '/',
            '-B', $workspace['runDirectory'].':/sandbox',
        ];

        if ($this->seccompPolicyPath !== null && $this->seccompPolicyPath !== '') {
            $arguments[] = '-P';
            $arguments[] = $this->seccompPolicyPath;
        }

        $arguments[] = '--';
        $arguments[] = $this->pythonBinary;
        $arguments[] = '/sandbox/main.py';

        $process = new Process(
            command: $arguments,
            cwd: $workspace['runDirectory'],
            env: ['PYTHONIOENCODING' => 'utf-8'],
            input: str_replace("\r\n", "\n", $stdin),
            timeout: $this->timeoutSeconds,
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
                driver: 'nsjail',
            );
        } catch (ProcessTimedOutException) {
            return new SandboxExecutionResult(
                stdout: $process->getOutput(),
                stderr: trim($process->getErrorOutput().PHP_EOL.'Execution timed out.'),
                exitCode: null,
                timedOut: true,
                wallTimeMs: (int) round((microtime(true) - $startedAt) * 1000),
                driver: 'nsjail',
            );
        } finally {
            $this->destroyWorkspace($workspace['runDirectory']);
        }
    }

    private function resolveBinary(): string
    {
        $finder = new ExecutableFinder;
        $resolved = str_contains($this->binary, '/')
            ? (is_executable($this->binary) ? $this->binary : null)
            : $finder->find($this->binary);

        if ($resolved === null) {
            throw new RuntimeException("NsJail binary [{$this->binary}] was not found. Install nsjail or switch PYTHON_SANDBOX_DRIVER.");
        }

        return $resolved;
    }
}
