<?php

namespace App\Services\AI;

use App\Contracts\SandboxCodeAssistant;
use OpenAI\Laravel\Facades\OpenAI;
use RuntimeException;

class OpenAISandboxCodeAssistant implements SandboxCodeAssistant
{
    public function __construct(
        private readonly ?string $openAIApiKey,
        private readonly string $openAIModel,
    ) {}

    public function assist(
        string $prompt,
        string $code,
        string $stdin = '',
        string $stdout = '',
        string $stderr = '',
        string $type = 'assist', // Добавляем параметр type
    ): CodeAssistantResult {
        if (blank($this->openAIApiKey)) {
            throw new RuntimeException('OpenAI API key is not configured. Set OPENAI_API_KEY in .env.');
        }

        $client = OpenAI::client($this->openAIApiKey);

        $messages = [];

        if ($type === 'verify_solution') {
            $messages[] = ['role' => 'system', 'content' => implode("\n", [
                'Ты эксперт по Python-коду. Твоя задача — быстро и точно определить, решает ли предоставленный код задачу.',
                'Отвечай только "YES" или "NO", затем подробно объясни причину, если ответ "NO".',
                'Не генерируй код, только текст.',
                'Отвечай только на русском языке.',
            ])];
            $messages[] = ['role' => 'user', 'content' => implode("\n\n", [
                trim($prompt),
                'Код пользователя:',
                "```python\n".trim($code)."\n```",
                'Результат выполнения (stdout):',
                "```text\n".($stdout !== '' ? $stdout : '<пусто>')."\n```",
                'Ошибки выполнения (stderr):',
                "```text\n".($stderr !== '' ? $stderr : '<пусто>')."\n```",
            ])];
        } else {
            $messages[] = ['role' => 'system', 'content' => implode("\n", [
                'Ты помощник в песочнице Python Academy.',
                'Отвечай только на русском языке.',
                'Будь практичным: сначала объясни проблему, затем дай шаги исправления.',
                'Если уместно, покажи исправленный код в markdown-блоке ```python.',
                'Если контекста недостаточно, честно скажи, чего не хватает.',
            ])];

            $messages[] = ['role' => 'user', 'content' => implode("\n\n", [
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
            ])];
        }

        $response = $client->chat()->create([
            'model' => $this->openAIModel,
            'messages' => $messages,
            'temperature' => 0.2,
            'max_tokens' => 4096,
        ]);

        $text = $response->choices[0]->message->content ?? '';
        $generatedCode = [];

        // Extract code blocks from the text
        preg_match_all('/```(?:python|py)?\s*\n([\s\S]*?)```/i', $text, $matches);
        if (!empty($matches[1])) {
            $generatedCode = array_map('trim', $matches[1]);
        }

        if (trim($text) === '') {
            $text = 'OpenAI не вернул текстовое объяснение. Попробуйте уточнить вопрос к коду.';
        }

        return new CodeAssistantResult(
            text: $text,
            generatedCode: $generatedCode,
            executionOutput: [], // OpenAI chat models don't provide direct execution output
            provider: 'openai',
            model: $response->model,
            type: $type, // Передаем type в CodeAssistantResult
        );
    }
}