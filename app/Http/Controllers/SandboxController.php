<?php

namespace App\Http\Controllers;

use App\Contracts\PythonSandbox;
use App\Contracts\SandboxCodeAssistant;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Throwable;

class SandboxController extends Controller
{
    public function __construct(
        private readonly PythonSandbox $sandbox,
        private readonly SandboxCodeAssistant $assistant,
    ) {}

    public function run(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'code' => ['required_without:file_path', 'string', 'max:20000'],
            'stdin' => ['nullable', 'string', 'max:4000'],
            'file_path' => ['nullable', 'string', 'max:255'],
        ]);

        if (! empty($validated['file_path'])) {
            $path = base_path($validated['file_path']);

            if (! is_file($path)) {
                return response()->json([
                    'message' => 'Python file not found.',
                ], 404);
            }

            $output = [];
            $status = 0;
            exec(sprintf('python3 %s 2>&1', escapeshellarg($path)), $output, $status);

            return response()->json([
                'stdout' => implode("\n", $output),
                'stderr' => '',
                'exit_code' => $status,
            ]);
        }

        try {
            $result = $this->sandbox->run(
                $validated['code'],
                $validated['stdin'] ?? '',
            );

            return response()->json($result->toArray());
        } catch (Throwable $exception) {
            report($exception);

            return response()->json([
                'message' => $exception->getMessage() ?: 'Sandbox execution failed.',
            ], 500);
        }
    }

    public function assist(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'prompt' => ['nullable', 'string', 'max:4000'],
            'code' => ['required', 'string', 'max:20000'],
            'stdin' => ['nullable', 'string', 'max:4000'],
            'stdout' => ['nullable', 'string', 'max:12000'],
            'stderr' => ['nullable', 'string', 'max:12000'],
            'type' => ['nullable', 'string', 'in:assist,verify_solution'], // Возвращаем 'verify_solution'
        ]);

        try {
            $result = $this->assistant->assist(
                prompt: $validated['prompt'] ?? '',
                code: $validated['code'],
                stdin: $validated['stdin'] ?? '',
                stdout: $validated['stdout'] ?? '',
                stderr: $validated['stderr'] ?? '',
                type: $validated['type'] ?? 'assist', // Передаем type в ассистент
            );

            return response()->json($result->toArray());
        } catch (Throwable $exception) {
            report($exception);

            return response()->json([
                'message' => $exception->getMessage() ?: 'Gemini assistant failed.',
            ], 500);
        }
    }
}
