<?php

namespace App\Services\AI;

readonly class CodeAssistantResult
{
    /**
     * @param  array<int, string>  $generatedCode
     * @param  array<int, string>  $executionOutput
     */
    public function __construct(
        public string $text,
        public array $generatedCode,
        public array $executionOutput,
        public string $provider,
        public string $model,
        public string $type, // Добавляем type
    ) {}

    public function toArray(): array
    {
        return [
            'text' => $this->text,
            'generated_code' => $this->generatedCode,
            'execution_output' => $this->executionOutput,
            'provider' => $this->provider,
            'model' => $this->model,
            'type' => $this->type,
        ];
    }
}
