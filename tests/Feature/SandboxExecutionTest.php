<?php

namespace Tests\Feature;

use App\Contracts\PythonSandbox;
use App\Services\Sandbox\SandboxExecutionResult;
use Tests\TestCase;

class SandboxExecutionTest extends TestCase
{
    public function test_sandbox_run_endpoint_returns_execution_result(): void
    {
        $this->app->bind(PythonSandbox::class, fn () => new class implements PythonSandbox
        {
            public function run(string $code, string $stdin = ''): SandboxExecutionResult
            {
                return new SandboxExecutionResult(
                    stdout: "code: {$code}\nstdin: {$stdin}",
                    stderr: '',
                    exitCode: 0,
                    timedOut: false,
                    wallTimeMs: 12,
                    driver: 'fake',
                );
            }
        });

        $response = $this->postJson(route('site.layouts.sandbox.run'), [
            'code' => 'print("hi")',
            'stdin' => "Ada\n",
        ]);

        $response
            ->assertOk()
            ->assertJsonPath('stderr', '')
            ->assertJsonPath('exit_code', 0)
            ->assertJsonPath('timed_out', false)
            ->assertJsonPath('wall_time_ms', 12)
            ->assertJsonPath('driver', 'fake')
            ->assertJsonPath('ok', true);

        $this->assertStringContainsString('code: print("hi")', (string) $response->json('stdout'));
        $this->assertStringContainsString('stdin: Ada', (string) $response->json('stdout'));
    }

    public function test_sandbox_run_endpoint_validates_payload(): void
    {
        $response = $this->postJson(route('site.layouts.sandbox.run'), [
            'code' => '',
        ]);

        $response->assertStatus(422)->assertJsonValidationErrors(['code']);
    }
}
