<?php

namespace App\Contracts;

use App\Services\AI\CodeAssistantResult;

interface SandboxCodeAssistant
{
    public function assist(
        string $prompt,
        string $code,
        string $stdin = '',
        string $stdout = '',
        string $stderr = '',
    ): CodeAssistantResult;
}
