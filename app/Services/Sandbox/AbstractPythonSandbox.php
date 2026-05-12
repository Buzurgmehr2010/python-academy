<?php

namespace App\Services\Sandbox;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

abstract class AbstractPythonSandbox
{
    /**
     * @return array{runDirectory: string, codePath: string}
     */
    protected function createWorkspace(string $workingDirectory, string $code): array
    {
        File::ensureDirectoryExists($workingDirectory);

        $runDirectory = $workingDirectory.'/run-'.Str::uuid();
        File::ensureDirectoryExists($runDirectory);

        $codePath = $runDirectory.'/main.py';
        File::put($codePath, str_replace("\r\n", "\n", $code));

        return [
            'runDirectory' => $runDirectory,
            'codePath' => $codePath,
        ];
    }

    protected function destroyWorkspace(string $runDirectory): void
    {
        File::deleteDirectory($runDirectory);
    }
}
