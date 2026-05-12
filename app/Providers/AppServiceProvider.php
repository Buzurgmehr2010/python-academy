<?php

namespace App\Providers;

use App\Contracts\PythonSandbox;
use App\Contracts\SandboxCodeAssistant;
use App\Services\AI\GeminiSandboxCodeAssistant;
use App\Services\Sandbox\CommandPythonSandbox;
use App\Services\Sandbox\NsJailPythonSandbox;
use Illuminate\Support\ServiceProvider;
use Symfony\Component\Process\ExecutableFinder;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(PythonSandbox::class, function () {
            $driver = $this->resolveSandboxDriver();

            return match ($driver) {
                'nsjail' => new NsJailPythonSandbox(
                    binary: (string) config('sandbox.nsjail.binary', 'nsjail'),
                    pythonBinary: (string) config('sandbox.nsjail.python_binary', '/usr/bin/python3'),
                    workingDirectory: (string) config('sandbox.working_directory', storage_path('app/sandbox')),
                    timeoutSeconds: (float) config('sandbox.timeout_seconds', 5),
                    memoryLimitMb: (int) config('sandbox.nsjail.memory_limit_mb', 256),
                    cpuLimitSeconds: (int) config('sandbox.nsjail.cpu_limit_seconds', 5),
                    maxOpenFiles: (int) config('sandbox.nsjail.max_open_files', 64),
                    uid: (int) config('sandbox.nsjail.uid', 99999),
                    gid: (int) config('sandbox.nsjail.gid', 99999),
                    seccompPolicyPath: config('sandbox.nsjail.seccomp_policy') ?: null,
                ),
                'command' => new CommandPythonSandbox(
                    commandTemplate: (string) config('sandbox.command', 'python3 {code_path}'),
                    workingDirectory: (string) config('sandbox.working_directory', storage_path('app/sandbox')),
                    timeoutSeconds: (float) config('sandbox.timeout_seconds', 5),
                ),
                default => throw new \InvalidArgumentException("Unsupported sandbox driver [{$driver}]."),
            };
        });

        $this->app->singleton(SandboxCodeAssistant::class, function () {
            return new GeminiSandboxCodeAssistant(
                apiKey: config('services.gemini.api_key'),
                model: (string) config('services.gemini.model', 'gemini-2.5-flash'),
                enableCodeExecution: (bool) config('services.gemini.code_execution', true),
            );
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }

    private function resolveSandboxDriver(): string
    {
        $driver = (string) config('sandbox.driver', 'auto');

        if ($driver !== 'auto') {
            return $driver;
        }

        if (PHP_OS_FAMILY !== 'Linux') {
            return 'command';
        }

        $binary = (string) config('sandbox.nsjail.binary', 'nsjail');
        $finder = new ExecutableFinder;
        $resolved = str_contains($binary, '/')
            ? (is_executable($binary) ? $binary : null)
            : $finder->find($binary);

        return $resolved !== null ? 'nsjail' : 'command';
    }
}
