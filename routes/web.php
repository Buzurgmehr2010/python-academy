<?php

use App\Http\Controllers\CertificateController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\LessonController;
use App\Http\Controllers\ModuleController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProgressController;
use App\Http\Controllers\SandboxController;
use App\Http\Controllers\Sandbox2Controller;
use App\Http\Controllers\SubmissionController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\TrainerController;
use App\Http\Controllers\UserController;
use App\Models\Module;
use Database\Seeders\CoursesSeeder;
use Database\Seeders\LessonsSeeder;
use Database\Seeders\ModulesSeeder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

Route::get('/', function () {
    return view('site.layouts.app');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

$resolveLocaleRedirect = static function (Request $request): string {
    $defaultRedirect = '/';
    $candidate = trim((string) $request->query('redirect', ''));

    if ($candidate === '') {
        $candidate = trim((string) url()->previous());
    }

    if ($candidate === '') {
        return $defaultRedirect;
    }

    $currentHost = parse_url($request->fullUrl(), PHP_URL_HOST);
    $candidateHost = parse_url($candidate, PHP_URL_HOST);

    if (is_string($candidateHost) && $candidateHost !== '' && $candidateHost !== $currentHost) {
        return $defaultRedirect;
    }

    $path = (string) (parse_url($candidate, PHP_URL_PATH) ?? '/');
    $query = parse_url($candidate, PHP_URL_QUERY);
    $fragment = parse_url($candidate, PHP_URL_FRAGMENT);
    $availableLocales = array_keys(config('app.available_locales', []));
    $segments = array_values(array_filter(
        explode('/', trim($path, '/')),
        static fn (string $segment): bool => $segment !== ''
    ));

    if (isset($segments[0]) && in_array($segments[0], $availableLocales, true)) {
        array_shift($segments);
    }

    $normalizedPath = '/'.implode('/', $segments);
    $normalizedPath = $normalizedPath === '/' || $normalizedPath === '' ? '/' : $normalizedPath;

    if ($normalizedPath === '/locale' || str_starts_with($normalizedPath.'/', '/locale/')) {
        return $defaultRedirect;
    }

    $redirect = $normalizedPath;

    if (is_string($query) && $query !== '') {
        $redirect .= '?'.$query;
    }

    if (is_string($fragment) && $fragment !== '') {
        $redirect .= '#'.$fragment;
    }

    return $redirect;
};

Route::get('/locale/{locale}', function (Request $request, string $locale) use ($resolveLocaleRedirect) {
    $availableLocales = array_keys(config('app.available_locales', []));
    abort_unless(in_array($locale, $availableLocales, true), 404);

    $request->session()->put('locale', $locale);

    return redirect()->to($resolveLocaleRedirect($request));
})->name('locale.switch');

$encodeBase64Url = static function (string $value): string {
    return rtrim(strtr(base64_encode($value), '+/', '-_'), '=');
};

$extractPythonExamples = static function (string $content) use ($encodeBase64Url): array {
    if (trim($content) === '') {
        return [];
    }

    preg_match_all('/```python\s*(.*?)```/is', $content, $matches);

    $examples = [];
    foreach (($matches[1] ?? []) as $index => $rawCode) {
        $code = trim(str_replace("\r\n", "\n", (string) $rawCode));
        if ($code === '') {
            continue;
        }

        $title = 'Пример '.($index + 1);
        $firstLine = trim((string) strtok($code, "\n"));
        if (str_starts_with($firstLine, '#')) {
            $titleFromComment = trim(ltrim($firstLine, '#'));
            if ($titleFromComment !== '') {
                $title = Str::limit($titleFromComment, 70);
            }
        }

        $examples[] = [
            'title' => $title,
            'code' => $code,
            'sandbox_url' => route('site.layouts.sandbox2', [
                'example' => $encodeBase64Url($code),
                'example_title' => $title,
            ]),
        ];
    }

    return $examples;
};

$normalizeGuideModules = static function (array $modules): array {
    return collect($modules)->values()->map(static function (array $module, int $index): array {
        $chapters = collect($module['chapters'] ?? [])->values()->map(static function (array $chapter): array {
            $summary = trim((string) ($chapter['summary'] ?? ''));
            $content = trim((string) ($chapter['content'] ?? $summary));

            return [
                'id' => $chapter['id'] ?? 'chapter-'.uniqid(),
                'title' => (string) ($chapter['title'] ?? ''),
                'level' => (int) ($chapter['level'] ?? 0),
                'tasks' => $chapter['tasks'] ?? null,
                'summary' => $summary,
                'content' => $content,
            ];
        })->all();

        return [
            'order' => (int) ($module['order'] ?? ($index + 1)),
            'title' => (string) ($module['title'] ?? ''),
            'description' => (string) ($module['description'] ?? ''),
            'chapters' => $chapters,
        ];
    })->all();
};

$overlayLocalizedGuideModules = static function (array $modules, array $localizedModules): array {
    if (empty($modules) || empty($localizedModules)) {
        return $modules;
    }

    return collect($modules)->values()->map(static function (array $module, int $moduleIndex) use ($localizedModules): array {
        $localizedModule = $localizedModules[$moduleIndex] ?? null;
        if (! is_array($localizedModule)) {
            return $module;
        }

        $localizedChapters = collect($localizedModule['chapters'] ?? [])->values();
        $moduleChapters = collect($module['chapters'] ?? [])->values();

        if ($moduleChapters->count() !== $localizedChapters->count()) {
            return $module;
        }

        $chapters = $moduleChapters->map(
            static function (array $chapter, int $chapterIndex) use ($localizedChapters): array {
                $localizedChapter = $localizedChapters->get($chapterIndex);
                if (! is_array($localizedChapter)) {
                    return $chapter;
                }

                return array_merge($chapter, array_filter([
                    'title' => $localizedChapter['title'] ?? null,
                    'tasks' => $localizedChapter['tasks'] ?? ($chapter['tasks'] ?? null),
                    'summary' => $localizedChapter['summary'] ?? ($chapter['summary'] ?? null),
                    'content' => $localizedChapter['content'] ?? ($localizedChapter['summary'] ?? ($chapter['content'] ?? null)),
                ], static fn ($value): bool => $value !== null));
            }
        )->all();

        return array_merge($module, array_filter([
            'title' => $localizedModule['title'] ?? null,
            'description' => $localizedModule['description'] ?? ($module['description'] ?? null),
        ], static fn ($value): bool => $value !== null), [
            'chapters' => $chapters,
        ]);
    })->all();
};

$buildSeedGuideModules = static function () use ($normalizeGuideModules): array {
    $courseBlueprint = CoursesSeeder::courseBlueprint();
    $modulesByCourse = ModulesSeeder::modulesByCourse();
    $lessonsByModule = LessonsSeeder::lessonsByModule();

    $seedModules = [];
    $order = 1;

    foreach ($courseBlueprint as $course) {
        $courseTitle = (string) ($course['title'] ?? '');
        $courseDescription = trim((string) ($course['description'] ?? ''));

        foreach ($modulesByCourse[$courseTitle] ?? [] as $moduleTitle) {
            $chapters = collect($lessonsByModule[$moduleTitle] ?? [])
                ->values()
                ->map(static function (array $lesson) use ($moduleTitle): array {
                    $title = (string) ($lesson['title'] ?? '');
                    $content = trim((string) ($lesson['content'] ?? ''));

                    return [
                        'id' => 'seed-'.Str::slug($moduleTitle.'-'.$title),
                        'title' => __($title),
                        'level' => 0,
                        'tasks' => null,
                        'summary' => Str::limit(__($content), 240),
                        'content' => __($content),
                    ];
                })
                ->all();

            $seedModules[] = [
                'order' => $order++,
                'title' => __($moduleTitle),
                'description' => __($courseDescription),
                'chapters' => $chapters,
            ];
        }
    }

    return $normalizeGuideModules($seedModules);
};

/**
 * Для витрины guide приоритет у актуальных CRUD-данных из БД, чтобы не терять модули.
 * При этом для публичной локализованной витрины поверх структуры накладываем
 * переводы из файлов guide.php в директориях локалей, чтобы en/tg не скатывались
 * обратно в русские seed-строки.
 */
$buildGuideModules = static function () use ($buildSeedGuideModules, $normalizeGuideModules, $overlayLocalizedGuideModules): array {
    $fallbackModules = trans('guide.modules');
    if (! is_array($fallbackModules)) {
        $fallbackModules = config('guide.modules', []);
    }

    $localizedGuideModules = $normalizeGuideModules($fallbackModules);
    $seedModules = $overlayLocalizedGuideModules($buildSeedGuideModules(), $localizedGuideModules);
    $defaultGuideModules = $normalizeGuideModules(config('guide.modules', []));

    try {
        $dbModules = Module::with([
            'course:id,title',
            'lessons:id,module_id,title,content',
        ])->orderBy('id')->get();
    } catch (Throwable) {
        return [];
    }

    if ($dbModules->isEmpty()) {
        return [];
    }

    $matchesSeedGuideStructure = $dbModules->values()->count() === count($defaultGuideModules)
        && $dbModules->values()->every(static function (Module $module, int $moduleIndex) use ($defaultGuideModules): bool {
            $expectedModule = $defaultGuideModules[$moduleIndex] ?? null;
            if (! is_array($expectedModule)) {
                return false;
            }

            if ((string) $module->title !== (string) ($expectedModule['title'] ?? '')) {
                return false;
            }

            $expectedChapters = collect($expectedModule['chapters'] ?? [])->values();
            $actualLessons = $module->lessons->sortBy('id')->values();

            if ($actualLessons->count() !== $expectedChapters->count()) {
                return false;
            }

            return $actualLessons->every(
                static function ($lesson, int $lessonIndex) use ($expectedChapters): bool {
                    return (string) $lesson->title === (string) ($expectedChapters[$lessonIndex]['title'] ?? '');
                }
            );
        });

    $dbGuideModules = $dbModules->values()->map(static function (Module $module, int $index): array {
        $moduleTitle = __($module->title);
        $courseTitle = $module->course?->title ? __($module->course->title) : null;
        $lessons = $module->lessons->sortBy('id')->values();

        $chapters = $lessons->map(static function ($lesson): array {
            $content = trim((string) __((string) $lesson->content));
            $summarySource = preg_replace('/```python\s*.*?```/is', '', $content) ?? $content;
            $summary = trim(strip_tags((string) $summarySource));

            if ($summary === '') {
                $summary = __('Практический урок из CRUD. Откройте материал и дополните содержание урока в админке.');
            }

            return [
                'id' => 'lesson-'.$lesson->id,
                'title' => __($lesson->title),
                'level' => 0,
                'tasks' => null,
                'summary' => Str::limit($summary, 240),
                'content' => $content,
            ];
        })->all();

        if (empty($chapters)) {
            $chapters = [[
                'id' => 'module-'.$module->id.'-overview',
                'title' => __('Обзор модуля'),
                'level' => 0,
                'tasks' => null,
                'summary' => __('Модуль «:title» создан через CRUD. Добавьте уроки в этом модуле, чтобы они появились в guide как отдельные главы.', ['title' => $moduleTitle]),
                'content' => __('Модуль «:title» создан через CRUD. Добавьте уроки в этом модуле, чтобы они появились в guide как отдельные главы.', ['title' => $moduleTitle]),
            ]];
        }

        return [
            'order' => $index + 1,
            'title' => $moduleTitle,
            'description' => __('Модуль из CRUD').($courseTitle ? ' · '.__('Курс').': '.$courseTitle : '').'.',
            'chapters' => $chapters,
        ];
    })->all();

    if ($matchesSeedGuideStructure && ! empty($localizedGuideModules)) {
        return $overlayLocalizedGuideModules($dbGuideModules, $localizedGuideModules);
    }

    return $dbGuideModules;
};

Route::get('/guide', function () use ($buildGuideModules) {
    return view('site.layouts.guide', [
        'modules' => $buildGuideModules(),
    ]);
})->name('site.layouts.guide');
Route::post('/sandbox/assist', [SandboxController::class, 'assist'])->name('site.layouts.sandbox.assist');
Route::post('/sandbox/run', [SandboxController::class, 'run'])->name('site.layouts.sandbox.run');
Route::post('/ru/sandbox/assist', [SandboxController::class, 'assist'])->name('site.layouts.ru.sandbox.assist');
Route::post('/ru/sandbox/run', [SandboxController::class, 'run'])->name('site.layouts.ru.sandbox.run');
Route::view('/simulator', 'site.layouts.simulator')->name('site.layouts.simulator');
Route::view('/trainer', 'site.layouts.simulator')->name('site.layouts.trainer');
Route::view('/ru/trainer', 'site.layouts.simulator')->name('site.layouts.ru.trainer');
Route::view('/sandbox', 'site.layouts.sandbox')->name('site.layouts.sandbox');
Route::view('/ru/sandbox', 'site.layouts.sandbox')->name('site.layouts.ru.sandbox');
Route::view('/interview-questions', 'site.layouts.interview')->name('site.layouts.interview');
Route::view('/app', 'site.layouts.app')->name('site.layouts.app');
Route::get('/site/layouts/terms', function () {
    return view('site.layouts.terms');
})->name('site.layouts.terms');
Route::get('/guide/{chapter}', function (string $chapter) use ($buildGuideModules, $extractPythonExamples) {
    $modules = $buildGuideModules();
    $selectedModule = null;
    $selectedChapter = null;

    foreach ($modules as $module) {
        foreach ($module['chapters'] as $chapterItem) {
            if (($chapterItem['id'] ?? null) === $chapter) {
                $selectedModule = $module;
                $selectedChapter = $chapterItem;
                break 2;
            }
        }
    }

    abort_unless($selectedModule && $selectedChapter, 404);

    $moduleChapters = $selectedModule['chapters'] ?? [];
    $chapterIndex = 0;

    foreach ($moduleChapters as $index => $chapterItem) {
        if (($chapterItem['id'] ?? null) === ($selectedChapter['id'] ?? null)) {
            $chapterIndex = $index;
            break;
        }
    }

    $summary = trim((string) ($selectedChapter['summary'] ?? ''));
    $chapterContent = trim((string) ($selectedChapter['content'] ?? ''));

    if ($chapterContent === '') {
        $chapterContent = $summary;
    }

    if ($chapterContent === '') {
        $chapterContent = __('Тема «:chapter» — часть модуля «:module». В этом разделе разбираются ключевые понятия, примеры применения и практические сценарии использования темы.', [
            'chapter' => $selectedChapter['title'],
            'module' => $selectedModule['title'],
        ]);
    }

    if ($summary === '') {
        $summary = Str::limit($chapterContent, 240);
    }

    $chapterText = trim((string) (preg_replace('/```python\s*.*?```/is', '', $chapterContent) ?? $chapterContent));
    if ($chapterText === '') {
        $chapterText = $chapterContent;
    }

    $sandboxExamples = $extractPythonExamples($chapterContent);

    return view('site.layouts.guide-chapter', [
        'module' => $selectedModule,
        'chapter' => $selectedChapter,
        'summary' => $summary,
        'chapterContent' => $chapterText,
        'sandboxExamples' => $sandboxExamples,
        'chapterIndex' => $chapterIndex,
        'totalChapters' => count($moduleChapters),
        'topicsWithTasks' => count(array_filter($moduleChapters, fn ($item) => ! empty($item['tasks']))),
        'previousChapter' => $chapterIndex > 0 ? $moduleChapters[$chapterIndex - 1] : null,
        'nextChapter' => $chapterIndex < count($moduleChapters) - 1 ? $moduleChapters[$chapterIndex + 1] : null,
    ]);
})->name('site.layouts.guide.chapter');
Route::view('/directory', 'site.layouts.directory')->name('site.layouts.directory');

Route::get('/function/{function}', function (string $function) use ($encodeBase64Url) {
    $functions = [
        'all', 'any', 'bool', 'dict', 'float', 'frozenset', 'getattr', 'hasattr', 'input', 'int', 'isinstance',
        'issubclass', 'len', 'list', 'open', 'print', 'set', 'setattr', 'str', 'tuple', 'type',
        'capitalize', 'endswith', 'find', 'format', 'join', 'lower', 'lstrip', 'replace', 'rstrip', 'split',
        'startswith', 'strip', 'title', 'upper',
        'abs', 'divmod', 'math.ceil', 'math.cos', 'math.degrees', 'math.exp', 'math.fabs', 'math.factorial',
        'math.floor', 'math.gcd', 'math.log', 'math.log10', 'math.pow', 'math.radians', 'math.sin', 'math.sqrt',
        'math.tan', 'max', 'min', 'pow', 'round', 'sum',
        'add', 'append', 'copy', 'count', 'dict.pop', 'difference', 'discard', 'enumerate', 'extend', 'get',
        'index', 'insert', 'intersection', 'issubset', 'issuperset', 'items', 'keys', 'pop', 'popitem', 'remove',
        'reverse', 'reversed', 'set.copy', 'set.pop', 'set.remove', 'set.update', 'setdefault', 'sort', 'sorted',
        'symmetric_difference', 'union', 'update', 'values', 'zip',
        'filter', 'iter', 'map', 'next',
        'os.getcwd', 'os.listdir', 'os.path.exists', 'os.path.join',
        're.compile', 're.findall', 're.match', 're.search', 're.sub',
    ];

    abort_unless(in_array($function, $functions, true), 404);

    $categories = [
        'Встроенные функции' => ['all', 'any', 'bool', 'dict', 'float', 'frozenset', 'getattr', 'hasattr', 'input', 'int', 'isinstance', 'issubclass', 'len', 'list', 'open', 'print', 'set', 'setattr', 'str', 'tuple', 'type'],
        'Строковые методы' => ['capitalize', 'endswith', 'find', 'format', 'join', 'lower', 'lstrip', 'replace', 'rstrip', 'split', 'startswith', 'strip', 'title', 'upper'],
        'Числовые функции' => ['abs', 'divmod', 'math.ceil', 'math.cos', 'math.degrees', 'math.exp', 'math.fabs', 'math.factorial', 'math.floor', 'math.gcd', 'math.log', 'math.log10', 'math.pow', 'math.radians', 'math.sin', 'math.sqrt', 'math.tan', 'max', 'min', 'pow', 'round', 'sum'],
        'Коллекции' => ['add', 'append', 'copy', 'count', 'dict.pop', 'difference', 'discard', 'enumerate', 'extend', 'get', 'index', 'insert', 'intersection', 'issubset', 'issuperset', 'items', 'keys', 'pop', 'popitem', 'remove', 'reverse', 'reversed', 'set.copy', 'set.pop', 'set.remove', 'set.update', 'setdefault', 'sort', 'sorted', 'symmetric_difference', 'union', 'update', 'values', 'zip'],
        'Функции для итераций' => ['filter', 'iter', 'map', 'next'],
        'Модуль OS' => ['os.getcwd', 'os.listdir', 'os.path.exists', 'os.path.join'],
        'Модуль регулярных выражений' => ['re.compile', 're.findall', 're.match', 're.search', 're.sub'],
    ];

    $category = 'Функции Python';
    foreach ($categories as $group => $items) {
        if (in_array($function, $items, true)) {
            $category = $group;
            break;
        }
    }

    $decorateDoc = static function (array $doc, string $name) use ($encodeBase64Url): array {
        $examples = [];

        foreach (($doc['examples'] ?? []) as $index => $example) {
            $title = trim((string) ($example['title'] ?? 'Пример '.($index + 1)));
            $code = trim(str_replace("\r\n", "\n", (string) ($example['code'] ?? '')));

            if ($code === '') {
                continue;
            }

            $examples[] = [
                'title' => $title,
                'description' => trim((string) ($example['description'] ?? '')),
                'code' => $code,
                'sandbox_url' => route('site.layouts.sandbox2', [
                    'example' => $encodeBase64Url($code),
                    'example_title' => $name.' · '.$title,
                ]),
            ];
        }

        if (empty($examples) && ! empty($doc['example'])) {
            $code = trim(str_replace("\r\n", "\n", (string) $doc['example']));
            $examples[] = [
                'title' => 'Основной пример',
                'description' => 'Быстрый стартовый пример по функции.',
                'code' => $code,
                'sandbox_url' => route('site.layouts.sandbox2', [
                    'example' => $encodeBase64Url($code),
                    'example_title' => $name.' · пример',
                ]),
            ];
        }

        $doc['examples'] = $examples;
        $doc['example'] = $examples[0]['code'] ?? (string) ($doc['example'] ?? '');
        $doc['notes'] = array_values(array_filter(array_map('trim', $doc['notes'] ?? [])));

        return $doc;
    };

    $custom = [
        'print' => [
            'summary' => 'Выводит значения в стандартный поток вывода. `print()` используют для отладки, показа результатов пользователю, логирования промежуточных состояний и быстрого анализа структуры данных.',
            'syntax' => "print(*objects, sep=' ', end='\\n', file=None, flush=False)",
            'returns' => 'Ничего не возвращает (`None`). Функция только отправляет данные в поток вывода.',
            'notes' => [
                'Аргументов может быть сколько угодно: `print(a, b, c)` сам соединит их через `sep`.',
                'Параметр `sep` меняет разделитель между значениями, а `end` управляет окончанием строки.',
                'Для красивого форматирования часто используют f-строки: `print(f"{name}: {value}")`.',
                'В отладке полезно печатать и имя переменной, и её значение, чтобы быстрее читать вывод.',
            ],
            'examples' => [
                [
                    'title' => 'Несколько аргументов',
                    'description' => 'Показывает, как `print()` соединяет несколько значений в одну строку.',
                    'code' => "name = 'Python'\nversion = 3.12\nprint('Язык:', name, '| Версия:', version)",
                ],
                [
                    'title' => 'Свой разделитель',
                    'description' => 'Через `sep` можно быстро собрать строку из значений без ручной конкатенации.',
                    'code' => "parts = ['2026', '04', '22']\nprint(*parts, sep='-')",
                ],
                [
                    'title' => 'Печать в одну строку',
                    'description' => 'Параметр `end` полезен в мини-индикаторах прогресса.',
                    'code' => "for step in range(1, 4):\n    print(f'Шаг {step}', end=' | ')\nprint('готово')",
                ],
            ],
        ],
        'input' => [
            'summary' => 'Считывает строку из пользовательского ввода. Это базовый инструмент для интерактивных сценариев, мини-калькуляторов, меню и простых CLI-утилит.',
            'syntax' => "input(prompt='')",
            'returns' => 'Всегда возвращает строку (`str`), даже если пользователь ввёл число.',
            'notes' => [
                'Если нужен `int` или `float`, преобразуйте результат отдельно.',
                'Пустой ввод тоже валиден: функция вернёт пустую строку.',
                'Хороший `prompt` экономит пользователю время и уменьшает ошибки.',
                'Для чисел почти всегда полезна проверка через `try/except`.',
            ],
            'examples' => [
                [
                    'title' => 'Приветствие',
                    'description' => 'Самый простой интерактивный сценарий.',
                    'code' => "name = input('Как тебя зовут? ')\nprint(f'Привет, {name}!')",
                ],
                [
                    'title' => 'Число от пользователя',
                    'description' => 'Преобразование строки во входе в целое число.',
                    'code' => "age = int(input('Сколько тебе лет? '))\nprint('Через год будет', age + 1)",
                ],
                [
                    'title' => 'Защита от ошибки',
                    'description' => 'Безопасный шаблон, если пользователь может ввести не число.',
                    'code' => "raw = input('Введите число: ')\ntry:\n    number = int(raw)\n    print('Квадрат =', number ** 2)\nexcept ValueError:\n    print('Нужно было ввести целое число')",
                ],
            ],
        ],
        'len' => [
            'summary' => 'Возвращает количество элементов в последовательности или коллекции. Это один из самых часто используемых инструментов для строк, списков, словарей, множеств и кортежей.',
            'syntax' => 'len(obj)',
            'returns' => 'Целое число (`int`) — количество элементов.',
            'notes' => [
                'Для строки считает символы, включая пробелы и знаки пунктуации.',
                'Для словаря считает количество ключей, а не пар “ключ-значение” как отдельных объектов.',
                'Часто используется вместе с условиями: `if len(items) > 0:`.',
                'В Python обычно короче писать просто `if items:`, если нужна проверка на пустоту.',
            ],
            'examples' => [
                [
                    'title' => 'Длина списка',
                    'description' => 'Базовое применение для коллекций.',
                    'code' => "items = ['a', 'b', 'c']\nprint(len(items))",
                ],
                [
                    'title' => 'Количество символов',
                    'description' => 'Для строк тоже работает сразу без дополнительных настроек.',
                    'code' => "text = 'Python Academy'\nprint('Символов:', len(text))",
                ],
                [
                    'title' => 'Пустая или нет',
                    'description' => 'Частый сценарий перед обработкой данных.',
                    'code' => "queue = ['task-1', 'task-2']\nif len(queue) >= 2:\n    print('Очередь уже заполнена')\nelse:\n    print('Можно добавить ещё задачи')",
                ],
            ],
        ],
        'sum' => [
            'summary' => 'Суммирует значения из итерируемого объекта. Хорошо подходит для списков чисел, результатов вычислений и агрегирования данных.',
            'syntax' => 'sum(iterable, start=0)',
            'returns' => 'Суммарное значение всех элементов плюс `start`.',
            'notes' => [
                '`start` позволяет сразу добавить базовое значение к сумме.',
                'Функция ожидает числа; для строк и списков лучше использовать другие инструменты.',
                'Часто применяется после `map()` или генераторов.',
                'Если в наборе есть `float`, итог тоже обычно будет `float`.',
            ],
            'examples' => [
                [
                    'title' => 'Сумма списка',
                    'description' => 'Самый частый сценарий использования.',
                    'code' => "numbers = [10, 20, 30]\nprint(sum(numbers))",
                ],
                [
                    'title' => 'Сумма с базовым значением',
                    'description' => 'Удобно, когда уже есть стартовый бюджет или начальный счётчик.',
                    'code' => "payments = [1200, 800, 500]\nbase = 100\nprint(sum(payments, base))",
                ],
                [
                    'title' => 'Сумма квадратов',
                    'description' => 'Хороший пример совместной работы `sum()` и генератора.',
                    'code' => "numbers = [1, 2, 3, 4]\nresult = sum(n * n for n in numbers)\nprint(result)",
                ],
            ],
        ],
        'str' => [
            'summary' => 'Преобразует объект в строку. Это полезно для вывода, логирования, сериализации простых значений и объединения данных с текстом.',
            'syntax' => 'str(object=\'\')',
            'returns' => 'Строковое представление объекта (`str`).',
            'notes' => [
                'Для чисел, `bool`, списков и словарей возвращает их человекочитаемый вид.',
                'Часто используется перед конкатенацией текста и числа.',
                'Для пользовательских классов результат зависит от метода `__str__`.',
                'Если нужен более технический вывод для отладки, смотрят в сторону `repr()`.',
            ],
            'examples' => [
                [
                    'title' => 'Число в строку',
                    'description' => 'Простой пример перед объединением с текстом.',
                    'code' => "score = 95\nmessage = 'Результат: ' + str(score)\nprint(message)",
                ],
                [
                    'title' => 'Булево значение',
                    'description' => 'Даже `True` и `False` можно легко перевести в строку.',
                    'code' => "is_ready = True\nprint('Статус = ' + str(is_ready))",
                ],
            ],
        ],
        'int' => [
            'summary' => 'Преобразует значение в целое число. Используется при обработке ввода, парсинге чисел из строк и округлении вниз для `float`.',
            'syntax' => 'int(x=0, base=10)',
            'returns' => 'Целое число (`int`).',
            'notes' => [
                'Из строки преобразует только корректную целочисленную запись.',
                'Для дробного числа `float` отбрасывает дробную часть, а не округляет.',
                'Если строка не похожа на число, возникнет `ValueError`.',
                'Параметр `base` полезен для двоичных, восьмеричных и шестнадцатеричных строк.',
            ],
            'examples' => [
                [
                    'title' => 'Из строки в число',
                    'description' => 'Классический сценарий после `input()`.',
                    'code' => "price = int('120')\nprint(price + 30)",
                ],
                [
                    'title' => 'Из float в int',
                    'description' => 'Показывает, что дробная часть просто отбрасывается.',
                    'code' => "value = 9.87\nprint(int(value))",
                ],
                [
                    'title' => 'Двоичная строка',
                    'description' => 'Через `base=2` можно читать бинарные числа.',
                    'code' => "binary = '101101'\nprint(int(binary, 2))",
                ],
            ],
        ],
        'float' => [
            'summary' => 'Преобразует значение в число с плавающей точкой. Применяется для цен, коэффициентов, процентов и всех вычислений, где важна дробная часть.',
            'syntax' => 'float(x=0.0)',
            'returns' => 'Число с плавающей точкой (`float`).',
            'notes' => [
                'Подходит для строк вроде `\"3.14\"` или `\"10\"`.',
                'Для финансов лучше помнить про ограничения `float` и при необходимости использовать `Decimal`.',
                'При неверном формате строки будет `ValueError`.',
                'Очень маленькие ошибки округления у `float` — это нормальное поведение двоичного представления.',
            ],
            'examples' => [
                [
                    'title' => 'Строка в float',
                    'description' => 'Часто нужно после ввода цен или процентов.',
                    'code' => "rate = float('3.5')\nprint(rate * 2)",
                ],
                [
                    'title' => 'Среднее значение',
                    'description' => 'Типичный пример с вычислением среднего.',
                    'code' => "scores = [4, 5, 3, 5]\navg = sum(scores) / float(len(scores))\nprint(avg)",
                ],
            ],
        ],
        'list' => [
            'summary' => 'Создаёт список или преобразует итерируемый объект в список. Это основная изменяемая коллекция Python для хранения последовательностей.',
            'syntax' => 'list(iterable=())',
            'returns' => 'Список (`list`).',
            'notes' => [
                'Списки изменяемы: можно добавлять, удалять и менять элементы.',
                'Часто `list()` используют для преобразования кортежей, строк, словарей и генераторов.',
                'При `list(dict_obj)` в список попадут только ключи словаря.',
                'Для копии списка часто пишут `list(old_list)` или `old_list.copy()`.',
            ],
            'examples' => [
                [
                    'title' => 'Строка в список символов',
                    'description' => 'Каждый символ становится отдельным элементом.',
                    'code' => "letters = list('python')\nprint(letters)",
                ],
                [
                    'title' => 'Генератор в список',
                    'description' => 'Полезно, когда нужно материализовать результат генератора.',
                    'code' => "numbers = list(range(1, 6))\nprint(numbers)",
                ],
            ],
        ],
        'dict' => [
            'summary' => 'Создаёт словарь или преобразует пары ключ-значение в словарь. Словари используются почти в каждом реальном проекте для структурированных данных.',
            'syntax' => 'dict(**kwargs) | dict(mapping) | dict(iterable)',
            'returns' => 'Словарь (`dict`).',
            'notes' => [
                'Ключи должны быть хешируемыми: строки, числа, кортежи и т.д.',
                'При совпадении ключей побеждает последнее присвоение.',
                'Словарь отлично подходит для JSON-подобных структур.',
                'Порядок добавления ключей в современных версиях Python сохраняется.',
            ],
            'examples' => [
                [
                    'title' => 'Создание через именованные аргументы',
                    'description' => 'Короткий и читаемый способ собрать объект.',
                    'code' => "user = dict(name='Ada', level='junior', active=True)\nprint(user)",
                ],
                [
                    'title' => 'Из пар ключ-значение',
                    'description' => 'Удобно, если пары уже лежат в списке.',
                    'code' => "pairs = [('name', 'Python'), ('year', 1991)]\ninfo = dict(pairs)\nprint(info)",
                ],
            ],
        ],
        'tuple' => [
            'summary' => 'Создаёт кортеж или преобразует итерируемый объект в кортеж. Кортежи подходят для неизменяемых наборов данных.',
            'syntax' => 'tuple(iterable=())',
            'returns' => 'Кортеж (`tuple`).',
            'notes' => [
                'Кортеж неизменяем: нельзя менять элементы после создания.',
                'Хорошо подходит для координат, настроек и “запечатанных” наборов значений.',
                'Из списка можно быстро сделать кортеж через `tuple(my_list)`.',
                'Одноэлементный кортеж требует запятую: `(value,)`.',
            ],
            'examples' => [
                [
                    'title' => 'Список в кортеж',
                    'description' => 'Частое преобразование для неизменяемых данных.',
                    'code' => "settings = tuple(['dark', 'ru', 'compact'])\nprint(settings)",
                ],
                [
                    'title' => 'Координаты',
                    'description' => 'Кортеж подходит для пар и троек значений.',
                    'code' => "point = tuple([10, 20])\nprint('x =', point[0], '| y =', point[1])",
                ],
            ],
        ],
        'set' => [
            'summary' => 'Создаёт множество — коллекцию уникальных элементов. Полезно для удаления дублей, быстрых проверок принадлежности и операций над множествами.',
            'syntax' => 'set(iterable=())',
            'returns' => 'Множество (`set`).',
            'notes' => [
                'Порядок элементов в множестве не гарантируется.',
                'Повторяющиеся элементы автоматически схлопываются.',
                'Множества очень удобны для пересечений и проверок “есть ли значение”.',
                'Пустое множество создают через `set()`, а не `{}` — это будет словарь.',
            ],
            'examples' => [
                [
                    'title' => 'Удаление дублей',
                    'description' => 'Самый популярный сценарий для `set()`.',
                    'code' => "names = ['Ada', 'Linus', 'Ada', 'Guido']\nunique_names = set(names)\nprint(unique_names)",
                ],
                [
                    'title' => 'Проверка принадлежности',
                    'description' => 'Множества особенно быстры для `in`.',
                    'code' => "allowed = set(['admin', 'editor', 'author'])\nprint('editor' in allowed)",
                ],
            ],
        ],
        'sorted' => [
            'summary' => 'Возвращает новый отсортированный список из любого итерируемого объекта. Очень удобна, когда нужно сохранить исходные данные без изменений.',
            'syntax' => 'sorted(iterable, *, key=None, reverse=False)',
            'returns' => 'Новый список (`list`) с отсортированными элементами.',
            'notes' => [
                'В отличие от `.sort()`, не меняет исходную коллекцию.',
                'Через `key` можно задать правило сортировки.',
                '`reverse=True` включает сортировку по убыванию.',
                'Работает и со строками, и со словарями, и с множествами.',
            ],
            'examples' => [
                [
                    'title' => 'Обычная сортировка',
                    'description' => 'Базовый пример для чисел.',
                    'code' => "numbers = [7, 2, 9, 1]\nprint(sorted(numbers))\nprint(numbers)",
                ],
                [
                    'title' => 'Сортировка по длине',
                    'description' => 'Через `key=len` можно сортировать строки по длине.',
                    'code' => "words = ['python', 'ai', 'academy', 'code']\nprint(sorted(words, key=len))",
                ],
                [
                    'title' => 'По убыванию',
                    'description' => 'Полезно для рейтингов и списков топов.',
                    'code' => "scores = [88, 92, 75, 99]\nprint(sorted(scores, reverse=True))",
                ],
            ],
        ],
        'zip' => [
            'summary' => 'Объединяет несколько итерируемых объектов по позициям. Удобна для параллельного обхода списков и сборки пар значений.',
            'syntax' => 'zip(*iterables, strict=False)',
            'returns' => 'Итератор с кортежами значений.',
            'notes' => [
                'Останавливается по самой короткой последовательности.',
                'Чтобы увидеть результат сразу, часто делают `list(zip(...))`.',
                'Очень полезна при параллельном обходе имён и оценок, ключей и значений.',
                'В новых версиях Python есть `strict=True`, чтобы ловить разные длины коллекций.',
            ],
            'examples' => [
                [
                    'title' => 'Имена и оценки',
                    'description' => 'Классическое объединение двух списков.',
                    'code' => "names = ['Ada', 'Linus', 'Guido']\nscores = [95, 90, 98]\nfor name, score in zip(names, scores):\n    print(name, score)",
                ],
                [
                    'title' => 'Список пар',
                    'description' => 'Иногда удобно сразу получить список кортежей.',
                    'code' => "keys = ['host', 'port']\nvalues = ['localhost', 8000]\nprint(list(zip(keys, values)))",
                ],
            ],
        ],
        'enumerate' => [
            'summary' => 'Добавляет индекс к каждому элементу последовательности. Это стандартный способ итерироваться одновременно и по индексу, и по значению.',
            'syntax' => 'enumerate(iterable, start=0)',
            'returns' => 'Итератор с парами `(индекс, значение)`.',
            'notes' => [
                'Лучше, чем ручной счётчик `i += 1` в цикле.',
                '`start` позволяет начать нумерацию не с нуля.',
                'Очень полезна для меню, рейтингов и нумерации строк.',
                'Работает с любыми итерируемыми объектами.',
            ],
            'examples' => [
                [
                    'title' => 'Нумерация элементов',
                    'description' => 'Базовое использование в цикле.',
                    'code' => "tasks = ['read', 'code', 'test']\nfor index, task in enumerate(tasks, start=1):\n    print(index, task)",
                ],
                [
                    'title' => 'Список пар',
                    'description' => 'Можно быстро превратить результат в список.',
                    'code' => "letters = ['a', 'b', 'c']\nprint(list(enumerate(letters)))",
                ],
            ],
        ],
        'map' => [
            'summary' => 'Применяет функцию к каждому элементу последовательности. Удобна, когда нужно массово преобразовать данные одинаковым образом.',
            'syntax' => 'map(function, iterable, ...)',
            'returns' => 'Итератор с преобразованными значениями.',
            'notes' => [
                'В реальном коде часто сочетается с `list()` или `tuple()` для материализации результата.',
                'Можно применять и пользовательские функции, и встроенные вроде `str`, `int`, `len`.',
                'Часто заменяется генераторами, если нужна более читаемая логика.',
                'Если передано несколько iterable, функция должна принимать столько же аргументов.',
            ],
            'examples' => [
                [
                    'title' => 'Строки в числа',
                    'description' => 'Классический сценарий после чтения строковых данных.',
                    'code' => "raw = ['1', '2', '3', '4']\nnumbers = list(map(int, raw))\nprint(numbers)",
                ],
                [
                    'title' => 'Длины слов',
                    'description' => 'Показывает, что `map()` умеет работать и со встроенными функциями.',
                    'code' => "words = ['python', 'ai', 'academy']\nlengths = list(map(len, words))\nprint(lengths)",
                ],
            ],
        ],
        'filter' => [
            'summary' => 'Оставляет только те элементы, для которых функция-предикат возвращает `True`. Полезна для очистки данных и отбора нужных записей.',
            'syntax' => 'filter(function, iterable)',
            'returns' => 'Итератор с отфильтрованными элементами.',
            'notes' => [
                'Если вместо функции передать `None`, будут убраны все “ложные” значения.',
                'После `filter()` результат обычно превращают в список через `list()`.',
                'Предикат должен возвращать `True` или `False`.',
                'Часто удобно заменить на генераторное выражение, если условие простое.',
            ],
            'examples' => [
                [
                    'title' => 'Только чётные',
                    'description' => 'Простой числовой фильтр.',
                    'code' => "numbers = [1, 2, 3, 4, 5, 6]\neven = list(filter(lambda n: n % 2 == 0, numbers))\nprint(even)",
                ],
                [
                    'title' => 'Убрать пустые строки',
                    'description' => 'Через `None` можно быстро очистить данные.',
                    'code' => "values = ['python', '', 'academy', None, 'code']\ncleaned = list(filter(None, values))\nprint(cleaned)",
                ],
            ],
        ],
        'max' => [
            'summary' => 'Возвращает максимальный элемент или наибольшее из переданных значений. Часто используется в рейтингах, поиске рекордных чисел и сравнении объектов.',
            'syntax' => 'max(iterable, *[, key, default]) | max(arg1, arg2, *args, key=None)',
            'returns' => 'Максимальное значение из набора.',
            'notes' => [
                'Через `key` можно искать максимум по длине, цене, дате и т.д.',
                'Для пустых коллекций используйте `default`, иначе будет ошибка.',
                'Работает и с несколькими аргументами, и с итерируемым объектом.',
                'Часто идёт в паре с `min()`.',
            ],
            'examples' => [
                [
                    'title' => 'Максимум из чисел',
                    'description' => 'Прямой вызов с несколькими аргументами.',
                    'code' => 'print(max(4, 9, 2, 15, 7))',
                ],
                [
                    'title' => 'Самое длинное слово',
                    'description' => 'Использование `key=len` для кастомного правила.',
                    'code' => "words = ['py', 'academy', 'code']\nprint(max(words, key=len))",
                ],
            ],
        ],
        'min' => [
            'summary' => 'Возвращает минимальный элемент или наименьшее из переданных значений. Используется в статистике, поиске минимальной цены, даты или длины.',
            'syntax' => 'min(iterable, *[, key, default]) | min(arg1, arg2, *args, key=None)',
            'returns' => 'Минимальное значение из набора.',
            'notes' => [
                'С `key` можно выбирать минимальный объект по любому полю.',
                'На пустой коллекции нужен `default`, иначе будет `ValueError`.',
                'Поддерживает несколько отдельных аргументов.',
                'Полезна при нормализации и нахождении нижней границы данных.',
            ],
            'examples' => [
                [
                    'title' => 'Минимум из списка',
                    'description' => 'Базовое применение для числовых данных.',
                    'code' => "temperatures = [17, 11, 23, 14]\nprint(min(temperatures))",
                ],
                [
                    'title' => 'Самое короткое слово',
                    'description' => 'Через `key=len` можно получить минимальную длину.',
                    'code' => "words = ['python', 'ai', 'academy']\nprint(min(words, key=len))",
                ],
            ],
        ],
        'round' => [
            'summary' => 'Округляет число до заданного количества знаков после запятой или до целого. Полезна для показа результатов пользователю и подготовки отчётов.',
            'syntax' => 'round(number, ndigits=None)',
            'returns' => 'Округлённое число.',
            'notes' => [
                'Если `ndigits` не указан, результат обычно будет целым числом.',
                'Для отрицательных `ndigits` можно округлять десятки, сотни и т.д.',
                'Не забывайте, что поведение зависит от двоичного представления `float`.',
                'Для финансовой точности иногда лучше применять `Decimal`.',
            ],
            'examples' => [
                [
                    'title' => 'До двух знаков',
                    'description' => 'Стандартный сценарий для вывода пользователю.',
                    'code' => "price = 12.6789\nprint(round(price, 2))",
                ],
                [
                    'title' => 'Округление до десятков',
                    'description' => 'Полезно в отчётах и агрегированных данных.',
                    'code' => "visits = 1847\nprint(round(visits, -2))",
                ],
            ],
        ],
        'split' => [
            'summary' => 'Разбивает строку на список частей. Один из самых важных методов для обработки текстов, CSV-подобных данных, команд и пользовательского ввода.',
            'syntax' => 'text.split(sep=None, maxsplit=-1)',
            'returns' => 'Список строк (`list[str]`).',
            'notes' => [
                'Без аргументов разбивает по любым пробельным символам.',
                'Через `sep` можно разделять по запятой, точке с запятой, `|` и любому другому разделителю.',
                '`maxsplit` ограничивает количество разбиений.',
                'Метод не меняет исходную строку, а возвращает новый список.',
            ],
            'examples' => [
                [
                    'title' => 'По пробелу',
                    'description' => 'Базовый разбор текста на слова.',
                    'code' => "text = 'python academy sandbox'\nprint(text.split())",
                ],
                [
                    'title' => 'По запятой',
                    'description' => 'Часто нужно для простых CSV-строк.',
                    'code' => "row = 'Ada,Python,Senior'\nprint(row.split(','))",
                ],
                [
                    'title' => 'Только первое разделение',
                    'description' => 'Удобно, когда надо отделить ключ от остатка строки.',
                    'code' => "line = 'role:admin:full-access'\nprint(line.split(':', 1))",
                ],
            ],
        ],
        'join' => [
            'summary' => 'Собирает последовательность строк в одну строку через указанный разделитель. Это правильный и быстрый способ склеивать много строк в Python.',
            'syntax' => "'separator'.join(iterable)",
            'returns' => 'Новую строку (`str`).',
            'notes' => [
                'Все элементы в итерируемом объекте должны быть строками.',
                'Для чисел обычно сначала делают `map(str, values)`.',
                'Разделитель ставится между элементами, а не после каждого.',
                '`join()` почти всегда лучше циклической конкатенации строк.',
            ],
            'examples' => [
                [
                    'title' => 'Собрать фразу',
                    'description' => 'Классический пример склейки слов через пробел.',
                    'code' => "words = ['Python', 'Academy', 'Sandbox']\nprint(' '.join(words))",
                ],
                [
                    'title' => 'CSV-строка',
                    'description' => 'Хорошо подходит для простого экспорта.',
                    'code' => "fields = ['Ada', 'Senior', 'Python']\nprint(','.join(fields))",
                ],
                [
                    'title' => 'Числа через join',
                    'description' => 'Показывает, как объединять нестроковые значения.',
                    'code' => "numbers = [10, 20, 30]\nprint(' | '.join(map(str, numbers)))",
                ],
            ],
        ],
        'replace' => [
            'summary' => 'Заменяет часть строки на другую строку. Очень полезен при очистке текста, нормализации ввода и подготовке данных.',
            'syntax' => 'text.replace(old, new, count=-1)',
            'returns' => 'Новую строку с заменами.',
            'notes' => [
                'Если подстрока не найдена, исходный текст просто вернётся без ошибки.',
                '`count` ограничивает количество замен.',
                'Метод не меняет исходную строку — строки в Python неизменяемы.',
                'Для сложных шаблонов лучше использовать `re.sub()`.',
            ],
            'examples' => [
                [
                    'title' => 'Обычная замена',
                    'description' => 'Базовый сценарий очистки и редактирования текста.',
                    'code' => "text = 'I love Java'\nprint(text.replace('Java', 'Python'))",
                ],
                [
                    'title' => 'Только первая замена',
                    'description' => 'Полезно, когда надо заменить один фрагмент, а не все.',
                    'code' => "text = 'ha ha ha'\nprint(text.replace('ha', 'ho', 1))",
                ],
            ],
        ],
        'strip' => [
            'summary' => 'Удаляет пробелы или указанные символы с начала и конца строки. Очень полезен для очистки ввода пользователя и файловых данных.',
            'syntax' => 'text.strip(chars=None)',
            'returns' => 'Новую очищенную строку.',
            'notes' => [
                'Без аргументов убирает пробелы, табы и переводы строк по краям.',
                'Не удаляет символы из середины строки.',
                'Если передать `chars`, удаляет любые из указанных символов по краям.',
                'Рядом существуют `lstrip()` и `rstrip()` для односторонней очистки.',
            ],
            'examples' => [
                [
                    'title' => 'Убрать пробелы',
                    'description' => 'Классика при обработке пользовательского ввода.',
                    'code' => "text = '   python academy   '\nprint(text.strip())",
                ],
                [
                    'title' => 'Убрать символы по краям',
                    'description' => 'Подходит для очистки декораторов и лишних маркеров.',
                    'code' => "code = '***hello***'\nprint(code.strip('*'))",
                ],
            ],
        ],
        'lower' => [
            'summary' => 'Переводит строку в нижний регистр. Удобен для нормализации поиска, сравнений и фильтрации текста.',
            'syntax' => 'text.lower()',
            'returns' => 'Новую строку в нижнем регистре.',
            'notes' => [
                'Исходная строка не меняется.',
                'Часто используется перед сравнением: `if role.lower() == "admin"`.',
                'Подходит для поиска без учёта регистра.',
                'Для более тонкой нормализации Unicode иногда используют `casefold()`.',
            ],
            'examples' => [
                [
                    'title' => 'Нормализация ввода',
                    'description' => 'Сравнение команд без зависимости от регистра.',
                    'code' => "command = 'RUN'\nprint(command.lower() == 'run')",
                ],
                [
                    'title' => 'Поиск подстроки',
                    'description' => 'Удобно для нечувствительного к регистру поиска.',
                    'code' => "text = 'Python Academy'\nprint('academy' in text.lower())",
                ],
            ],
        ],
        'upper' => [
            'summary' => 'Переводит строку в верхний регистр. Полезен для акцентных заголовков, кодов, аббревиатур и унификации строк.',
            'syntax' => 'text.upper()',
            'returns' => 'Новую строку в верхнем регистре.',
            'notes' => [
                'Исходная строка остаётся без изменений.',
                'Часто используют для кодов статусов и меток.',
                'Метод удобен для подготовки текстовых “баннеров” и заголовков.',
                'Валидация входных значений иногда строится через `upper()` или `lower()`.',
            ],
            'examples' => [
                [
                    'title' => 'Код статуса',
                    'description' => 'Нормализация коротких меток.',
                    'code' => "status = 'ok'\nprint(status.upper())",
                ],
                [
                    'title' => 'Акцент в заголовке',
                    'description' => 'Быстрый способ усилить визуальное выделение текста.',
                    'code' => "title = 'python academy'\nprint(title.upper())",
                ],
            ],
        ],
        'append' => [
            'summary' => 'Добавляет один элемент в конец списка. Это основной способ постепенно собирать список в циклах и обработчиках данных.',
            'syntax' => 'items.append(value)',
            'returns' => 'Ничего не возвращает (`None`), потому что меняет список на месте.',
            'notes' => [
                'Добавляет ровно один объект как единый элемент.',
                'Если нужен перенос сразу нескольких элементов, используйте `extend()`.',
                'Часто применяется в циклах для накопления результатов.',
                'Не переприсваивайте результат: `result = items.append(x)` даст `None`.',
            ],
            'examples' => [
                [
                    'title' => 'Добавление одного элемента',
                    'description' => 'Базовое применение.',
                    'code' => "tasks = ['read', 'code']\ntasks.append('test')\nprint(tasks)",
                ],
                [
                    'title' => 'Сборка списка в цикле',
                    'description' => 'Полезно при фильтрации и преобразовании.',
                    'code' => "squares = []\nfor n in range(1, 6):\n    squares.append(n * n)\nprint(squares)",
                ],
            ],
        ],
        'get' => [
            'summary' => 'Безопасно получает значение из словаря по ключу. В отличие от квадратных скобок, не падает с ошибкой при отсутствии ключа.',
            'syntax' => 'dict_obj.get(key, default=None)',
            'returns' => 'Значение по ключу или `default`, если ключ не найден.',
            'notes' => [
                'Полезна для необязательных полей и внешних данных.',
                'Если не передать `default`, вернётся `None`.',
                'Часто делает код чище, чем явная проверка `if key in dict_obj`.',
                'Подходит для JSON-подобных структур и API-ответов.',
            ],
            'examples' => [
                [
                    'title' => 'Безопасное чтение',
                    'description' => 'Нет риска получить `KeyError`.',
                    'code' => "user = {'name': 'Ada'}\nprint(user.get('name'))\nprint(user.get('email'))",
                ],
                [
                    'title' => 'Значение по умолчанию',
                    'description' => 'Удобно, если нужно подставить запасной вариант.',
                    'code' => "settings = {'theme': 'dark'}\nlang = settings.get('language', 'ru')\nprint(lang)",
                ],
            ],
        ],
        'items' => [
            'summary' => 'Возвращает представление пар “ключ-значение” словаря. Используется, когда в цикле нужны и ключ, и значение одновременно.',
            'syntax' => 'dict_obj.items()',
            'returns' => 'Специальное представление `dict_items`.',
            'notes' => [
                'Чаще всего применяется в циклах `for key, value in data.items():`.',
                'Можно преобразовать результат в список через `list()`.',
                'Представление отражает актуальное состояние словаря.',
                'Очень полезно при рендеринге таблиц, логировании и сериализации.',
            ],
            'examples' => [
                [
                    'title' => 'Цикл по словарю',
                    'description' => 'Стандартный способ читать ключ и значение вместе.',
                    'code' => "user = {'name': 'Ada', 'role': 'admin'}\nfor key, value in user.items():\n    print(key, '=>', value)",
                ],
                [
                    'title' => 'Список пар',
                    'description' => 'Иногда удобно увидеть данные как список кортежей.',
                    'code' => "config = {'host': 'localhost', 'port': 8000}\nprint(list(config.items()))",
                ],
            ],
        ],
        'open' => [
            'summary' => 'Открывает файл и возвращает файловый объект. Это базовая точка входа для чтения и записи данных на диске.',
            'syntax' => "open(file, mode='r', encoding=None)",
            'returns' => 'Файловый объект, через который можно читать или записывать данные.',
            'notes' => [
                'Используйте `with`, чтобы файл гарантированно закрывался автоматически.',
                'Для текстовых файлов обычно указывают `encoding=\"utf-8\"`.',
                'Режимы `r`, `w`, `a`, `rb`, `wb` определяют способ работы с файлом.',
                'В песочнице не все пути могут существовать, поэтому удобно сначала создавать файл в коде.',
            ],
            'examples' => [
                [
                    'title' => 'Запись и чтение',
                    'description' => 'Полный цикл внутри одного примера: создаём файл и сразу читаем его.',
                    'code' => "with open('demo.txt', 'w', encoding='utf-8') as file:\n    file.write('Python Academy\\nSandbox example')\n\nwith open('demo.txt', 'r', encoding='utf-8') as file:\n    print(file.read())",
                ],
                [
                    'title' => 'Построчное чтение',
                    'description' => 'Удобный шаблон, если файл нужно обрабатывать построчно.',
                    'code' => "with open('lines.txt', 'w', encoding='utf-8') as file:\n    file.write('one\\ntwo\\nthree')\n\nwith open('lines.txt', 'r', encoding='utf-8') as file:\n    for line in file:\n        print(line.strip())",
                ],
            ],
        ],
        'math.sqrt' => [
            'summary' => 'Возвращает квадратный корень числа. Одна из самых используемых функций модуля `math` в геометрии, аналитике и численных задачах.',
            'syntax' => "import math\nmath.sqrt(x)",
            'returns' => 'Число `float` — квадратный корень аргумента.',
            'notes' => [
                'Для отрицательных чисел функция выдаст ошибку.',
                'Перед использованием нужно импортировать модуль `math`.',
                'Даже если корень целый, результат обычно будет `float`.',
                'Часто применяется в формулах расстояния и нормализации.',
            ],
            'examples' => [
                [
                    'title' => 'Корень из числа',
                    'description' => 'Базовый пример использования.',
                    'code' => "import math\nprint(math.sqrt(81))",
                ],
                [
                    'title' => 'Длина вектора',
                    'description' => 'Практический сценарий из аналитики и геометрии.',
                    'code' => "import math\nx = 3\ny = 4\nlength = math.sqrt(x ** 2 + y ** 2)\nprint(length)",
                ],
            ],
        ],
        're.findall' => [
            'summary' => 'Ищет все совпадения по регулярному выражению и возвращает их списком. Отлично подходит для извлечения email, чисел, дат, слов и других повторяющихся шаблонов.',
            'syntax' => "import re\nre.findall(pattern, text, flags=0)",
            'returns' => 'Список совпадений (`list`).',
            'notes' => [
                'Если совпадений нет, вернётся пустой список.',
                'Шаблоны удобно писать как raw-строки: `r\"...\"`.',
                'Если в выражении есть группы, результат будет зависеть от структуры групп.',
                'Хорошо подходит именно для “найти все”, в отличие от `search()` и `match()`.',
            ],
            'examples' => [
                [
                    'title' => 'Все числа в тексте',
                    'description' => 'Частый сценарий парсинга логов и отчётов.',
                    'code' => "import re\ntext = 'Заказы: 12, 45 и 108 штук'\nprint(re.findall(r'\\d+', text))",
                ],
                [
                    'title' => 'Email-адреса',
                    'description' => 'Извлечение всех email из строки.',
                    'code' => "import re\ntext = 'Пишите на a@test.com или team@academy.dev'\nemails = re.findall(r'[\\w.-]+@[\\w.-]+\\.\\w+', text)\nprint(emails)",
                ],
            ],
        ],
        'os.path.join' => [
            'summary' => 'Собирает части пути в один корректный путь для текущей операционной системы. Это безопаснее, чем соединять строки вручную через `/` или `\\\\`.',
            'syntax' => "import os\nos.path.join(part1, part2, ...)",
            'returns' => 'Строку с собранным путём.',
            'notes' => [
                'Учитывает особенности разделителей путей на разных ОС.',
                'Очень полезна в автоматизации и при работе с файлами.',
                'Позволяет собирать путь из нескольких частей без ручной конкатенации.',
                'Часто идёт в паре с `os.getcwd()` и `os.path.exists()`.',
            ],
            'examples' => [
                [
                    'title' => 'Путь к файлу',
                    'description' => 'Сборка пути из нескольких сегментов.',
                    'code' => "import os\npath = os.path.join('data', 'reports', 'result.txt')\nprint(path)",
                ],
                [
                    'title' => 'Путь из текущей папки',
                    'description' => 'Полезно, если путь нужно строить относительно текущей директории.',
                    'code' => "import os\nbase = os.getcwd()\nfull_path = os.path.join(base, 'demo', 'file.py')\nprint(full_path)",
                ],
            ],
        ],
    ];

    $isMath = str_starts_with($function, 'math.');
    $isOs = str_starts_with($function, 'os.');
    $isRe = str_starts_with($function, 're.');
    $isStringMethod = in_array($function, $categories['Строковые методы'], true);

    if (isset($custom[$function])) {
        $doc = $decorateDoc($custom[$function], $function);
    } elseif ($isMath) {
        $name = substr($function, 5);
        $doc = $decorateDoc([
            'summary' => "Функция `math.{$name}` относится к модулю `math` и используется для численных вычислений. Такие функции особенно полезны в аналитике, геометрии, симуляциях и задачах, где важны готовые математические операции.",
            'syntax' => "import math\nmath.{$name}(x)",
            'returns' => 'Числовой результат вычисления. Чаще всего это `float`, но некоторые функции могут возвращать и `int`.',
            'notes' => [
                'Перед использованием импортируйте модуль `math`.',
                'Большинство функций работают с `int` и `float`.',
                'Проверяйте домен функции: не каждая математическая операция допустима для любых значений.',
                'Для практики удобно запускать небольшие вычислительные примеры в песочнице и сразу смотреть результат.',
            ],
            'examples' => [
                [
                    'title' => 'Базовый вызов',
                    'description' => 'Минимальный пример для быстрого знакомства с функцией.',
                    'code' => "import math\nx = 16\nresult = math.{$name}(x)\nprint(result)",
                ],
                [
                    'title' => 'Список значений',
                    'description' => 'Показывает функцию на нескольких входных данных.',
                    'code' => "import math\nvalues = [1, 4, 9, 16]\nfor value in values:\n    print(value, '=>', math.{$name}(value))",
                ],
            ],
        ], $function);
    } elseif ($isOs) {
        $doc = $decorateDoc([
            'summary' => "Функция `{$function}` относится к модулю `os` и помогает работать с путями, файловой системой и окружением программы. Это важный набор инструментов для автоматизации.",
            'syntax' => "import os\n{$function}(...)",
            'returns' => 'Результат зависит от конкретной функции: путь, список файлов, булево значение или другая служебная информация.',
            'notes' => [
                'Функции `os` особенно полезны в скриптах автоматизации.',
                'С путями лучше работать через `os.path`, а не через ручную склейку строк.',
                'В песочнице безопаснее строить примеры на текущей папке и временных файлах.',
                'Для переносимости между ОС полагайтесь на стандартные функции модуля, а не на жёстко прописанные разделители.',
            ],
            'examples' => [
                [
                    'title' => 'Быстрый вызов',
                    'description' => 'Минимальный пример для проверки поведения функции.',
                    'code' => "import os\nprint({$function}())",
                ],
                [
                    'title' => 'Практический сценарий',
                    'description' => 'Показывает функцию в более жизненном контексте.',
                    'code' => $function === 'os.getcwd'
                        ? "import os\nbase = os.getcwd()\nprint('Текущая папка:', base)"
                        : ($function === 'os.listdir'
                            ? "import os\nprint('Содержимое текущей папки:')\nfor name in os.listdir(os.getcwd()):\n    print('-', name)"
                            : ($function === 'os.path.exists'
                                ? "import os\nwith open('sample.txt', 'w', encoding='utf-8') as file:\n    file.write('demo')\nprint(os.path.exists('sample.txt'))\nprint(os.path.exists('missing.txt'))"
                                : "import os\nbase = os.getcwd()\npath = os.path.join(base, 'examples', 'demo.py')\nprint(path)")),
                ],
            ],
        ], $function);
    } elseif ($isRe) {
        $doc = $decorateDoc([
            'summary' => "Функция `{$function}` из модуля `re` помогает искать, извлекать или изменять текст по шаблону регулярного выражения. Это один из самых мощных инструментов для обработки строк.",
            'syntax' => "import re\n{$function}(pattern, text)",
            'returns' => 'Тип результата зависит от конкретной функции: совпадение, список совпадений, объект шаблона или изменённая строка.',
            'notes' => [
                'Шаблоны удобнее писать как raw-строки: `r\"...\"`.',
                'Сложные регулярные выражения стоит тестировать по маленьким шагам.',
                'Для простых проверок иногда строковых методов достаточно и они читаются легче.',
                'Когда в тексте много однотипных структур, `re` экономит массу ручной обработки.',
            ],
            'examples' => [
                [
                    'title' => 'Поиск email',
                    'description' => 'Показывает типичный прикладной шаблон.',
                    'code' => "import re\ntext = 'Почта: demo@example.com'\nresult = {$function}(r'[\\w.-]+@[\\w.-]+\\.\\w+', text)\nprint(result)",
                ],
                [
                    'title' => 'Работа с числами',
                    'description' => 'Регулярные выражения часто используют для выделения чисел из текста.',
                    'code' => $function === 're.sub'
                        ? "import re\ntext = 'Python 3.12 released in 2026'\nprint(re.sub(r'\\d+', '#', text))"
                        : ($function === 're.compile'
                            ? "import re\npattern = re.compile(r'\\d+')\nprint(pattern.findall('A1 B22 C333'))"
                            : "import re\ntext = 'Order 17, order 23, order 88'\nprint({$function}(r'\\d+', text))"),
                ],
            ],
        ], $function);
    } elseif ($isStringMethod) {
        $doc = $decorateDoc([
            'summary' => "Метод строки `{$function}` используется для обработки текстовых данных. Такие методы особенно полезны при очистке ввода, поиске подстрок, форматировании и подготовке данных.",
            'syntax' => "text.{$function}(...)",
            'returns' => 'Обычно новую строку, но некоторые методы возвращают число или булево значение.',
            'notes' => [
                'Строки в Python неизменяемы, поэтому методы возвращают новое значение.',
                'Результат удобно сохранять в переменную, если он нужен дальше.',
                'Многие строковые методы отлично комбинируются: например, `strip().lower().split()`.',
                'Это один из самых практичных разделов Python для реальной обработки пользовательского ввода и текстов.',
            ],
            'examples' => [
                [
                    'title' => 'Базовый пример',
                    'description' => 'Показывает стандартный вызов метода на строке.',
                    'code' => "text = '  Hello Python Academy  '\nresult = text.{$function}()\nprint(result)",
                ],
                [
                    'title' => 'Практический текст',
                    'description' => 'Небольшой приближённый к реальности сценарий.',
                    'code' => in_array($function, ['split', 'join', 'replace', 'find', 'startswith', 'endswith', 'format'], true)
                        ? match ($function) {
                            'split' => "line = 'python,academy,sandbox'\nparts = line.split(',')\nprint(parts)",
                            'join' => "words = ['python', 'academy', 'sandbox']\nprint(' / '.join(words))",
                            'replace' => "text = 'I learn Java today'\nprint(text.replace('Java', 'Python'))",
                            'find' => "text = 'python academy sandbox'\nprint(text.find('academy'))",
                            'startswith' => "text = 'python academy'\nprint(text.startswith('python'))",
                            'endswith' => "filename = 'lesson.py'\nprint(filename.endswith('.py'))",
                            'format' => "name = 'Ada'\nlevel = 'Middle'\nprint('Студент: {} | Уровень: {}'.format(name, level))",
                        }
                        : "text = 'PyThOn AcAdEmY'\nresult = text.{$function}()\nprint(result)",
                ],
            ],
        ], $function);
    } else {
        $doc = $decorateDoc([
            'summary' => "Функция или метод `{$function}` применяется в Python для решения практических задач при работе с типами данных, коллекциями, итерациями и служебными операциями.",
            'syntax' => "{$function}(...)",
            'returns' => 'Тип результата зависит от аргументов и контекста вызова функции.',
            'notes' => [
                'Начинайте изучение с простого вызова на 1-2 понятных значениях.',
                'Смотрите, меняет ли функция объект на месте или возвращает новый результат.',
                'Обращайте внимание на типы аргументов: многие ошибки возникают именно из-за несовместимых типов.',
                'Лучший способ понять функцию — сразу запускать короткие примеры в песочнице и менять входные данные.',
            ],
            'examples' => [
                [
                    'title' => 'Стартовый пример',
                    'description' => 'Быстрый шаблон, который можно сразу открыть и доработать в песочнице.',
                    'code' => "# Изучаем {$function}\nvalue = {$function}(...)\nprint(value)",
                ],
            ],
        ], $function);
    }

    $relatedFunctions = [];
    $categoryItems = $categories[$category] ?? [];

    if (! empty($categoryItems)) {
        $currentIndex = array_search($function, $categoryItems, true);

        if ($currentIndex !== false) {
            foreach ([-2, -1, 1, 2] as $offset) {
                $candidate = $categoryItems[$currentIndex + $offset] ?? null;
                if ($candidate !== null && $candidate !== $function) {
                    $relatedFunctions[] = $candidate;
                }
            }
        }

        if (count($relatedFunctions) < 4) {
            foreach ($categoryItems as $candidate) {
                if ($candidate !== $function && ! in_array($candidate, $relatedFunctions, true)) {
                    $relatedFunctions[] = $candidate;
                }

                if (count($relatedFunctions) >= 4) {
                    break;
                }
            }
        }
    }

    $genericUseCases = match ($category) {
        'Встроенные функции' => [
            'Быстрые преобразования типов и базовые операции прямо в прикладном коде.',
            'Подготовка пользовательского ввода перед дальнейшей обработкой.',
            'Проверки, агрегирование и упрощение типовых задач без написания собственной функции.',
        ],
        'Строковые методы' => [
            'Очистка пользовательского ввода, файловых строк и данных из внешних источников.',
            'Нормализация текста для поиска, фильтрации, сравнения и валидации.',
            'Подготовка текстов для вывода, отчётов, шаблонов и простого парсинга.',
        ],
        'Числовые функции' => [
            'Расчёты, аналитика, нормализация значений и вычисление метрик.',
            'Работа с формулами, округлением, экстремумами и математическими преобразованиями.',
            'Подготовка числовых данных для отчётов, графиков и алгоритмов.',
        ],
        'Коллекции' => [
            'Изменение списков, словарей и множеств в бизнес-логике и практических сценариях.',
            'Фильтрация, перестройка, объединение и обход наборов данных.',
            'Подготовка структур для сериализации, вывода и промежуточных вычислений.',
        ],
        'Функции для итераций' => [
            'Потоковая обработка последовательностей без лишних промежуточных структур.',
            'Преобразование и фильтрация больших наборов данных шаг за шагом.',
            'Построение компактного функционального стиля там, где он делает код проще.',
        ],
        'Модуль OS' => [
            'Работа с путями, файлами и текущим окружением скрипта.',
            'Автоматизация повторяющихся задач на файловой системе.',
            'Подготовка скриптов, которые должны работать на разных операционных системах.',
        ],
        'Модуль регулярных выражений' => [
            'Поиск email, номеров, дат, артикулов и других шаблонов в тексте.',
            'Очистка и преобразование текстовых данных по правилам.',
            'Быстрый парсинг повторяющихся структур там, где строковых методов уже недостаточно.',
        ],
        default => [
            'Практические задачи по обработке данных и автоматизации.',
            'Упрощение повседневного Python-кода за счёт готовых инструментов языка.',
            'Быстрый запуск маленьких сценариев в песочнице и последующее усложнение решения.',
        ],
    };

    $genericPitfalls = match ($category) {
        'Встроенные функции' => [
            'Неправильные типы аргументов: строка, число и коллекция ведут себя по-разному.',
            'Ожидание, что функция изменит значение на месте, хотя она возвращает новый результат.',
            'Отсутствие обработки ошибок при преобразовании пользовательского ввода.',
        ],
        'Строковые методы' => [
            'Ожидание, что строка изменится на месте: в Python строковые методы возвращают новое значение.',
            'Путаница между поиском по подстроке и полным совпадением строки.',
            'Игнорирование регистра, пробелов и лишних символов по краям строки.',
        ],
        'Числовые функции' => [
            'Смешивание `int` и `float` без понимания последствий для результата.',
            'Неверные ожидания от округления и работы с дробными числами.',
            'Использование математической функции на значениях вне её допустимой области.',
        ],
        'Коллекции' => [
            'Путаница между методами, которые меняют коллекцию на месте, и теми, что возвращают новое значение.',
            'Изменение коллекции прямо во время обхода, что может приводить к пропуску элементов.',
            'Неверные ожидания относительно порядка элементов, особенно в множествах.',
        ],
        'Функции для итераций' => [
            'Забытый `list(...)`: результат `map`, `filter`, `zip` и `enumerate` часто нужно материализовать.',
            'Слишком “умный” функциональный стиль, из-за которого код становится труднее читать.',
            'Использование итератора повторно после того, как он уже был исчерпан.',
        ],
        'Модуль OS' => [
            'Ручная склейка путей вместо `os.path.join`, особенно если код должен быть переносимым.',
            'Предположение, что нужный файл или директория точно существуют.',
            'Запись в несуществующие пути без предварительной проверки структуры каталогов.',
        ],
        'Модуль регулярных выражений' => [
            'Слишком сложный шаблон, который трудно читать и поддерживать.',
            'Забытый raw-string префикс `r`, из-за чего экранирование работает не так, как ожидается.',
            'Использование `re`, когда задачу можно решить проще обычными строковыми методами.',
        ],
        default => [
            'Слишком раннее усложнение примеров вместо проверки функции на простых данных.',
            'Отсутствие промежуточных `print()` или тестовых вызовов в песочнице.',
            'Непонимание, что именно функция принимает и что именно возвращает.',
        ],
    };

    $doc['use_cases'] = array_values(array_filter(array_map('trim', $doc['use_cases'] ?? $genericUseCases)));
    $doc['pitfalls'] = array_values(array_filter(array_map('trim', $doc['pitfalls'] ?? $genericPitfalls)));
    $doc['related'] = array_values(array_slice(array_unique(array_filter($doc['related'] ?? $relatedFunctions)), 0, 6));
    $currentLocale = app()->getLocale();
    $defaultLocale = config('app.default_frontend_locale', 'ru');

    $categoryLabels = [
        'en' => [
            'Встроенные функции' => 'Built-in functions',
            'Строковые методы' => 'String methods',
            'Числовые функции' => 'Numeric functions',
            'Коллекции' => 'Collections',
            'Функции для итераций' => 'Iteration functions',
            'Модуль OS' => 'OS module',
            'Модуль регулярных выражений' => 'Regular expressions module',
        ],
        'tg' => [
            'Встроенные функции' => 'Функсияҳои дарунсохт',
            'Строковые методы' => 'Методҳои сатр',
            'Числовые функции' => 'Функсияҳои ададӣ',
            'Коллекции' => 'Коллексияҳо',
            'Функции для итераций' => 'Функсияҳо барои итератсия',
            'Модуль OS' => 'Модули OS',
            'Модуль регулярных выражений' => 'Модули ифодаҳои регулярӣ',
        ],
    ];

    $localizeFunctionDoc = static function (string $functionName, string $categoryName, array $baseDoc, string $locale): array {
        $localized = [
            'en' => [
                'summary' => 'The Python function or method `:function` is commonly used for practical work with :concept.',
                'returns' => 'The exact return value depends on the arguments and the current usage scenario.',
                'notes' => [
                    'Start with a short example and change one argument at a time.',
                    'Check whether `:function` returns a new value or changes an object in place.',
                    'Run the snippet in the sandbox to compare behavior on different inputs.',
                ],
                'exampleTitle' => 'Example :number',
                'exampleDescription' => 'A short sandbox-ready snippet you can adapt for your own case.',
                'concepts' => [
                    'Встроенные функции' => 'built-in language tools, type conversion, and everyday operations',
                    'Строковые методы' => 'text cleanup, formatting, and string analysis',
                    'Числовые функции' => 'calculations, metrics, and mathematical transformations',
                    'Коллекции' => 'lists, dictionaries, sets, and other collection workflows',
                    'Функции для итераций' => 'sequence processing and step-by-step transformations',
                    'Модуль OS' => 'paths, files, and operating system level automation',
                    'Модуль регулярных выражений' => 'pattern matching and structured text extraction',
                ],
                'useCases' => [
                    'Встроенные функции' => [
                        'Convert values before further processing.',
                        'Perform quick checks, aggregation, or simple transformations.',
                        'Reduce boilerplate in everyday Python code.',
                    ],
                    'Строковые методы' => [
                        'Normalize user input before validation or search.',
                        'Prepare text for reports, templates, and formatted output.',
                        'Clean up imported strings from files or external services.',
                    ],
                    'Числовые функции' => [
                        'Compute metrics, limits, and summary values.',
                        'Prepare numbers for analytics, reports, and algorithms.',
                        'Apply mathematical formulas without writing custom helpers.',
                    ],
                    'Коллекции' => [
                        'Rebuild and update lists, dictionaries, and sets.',
                        'Filter, merge, or traverse structured datasets.',
                        'Prepare intermediate data for serialization or output.',
                    ],
                    'Функции для итераций' => [
                        'Transform large sequences step by step.',
                        'Build streaming pipelines without unnecessary temporary structures.',
                        'Keep repetitive data processing concise and expressive.',
                    ],
                    'Модуль OS' => [
                        'Work with paths and files safely across environments.',
                        'Automate repetitive filesystem tasks.',
                        'Inspect the current script environment before running operations.',
                    ],
                    'Модуль регулярных выражений' => [
                        'Extract repeating text patterns such as numbers, ids, or emails.',
                        'Clean up raw strings using rules instead of manual parsing.',
                        'Search structured fragments inside longer text blocks.',
                    ],
                ],
                'pitfalls' => [
                    'Встроенные функции' => [
                        'Passing the wrong type of argument for the current function.',
                        'Expecting the function to mutate data in place when it returns a new value.',
                        'Skipping validation when converting user input.',
                    ],
                    'Строковые методы' => [
                        'Forgetting that string methods return a new string.',
                        'Mixing up substring checks with exact comparison.',
                        'Ignoring case, whitespace, or punctuation around the main text.',
                    ],
                    'Числовые функции' => [
                        'Mixing `int` and `float` without understanding the result.',
                        'Expecting rounding or precision behavior that the function does not provide.',
                        'Calling a math function outside its valid domain.',
                    ],
                    'Коллекции' => [
                        'Confusing methods that mutate a collection with methods that return a new value.',
                        'Changing a collection while iterating over it.',
                        'Assuming a stable order where the collection type does not guarantee one.',
                    ],
                    'Функции для итераций' => [
                        'Forgetting to materialize the iterator when you need a concrete result.',
                        'Making the pipeline so clever that the code becomes harder to read.',
                        'Trying to reuse an iterator that has already been exhausted.',
                    ],
                    'Модуль OS' => [
                        'Hardcoding path separators instead of using the standard helpers.',
                        'Assuming a file or directory already exists.',
                        'Writing to a path before checking the target structure.',
                    ],
                    'Модуль регулярных выражений' => [
                        'Using a pattern that is harder to maintain than the underlying task.',
                        'Forgetting the raw string prefix for escaped sequences.',
                        'Using regex where plain string methods would be simpler and clearer.',
                    ],
                ],
            ],
            'tg' => [
                'summary' => 'Функсия ё методи Python-и `:function` одатан барои кори амалӣ бо :concept истифода мешавад.',
                'returns' => 'Қимати дақиқи баргардондашаванда аз аргументҳо ва сенарияи истифода вобаста аст.',
                'notes' => [
                    'Аз мисоли кӯтоҳ оғоз кунед ва аргументҳоро якто-якто иваз намоед.',
                    'Санҷед, ки `:function` қимати нав бармегардонад ё объектро дар ҷойи худ тағйир медиҳад.',
                    'Кодро дар sandbox иҷро кунед, то рафторро бо додаҳои гуногун муқоиса намоед.',
                ],
                'exampleTitle' => 'Мисоли :number',
                'exampleDescription' => 'Порчаи кӯтоҳи омода барои sandbox, ки метавонед барои ҳолати худ тағйир диҳед.',
                'concepts' => [
                    'Встроенные функции' => 'асбобҳои дарунсохти забон, табдилдиҳии навъҳо ва амалиётҳои ҳаррӯза',
                    'Строковые методы' => 'поксозӣ, форматбандӣ ва таҳлили сатрҳо',
                    'Числовые функции' => 'ҳисобҳо, метрикаҳо ва табдилҳои математикӣ',
                    'Коллекции' => 'рӯйхатҳо, луғатҳо, маҷмӯаҳо ва кори амалӣ бо коллексияҳо',
                    'Функции для итераций' => 'коркарди пайдарпаӣ ва табдилҳои қадам ба қадам',
                    'Модуль OS' => 'роҳҳо, файлҳо ва автоматизатсияи сатҳи системаи амалиётӣ',
                    'Модуль регулярных выражений' => 'ҷустуҷӯи намунаҳо ва гирифтани сохторҳои матнӣ',
                ],
                'useCases' => [
                    'Встроенные функции' => [
                        'Пеш аз коркарди минбаъда қиматҳоро табдил диҳед.',
                        'Санҷишҳо, агрегатсия ва табдилҳои зудро иҷро кунед.',
                        'Коди ҳаррӯзаи Python-ро кӯтоҳ ва фаҳмо нигоҳ доред.',
                    ],
                    'Строковые методы' => [
                        'Воридоти корбарро пеш аз ҷустуҷӯ ё санҷиш нормализатсия кунед.',
                        'Матнро барои ҳисобот, шаблон ва барориши ниҳоӣ омода намоед.',
                        'Сатрҳои аз файл ё сервисҳои беруна омадаро пок кунед.',
                    ],
                    'Числовые функции' => [
                        'Метрикаҳо, ҳудудҳо ва қиматҳои ҷамъбастиро ҳисоб кунед.',
                        'Ададҳоро барои таҳлил, ҳисобот ва алгоритмҳо омода созед.',
                        'Формулаҳои математикӣ бе навиштани helper-и иловагӣ истифода баред.',
                    ],
                    'Коллекции' => [
                        'Рӯйхатҳо, луғатҳо ва маҷмӯаҳоро навсозӣ ё аз нав бисозед.',
                        'Маҷмӯи додаҳоро филтр, муттаҳид ё паймоиш кунед.',
                        'Сохторҳои мобайниро барои сериализатсия ё барориш омода намоед.',
                    ],
                    'Функции для итераций' => [
                        'Пайдарпаии калонро қадам ба қадам табдил диҳед.',
                        'Ҷараёнҳои коркардро бе сохторҳои муваққатии зиёдатӣ созед.',
                        'Коркарди такрории додаҳоро кӯтоҳ ва ифоданок нигоҳ доред.',
                    ],
                    'Модуль OS' => [
                        'Бо роҳҳо ва файлҳо дар муҳитҳои гуногун бехатар кор кунед.',
                        'Амалиётҳои такроршавандаи файлӣ автоматӣ гардонед.',
                        'Пеш аз иҷро муҳити ҷории скриптро санҷед.',
                    ],
                    'Модуль регулярных выражений' => [
                        'Намунаҳои такроршавандаро, мисли рақам, email ё id, ҷудо кунед.',
                        'Матни хомро бо қоидаҳо тоза намоед, на бо parsing-и дастӣ.',
                        'Қисмҳои сохториро дар матни дароз зуд ёбед.',
                    ],
                ],
                'pitfalls' => [
                    'Встроенные функции' => [
                        'Додани навъи нодурусти аргумент барои функсияи интихобшуда.',
                        'Интизори он будан, ки функсия додаҳоро дар ҷойи худ иваз мекунад, дар ҳоле ки қимати нав бармегардонад.',
                        'Нагузаронидани санҷиш ҳангоми табдили воридоти корбар.',
                    ],
                    'Строковые методы' => [
                        'Фаромӯш кардани он, ки методҳои сатр қимати нав бармегардонанд.',
                        'Омехтани ҷустуҷӯи зерсатр бо муқоисаи пурра.',
                        'Нодида гирифтани регистр, фосила ё аломатҳои изофӣ дар канорҳо.',
                    ],
                    'Числовые функции' => [
                        'Омехтани `int` ва `float` бидуни фаҳмиши натиҷа.',
                        'Интизори рафтори нодуруст аз округкунӣ ё дақиқият.',
                        'Истифодаи функсияи математикӣ берун аз доираи иҷозатдодаи он.',
                    ],
                    'Коллекции' => [
                        'Омехтани методҳое, ки коллексияро тағйир медиҳанд, бо методҳое, ки қимати нав бармегардонанд.',
                        'Тағйир додани коллексия ҳангоми паймоиш.',
                        'Интизори тартиби устувор дар ҷое, ки навъи коллексия онро кафолат намедиҳад.',
                    ],
                    'Функции для итераций' => [
                        'Фаромӯш кардани materialize кардани iterator ҳангоми зарурати натиҷаи тайёр.',
                        'Аз ҳад “зирак” сохтани pipeline то ҷое, ки хонданаш душвор шавад.',
                        'Кӯшиши истифодаи дубораи iterator-и аллакай тамомшуда.',
                    ],
                    'Модуль OS' => [
                        'Сахт навиштани ҷудокунандаи роҳ ба ҷойи истифодаи helper-ҳои стандартӣ.',
                        'Гумон кардан, ки файл ё директория аллакай вуҷуд дорад.',
                        'Навиштан ба роҳ бе санҷиши сохтори мақсаднок.',
                    ],
                    'Модуль регулярных выражений' => [
                        'Истифодаи шаблоне, ки аз худи масъала душвортар шудааст.',
                        'Фаромӯш кардани raw-string prefix барои escape-пайдарпаӣҳо.',
                        'Истифодаи regex дар ҳолате, ки методҳои одии сатр кофӣ ва равшананд.',
                    ],
                ],
            ],
        ];

        if (! isset($localized[$locale])) {
            return $baseDoc;
        }

        $copy = $localized[$locale];
        $baseDoc['summary'] = str_replace(
            [':function', ':concept'],
            [$functionName, $copy['concepts'][$categoryName] ?? 'practical Python workflows'],
            $copy['summary']
        );
        $baseDoc['returns'] = $copy['returns'];
        $baseDoc['notes'] = array_map(
            static fn (string $note): string => str_replace(':function', $functionName, $note),
            $copy['notes']
        );
        $baseDoc['use_cases'] = $copy['useCases'][$categoryName] ?? [];
        $baseDoc['pitfalls'] = $copy['pitfalls'][$categoryName] ?? [];
        $baseDoc['examples'] = collect($baseDoc['examples'] ?? [])->values()->map(
            static function (array $example, int $index) use ($copy): array {
                return array_merge($example, [
                    'title' => str_replace(':number', (string) ($index + 1), $copy['exampleTitle']),
                    'description' => $copy['exampleDescription'],
                ]);
            }
        )->all();

        return $baseDoc;
    };

    if ($currentLocale !== $defaultLocale) {
        $doc = $localizeFunctionDoc($function, $category, $doc, $currentLocale);
    }

    return view('site.layouts.function', [
        'functionName' => $function,
        'category' => $categoryLabels[$currentLocale][$category] ?? $category,
        'doc' => $doc,
    ]);
})->name('site.layouts.function');

Route::get('/directory/function/{function}', function (string $function) {
    return redirect()->route('site.layouts.function', ['function' => $function]);
});


Route::get('sandbox2/{task_id?}', [Sandbox2Controller::class, 'index'])->name('site.layouts.sandbox2');
Route::post('sandbox2/run', [Sandbox2Controller::class, 'run'])->name('site.layouts.sandbox2.run');
Route::post('sandbox2/award', [Sandbox2Controller::class, 'award'])->middleware('auth')->name('site.layouts.sandbox2.award');

Route::resource('courses', CourseController::class);
Route::resource('modules', ModuleController::class);
Route::resource('lessons', LessonController::class);
Route::resource('tasks', TaskController::class);
Route::resource('submissions', SubmissionController::class);
Route::resource('progress', ProgressController::class);
Route::resource('certificates', CertificateController::class);
Route::resource('users', UserController::class);
Route::post('/sandbox2/reset', [Sandbox2Controller::class, 'reset'])
    ->name('site.layouts.sandbox2.reset')
    ->middleware('auth');

Route::post('sandbox2/submit', [TrainerController::class, 'submitSolution'])
    ->name('site.layouts.sandbox2.submit')
    ->middleware(['web', 'throttle:30,1']);

Route::get('/certificates-registry', [TrainerController::class, 'listCertificates'])
    ->name('site.certificates.list');

// Просмотр конкретного сертификата
Route::get('/certificate/{code}', [TrainerController::class, 'viewCertificate'])
    ->name('trainer.certificate.view');

// Проверка подлинности (API)
Route::get('/certificate/verify/{code}', [TrainerController::class, 'verifyCertificate'])
    ->name('trainer.certificate.verify')
    ->middleware('throttle:60,1'); // защита от перебора
require __DIR__.'/auth.php';
