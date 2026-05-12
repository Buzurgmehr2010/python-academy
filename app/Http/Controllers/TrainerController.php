<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

class TrainerController extends Controller
{
    // ✅ Список тестов для каждой задачи (храните на сервере!)
    private const TASK_TESTS = [
        1 => [ // Проверка палиндрома
            ['input' => '"А роза упала на лапу Азора"', 'expected' => true],
            ['input' => '"hello"', 'expected' => false],
            ['input' => '"12321"', 'expected' => true],
            ['input' => '"Python"', 'expected' => false],
        ],
        2 => [ // Уникальные значения
            ['input' => '[1, 2, 2, 3]', 'expected' => 3],
            ['input' => '[5, 5, 5]', 'expected' => 1],
            ['input' => '[]', 'expected' => 0],
        ],
        // ... добавьте тесты для всех 55 задач
    ];
    public function listCertificates(Request $request)
    {
    $query = \App\Models\Certificate::with('user') // Eager load the user relationship
        ->orderBy('created_at', 'desc');

    // Поиск по коду сертификата или ID пользователя
    if ($request->filled('search')) {
        $search = $request->input('search');
        $query->where(function($q) use ($search) {
            $q->where('unique_id', 'like', "%{$search}%");
            // Search by user ID or name if a number is provided
            if (is_numeric($search)) {
                $q->orWhere('user_id', $search);
            } else {
                $q->orWhereHas('user', function ($userQuery) use ($search) {
                    $userQuery->where('name', 'like', "%{$search}%");
                });
            }
        });
    }

    $certificates = $query->paginate(24)->withQueryString();

    return view('site.layouts.certificates', compact('certificates'));
}

    public function viewCertificate(string $code)
    {
        $certificate = \App\Models\Certificate::where('unique_id', $code)->firstOrFail();
        $user = $certificate->user;

        $userName = $user->name ?? __('Неизвестно');
        // Assuming 55 tasks and 10 points per task for a total of 550
        // You might want to get actual points from user's progress or certificate metadata
        $totalPoints = $user->points ?? 550; // Fallback to 550 if user points not available

        // Get completion date from certificate creation date
        $completedAt = $certificate->created_at;
        $issuedAt = $certificate->created_at->format('d.m.Y');

        return view('site.layouts.certificate_single', compact('code', 'userName', 'totalPoints', 'completedAt', 'issuedAt'));
    }

    public function verifyCertificate(string $code)
    {
        $exists = \App\Models\Certificate::where('unique_id', $code)->exists();
        return response()->json(['valid' => $exists]);
    }

    public function submitSolution(Request $request)
    {
        $request->validate([
            'task_id' => 'required|integer|min:1|max:55',
            'code' => 'required|string|max:50000', // макс. 50KB кода
            'language' => 'required|in:python3',
        ]);

        $taskId = (int) $request->input('task_id');
        $userCode = $request->input('code');
        $userId = Auth::id();

        // 🔒 1. Проверка: не начислял ли уже пользователь очки за эту задачу
        $alreadyAwarded = DB::table('trainer_awards')
            ->where('user_id', $userId)
            ->where('task_id', $taskId)
            ->where('awarded', true)
            ->exists();

        if ($alreadyAwarded) {
            return response()->json([
                'success' => true,
                'already_completed' => true,
                'message' => '✅ Вы уже выполнили это задание'
            ]);
        }

        // 🔒 2. Проверка: есть ли тесты для этой задачи
        $tests = self::TASK_TESTS[$taskId] ?? [];
        if (empty($tests)) {
            Log::warning("No tests configured for task {$taskId}");
            return response()->json([
                'success' => false,
                'error' => 'Configuration error'
            ], 500);
        }

        // 🔒 3. Запуск кода в безопасной среде (см. Шаг 2)
        $executionResult = $this->executeUserCode($userCode, $tests);

        // 🔒 4. Если все тесты прошли — начисляем очки
        if ($executionResult['all_tests_passed']) {
            DB::transaction(function () use ($userId, $taskId, $executionResult) {
                // Записываем факт награждения (идемпотентно)
                DB::table('trainer_awards')->updateOrInsert(
                    ['user_id' => $userId, 'task_id' => $taskId],
                    [
                        'awarded' => true,
                        'points' => 10,
                        'execution_time_ms' => $executionResult['total_time_ms'] ?? null,
                        'attempt_count' => DB::raw('attempt_count + 1'),
                        'updated_at' => now(),
                        'created_at' => DB::raw('COALESCE(created_at, NOW())'),
                    ]
                );

                // Обновляем общий счёт пользователя
                DB::table('users')
                    ->where('id', $userId)
                    ->increment('points', 10);
            });

            // 🔒 5. Возвращаем клиенту "токен" для обновления интерфейса
            return response()->json([
                'success' => true,
                'points_awarded' => 10,
                'total_points' => DB::table('users')->where('id', $userId)->value('points'),
                'tests_passed' => $executionResult['passed_count'],
                'tests_total' => $executionResult['total_count'],
            ]);
        }

        // ❌ Тесты не прошли — возвращаем детали для отладки
        return response()->json([
            'success' => false,
            'error' => $executionResult['error'] ?? 'Tests failed',
            'failed_test' => $executionResult['failed_test'] ?? null,
            'expected' => $executionResult['expected'] ?? null,
            'got' => $executionResult['got'] ?? null,
            'tests_passed' => $executionResult['passed_count'] ?? 0,
            'tests_total' => $executionResult['total_count'] ?? count($tests),
        ], 200); // 200, т.к. это не ошибка сервера, а ожидаемый результат
    }

    /**
     * 🔐 Запуск пользовательского кода в изолированной среде
     */
    private function executeUserCode(string $code, array $tests): array
    {
        // ⚠️ ВАЖНО: НИКОГДА не используйте eval() или exec() с пользовательским кодом напрямую!
        // Используйте один из безопасных вариантов ниже:

        // Вариант А: Песочница на основе Docker (рекомендуется)
        // return $this->runInDockerSandbox($code, $tests);

        // Вариант Б: Внешний сервис (Judge0, Piston API)
        return $this->runViaExternalJudge($code, $tests);

        // Вариант В: Pyodide в Web Worker (только для фронтенда, менее безопасно)
        // см. Шаг 3 ниже
    }

    /**
     * Запуск через внешний сервис типа Judge0 (https://judge0.com)
     */
    private function runViaExternalJudge(string $code, array $tests): array
    {
        $passed = 0;
        $failedTest = null;

        foreach ($tests as $index => $test) {
            // Формируем тестовый скрипт: код пользователя + вызов функции + проверка
            $testScript = $code . "\n\n" . $this->buildTestHarness($test, $index);

            $response = Http::timeout(30)->post('https://ce.judge0.com/submissions?base64_encoded=false&wait=true', [
                'source_code' => $testScript,
                'language_id' => 71, // Python 3.8.1
                'stdin' => '',
                'expected_output' => (string) $test['expected'],
                'cpu_time_limit' => 2, // 2 секунды на тест
                'memory_limit' => 128000, // 128 MB
            ]);

            if ($response->successful()) {
                $result = $response->json();
                if (($result['status']['id'] ?? 0) === 3) { // 3 = Accepted
                    $passed++;
                } else {
                    $failedTest = $index + 1;
                    break;
                }
            } else {
                return [
                    'all_tests_passed' => false,
                    'error' => 'Execution service unavailable',
                    'passed_count' => $passed,
                    'total_count' => count($tests),
                ];
            }
        }

        return [
            'all_tests_passed' => $passed === count($tests),
            'passed_count' => $passed,
            'total_count' => count($tests),
            'failed_test' => $failedTest,
        ];
    }

    /**
     * Генерирует код для проверки одного теста
     */
    private function buildTestHarness(array $test, int $index): string
    {
        // Пример для задачи "is_palindrome":
        // Пользовательский код должен определить функцию is_palindrome(text)
        // Мы вызываем её и сравниваем результат с ожидаемым
        $input = $test['input'];
        $expected = var_export($test['expected'], true);

        return <<<PYTHON
# Тест #{$index}
try:
    result = is_palindrome({$input})
    if result == {$expected}:
        print("TEST_{$index}:PASS")
    else:
        print(f"TEST_{$index}:FAIL|expected:{$expected}|got:{result}")
except Exception as e:
    print(f"TEST_{$index}:ERROR|{e}")
PYTHON;
    }
}