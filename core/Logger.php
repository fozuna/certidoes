<?php

class Logger
{
    public static function info(string $message, array $context = []): void
    {
        self::write('INFO', $message, $context);
    }

    public static function error(string $message, array $context = []): void
    {
        self::write('ERROR', $message, $context);
    }

    private static function write(string $level, string $message, array $context): void
    {
        $file = (string) Config::get('LOG_FILE');
        $dir = dirname($file);
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        $line = sprintf("[%s] %s %s %s%s", date('Y-m-d H:i:s'), $level, $message, $context ? json_encode($context, JSON_UNESCAPED_UNICODE) : '', PHP_EOL);
        file_put_contents($file, $line, FILE_APPEND);
    }
}
