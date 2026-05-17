<?php
declare(strict_types=1);

class FileManager
{
    public static string $dir = __DIR__ . '/text';

    public static function read(string $filename): string
    {
        $path = self::$dir . '/' . $filename;

        if (!file_exists($path)) {
            return 'Файл не знайдено.';
        }

        return (string) file_get_contents($path);
    }

    public static function write(string $filename, string $text): void
    {
        $path = self::$dir . '/' . $filename;
        file_put_contents($path, $text . PHP_EOL, FILE_APPEND);
    }

    public static function clear(string $filename): void
    {
        $path = self::$dir . '/' . $filename;
        file_put_contents($path, '');
    }
}
