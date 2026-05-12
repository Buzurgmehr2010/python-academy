<?php

namespace App\Services\AI;

use App\Contracts\SandboxCodeAssistant;
use Gemini\Data\CodeExecution;
use Gemini\Data\Content;
use Gemini\Data\GenerationConfig;
use Gemini\Data\Tool;
use RuntimeException;

class GeminiSandboxCodeAssistant implements SandboxCodeAssistant
{
    public function __construct(
        private readonly ?string $apiKey,
        private readonly string $model,
        private readonly bool $enableCodeExecution,
    ) {}

    public function assist(
        string $prompt,
        string $code,
        string $stdin = '',
        string $stdout = '',
        string $stderr = '',
    ): CodeAssistantResult {
        if (blank($this->apiKey)) {
            throw new RuntimeException('Gemini API key is not configured. Set GEMINI_API_KEY in .env.');
        }

        $client = \Gemini::client($this->apiKey);

        $model = $client
            ->generativeModel(model: $this->model)
            ->withSystemInstruction(Content::parse(implode("\n", [
                'Ты помощник в песочнице Python Academy.',
                'Отвечай только на русском языке.',
                'Будь практичным: сначала объясни проблему, затем дай шаги исправления.',
                'Если уместно, покажи исправленный код в markdown-блоке ```python.',
                'Если контекста недостаточно, честно скажи, чего не хватает.',
            ])))
            ->withGenerationConfig(new GenerationConfig(
                maxOutputTokens: 900,
                temperature: 0.2,
            ));

        if ($this->enableCodeExecution) {
            $model->withTool(new Tool(codeExecution: CodeExecution::from()));
        }

        $response = $model->generateContent($this->buildPrompt(
            prompt: $prompt,
            code: $code,
            stdin: $stdin,
            stdout: $stdout,
            stderr: $stderr,
        ));

        $candidate = $response->candidates[0] ?? null;
        $parts = $candidate?->content->parts ?? [];

        $textParts = [];
        $generatedCode = [];
        $executionOutput = [];

        foreach ($parts as $part) {
            if ($part->text !== null && trim($part->text) !== '') {
                $textParts[] = trim($part->text);
            }

            if ($part->executableCode !== null) {
                $generatedCode[] = $part->executableCode->code;
            }

            if ($part->codeExecutionResult !== null && trim($part->codeExecutionResult->output) !== '') {
                $executionOutput[] = trim($part->codeExecutionResult->output);
            }
        }

        $text = trim(implode("\n\n", $textParts));

        if ($text === '') {
            $text = 'Gemini не вернул текстовое объяснение. Попробуйте уточнить вопрос к коду.';
        }

        return new CodeAssistantResult(
            text: $text,
            generatedCode: $generatedCode,
            executionOutput: $executionOutput,
            provider: 'gemini',
            model: $response->modelVersion ?? $this->model,
        );
    }

    private function buildPrompt(
        string $prompt,
        string $code,
        string $stdin,
        string $stdout,
        string $stderr,
    ): string {
        return implode("\n\n", [
            'Запрос пользователя:',
            trim($prompt) !== '' ? trim($prompt) : 'Помоги разобраться с этим кодом.',
            'Текущий код:',
            "```python\n".trim($code)."\n```",
            'stdin:',
            "```text\n".($stdin !== '' ? $stdin : '<empty>')."\n```",
            'stdout:',
            "```text\n".($stdout !== '' ? $stdout : '<empty>')."\n```",
            'stderr:',
            "```text\n".($stderr !== '' ? $stderr : '<empty>')."\n```",
            'Нужен ответ как от наставника: коротко, ясно, с конкретным исправлением.',
        ]);
    }
}
