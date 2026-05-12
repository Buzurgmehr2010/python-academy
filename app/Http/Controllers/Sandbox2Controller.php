<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SandboxAward;
use App\Models\Certificate;
use Auth;
use Illuminate\Support\Str;

class Sandbox2Controller extends Controller
{
    public function index()
    {
        return view('site.layouts.sandbox2');
    }
    public function reset(Request $request)
    {
    if (!Auth::check()) {
        return response()->json(['message' => 'Unauthorized'], 401);
    }

    $user = Auth::user();
    
    // Удаляем все записи о наградах пользователя
    $user->awardedTasks()->detach();
    
    return response()->json([
        'success' => true,
        'message' => 'Progress reset successfully'
    ]);
    }
    public function run(Request $request)
    {
        $request->validate([
            'code' => 'required|string',
            'stdin' => 'nullable|string',
        ]);

        $code = $request->input('code');
        $stdin = $request->input('stdin', '');

        // Создаем временные файлы
        $codeFile = tempnam(sys_get_temp_dir(), 'python_code_');
        $stdinFile = tempnam(sys_get_temp_dir(), 'python_stdin_');
        $stdoutFile = tempnam(sys_get_temp_dir(), 'python_stdout_');
        $stderrFile = tempnam(sys_get_temp_dir(), 'python_stderr_');

        file_put_contents($codeFile, $code);
        file_put_contents($stdinFile, $stdin);

        $startTime = microtime(true);
        
        // Выполняем Python код
        $command = sprintf(
            'timeout 10 python3 %s < %s > %s 2> %s',
            escapeshellarg($codeFile),
            escapeshellarg($stdinFile),
            escapeshellarg($stdoutFile),
            escapeshellarg($stderrFile)
        );

        exec($command, $output, $exitCode);

        $endTime = microtime(true);
        $executionTime = round($endTime - $startTime, 3);

        $stdout = file_exists($stdoutFile) ? file_get_contents($stdoutFile) : '';
        $stderr = file_exists($stderrFile) ? file_get_contents($stderrFile) : '';

        // Удаляем временные файлы
        unlink($codeFile);
        unlink($stdinFile);
        unlink($stdoutFile);
        unlink($stderrFile);

        return response()->json([
            'stdout' => $stdout,
            'stderr' => $stderr,
            'exit_code' => $exitCode,
            'time' => $executionTime,
            'success' => $exitCode === 0,
        ]);
    }

    public function award(Request $request)
    {
        if (!Auth::check()) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $request->validate([
            'context_key' => 'required|string',
            'title' => 'nullable|string',
            'points' => 'nullable|integer|min:1|max:1000',
        ]);

        $user = Auth::user();
        $contextKey = $request->input('context_key');
        $title = $request->input('title', 'Example');
        $pointsToAdd = $request->input('points', config('sandbox.reward.example_points', 10));

        // Проверяем, не начислены ли уже очки за этот пример
        $award = SandboxAward::where('user_id', $user->id)
            ->where('context_key', $contextKey)
            ->first();

        if ($award) {
            return response()->json([
                'awarded' => false,
                'message' => 'Points already awarded for this example',
            ]);
        }

        // Создаем новую запись о награде
        SandboxAward::create([
            'user_id' => $user->id,
            'context_key' => $contextKey,
            'title' => $title,
            'points' => $pointsToAdd,
        ]);

        // Увеличиваем очки пользователя
        $user->increment('points', $pointsToAdd);

        $certificateCreated = false;
        $newPoints = $user->fresh()->points;

        // Проверяем, достигнут ли порог для сертификата
        if ($newPoints >= config('sandbox.reward.certificate_threshold', 100)) {
            $existingCertificate = Certificate::where('user_id', $user->id)->first();

            if (!$existingCertificate) {
                Certificate::create([
                    'user_id' => $user->id,
                    'course_id' => null,
                    'unique_id' => (string) Str::uuid(),
                ]);
                $certificateCreated = true;
            }
        }

        return response()->json([
            'awarded' => true,
            'points' => $pointsToAdd,
            'total_points' => $newPoints,
            'certificate' => $certificateCreated,
        ]);
    }
}