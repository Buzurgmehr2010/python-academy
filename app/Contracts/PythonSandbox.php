<?php

namespace App\Contracts;

use App\Services\Sandbox\SandboxExecutionResult;

interface PythonSandbox
{
    public function run(string $code, string $stdin = ''): SandboxExecutionResult;
}
