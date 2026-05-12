<?php

namespace App\Support;

class LocalizedCrudValue
{
    public static function text(?string $value): string
    {
        if (! is_string($value) || trim($value) === '') {
            return (string) $value;
        }

        return __($value);
    }

    public static function lessonTitle(?string $value): string
    {
        if (! is_string($value) || trim($value) === '') {
            return (string) $value;
        }

        if (preg_match('/^Урок\s+(\d+):\s+(.+)$/u', $value, $matches) === 1) {
            return __('Урок :number: :topic', [
                'number' => $matches[1],
                'topic' => __($matches[2]),
            ]);
        }

        return __($value);
    }

    public static function taskTitle(?string $value): string
    {
        if (! is_string($value) || trim($value) === '') {
            return (string) $value;
        }

        $prefix = 'Задание к уроку: ';

        if (str_starts_with($value, $prefix)) {
            return __('Задание к уроку: :lesson', [
                'lesson' => self::lessonTitle(trim((string) str($value)->after($prefix))),
            ]);
        }

        return __($value);
    }
}
