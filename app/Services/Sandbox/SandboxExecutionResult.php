<?php

namespace App\Services\Sandbox;

readonly class SandboxExecutionResult
{
    public function __construct(
        public string $stdout,
        public string $stderr,
        public ?int $exitCode,
        public bool $timedOut,
        public int $wallTimeMs,
        public string $driver,
    ) {}

    public function succeeded(): bool
    {
        return ! $this->timedOut && $this->exitCode === 0;
    }

    public function toArray(): array
    {
        return [
            'stdout' => $this->stdout,
            'stderr' => $this->stderr,
            'exit_code' => $this->exitCode,
            'timed_out' => $this->timedOut,
            'wall_time_ms' => $this->wallTimeMs,
            'driver' => $this->driver,
            'ok' => $this->succeeded(),
        ];
    }
}
