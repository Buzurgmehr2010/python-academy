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
        string $type = 'assist', // Добавляем параметр type
    ): CodeAssistantResult {
        if (blank($this->apiKey)) {
            throw new RuntimeException('Gemini API key is not configured. Set GEMINI_API_KEY in .env.');
        }

        $client = \Gemini::client($this->apiKey);

        if ($type === 'verify_solution') {
            $systemInstruction = implode("\n", [
                'Ты эксперт по Python-коду. Твоя задача — быстро и точно определить, решает ли предоставленный код задачу.',
                'Отвечай только "YES" или "NO", затем подробно объясни причину, если ответ "NO".',
                'Не генерируй код, только текст.',
                'Отвечай только на русском языке.',
            ]);
        } else {
            $systemInstruction = implode("\n", [
                'Ты помощник в песочнице Python Academy.',
                'Отвечай только на русском языке.',
                'Будь практичным: сначала объясни проблему, затем дай шаги исправления.',
                'Если уместно, покажи исправленный код в markdown-блоке ```python.',
                'Если контекста недостаточно, честно скажи, чего не хватает.',
            ]);
        }

        $model = $client->generativeModel(model: $this->model)
            ->withSystemInstruction(Content::parse($systemInstruction))
            ->withGenerationConfig(new GenerationConfig(
                maxOutputTokens: 4096,
                temperature: 0.2,
            ));

        if ($this->enableCodeExecution) {
            $model->withTool(new Tool(codeExecution: CodeExecution::from()));
        }

        $promptContent = $this->buildPrompt(
            prompt: $prompt,
            code: $code,
            stdin: $stdin,
            stdout: $stdout,
            stderr: $stderr,
            type: $type, // Передаем type в buildPrompt
        );

        $response = $model->generateContent($promptContent);

        $candidate = $response->candidates[0] ?? null;
        $geminiParts = $candidate?->content->parts ?? [];

        $finalTextParts = [];
        $generatedCode = [];
        $executionOutput = [];

        foreach ($geminiParts as $part) {
            if ($part->text !== null && trim($part->text) !== '') {
                $currentText = trim($part->text);
                // Извлекаем блоки кода из текстовых частей и добавляем их в generatedCode
                $currentText = preg_replace_callback('/```(?:python|py)?\s*\n([\s\S]*?)```/i', function ($matches) use (&$generatedCode) {
                    $generatedCode[] = trim($matches[1]);
                    return ''; // Удаляем блок кода из текста
                }, $currentText);

                if (trim($currentText) !== '') {
                    $finalTextParts[] = trim($currentText);
                }
            }

            if ($part->executableCode !== null) {
                $generatedCode[] = $part->executableCode->code;
            }

            if ($part->codeExecutionResult !== null && $part->codeExecutionResult->output !== null && trim($part->codeExecutionResult->output) !== '') {
                $executionOutput[] = trim($part->codeExecutionResult->output);
            }
        }

        $text = trim(implode("\n\n", $finalTextParts));

        if ($text === '') {
            $text = 'Gemini не вернул текстовое объяснение. Попробуйте уточнить вопрос к коду.';
        }

        return new CodeAssistantResult(
            text: $text,
            generatedCode: $generatedCode,
            executionOutput: $executionOutput,
            provider: 'gemini',
            model: $response->modelVersion ?? $this->model,
            type: $type, // Передаем type в CodeAssistantResult
        );
    }

    private function buildPrompt(
        string $prompt,
        string $code,
        string $stdin,
        string $stdout,
        string $stderr,
        string $type = 'assist', // Добавляем параметр type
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
            'Нужен ответ как от наставника: подробно, ясно, с конкретным исправлением и разбором ошибок.',
        ]);
    }
}
