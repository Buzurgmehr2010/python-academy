<?php

namespace Tests\Feature;

use App\Contracts\SandboxCodeAssistant;
use App\Services\AI\CodeAssistantResult;
use Tests\TestCase;

class SandboxAssistantTest extends TestCase
{
    public function test_sandbox_assist_endpoint_returns_gemini_response_shape(): void
    {
        $this->app->bind(SandboxCodeAssistant::class, fn () => new class implements SandboxCodeAssistant
        {
            public function assist(
                string $prompt,
                string $code,
                string $stdin = '',
                string $stdout = '',
                string $stderr = '',
            ): CodeAssistantResult {
                return new CodeAssistantResult(
                    text: "Ошибка в отступах.\nИсправьте блок if.",
                    generatedCode: ['print("fixed")'],
                    executionOutput: ['fixed'],
                    provider: 'gemini',
                    model: 'gemini-test',
                );
            }
        });

        $response = $this->postJson(route('site.layouts.sandbox.assist'), [
            'prompt' => 'почему ошибка?',
            'code' => 'print("hi")',
            'stdin' => '',
            'stdout' => '',
            'stderr' => 'IndentationError',
        ]);

        $response
            ->assertOk()
            ->assertJsonPath('provider', 'gemini')
            ->assertJsonPath('model', 'gemini-test')
            ->assertJsonPath('generated_code.0', 'print("fixed")')
            ->assertJsonPath('execution_output.0', 'fixed');

        $this->assertStringContainsString('Ошибка', (string) $response->json('text'));
    }
}
