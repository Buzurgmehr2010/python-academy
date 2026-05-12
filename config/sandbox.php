<?php

return [
    'driver' => env('PYTHON_SANDBOX_DRIVER', 'auto'),

    /*
    |--------------------------------------------------------------------------
    | Command Driver
    |--------------------------------------------------------------------------
    |
    | By default this runs local Python for development. In production replace
    | the command with a real sandbox wrapper such as nsjail or firejail.
    | Available placeholders: {code_path}, {workdir}
    |
    */
    'command' => env('PYTHON_SANDBOX_COMMAND', 'python3 {code_path}'),

    'timeout_seconds' => (float) env('PYTHON_SANDBOX_TIMEOUT', 5),

    'working_directory' => env('PYTHON_SANDBOX_WORKDIR') ?: storage_path('app/sandbox'),

    'nsjail' => [
        'binary' => env('PYTHON_SANDBOX_NSJAIL_BINARY', 'nsjail'),
        'python_binary' => env('PYTHON_SANDBOX_NSJAIL_PYTHON', '/usr/bin/python3'),
        'uid' => (int) env('PYTHON_SANDBOX_NSJAIL_UID', 99999),
        'gid' => (int) env('PYTHON_SANDBOX_NSJAIL_GID', 99999),
        'memory_limit_mb' => (int) env('PYTHON_SANDBOX_NSJAIL_MEMORY_MB', 256),
        'cpu_limit_seconds' => (int) env('PYTHON_SANDBOX_NSJAIL_CPU_SECONDS', 5),
        'max_open_files' => (int) env('PYTHON_SANDBOX_NSJAIL_NOFILE', 64),
        'seccomp_policy' => env('PYTHON_SANDBOX_NSJAIL_SECCOMP_POLICY'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Reward System
    |--------------------------------------------------------------------------
    */
    'reward' => [
        'example_points' => (int) env('SANDBOX_EXAMPLE_POINTS', 10),
        'certificate_threshold' => (int) env('SANDBOX_CERTIFICATE_THRESHOLD', 100),
    ],
];
