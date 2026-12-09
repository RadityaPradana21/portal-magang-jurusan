<?php

namespace App\Services;

final class UploadScanner
{
    public const CLEAN = 'clean';
    public const INFECTED = 'infected';
    public const ERROR = 'error';

    public function __construct(
        private readonly string $binary = 'clamdscan',
        private readonly int $timeoutSeconds = 30,
    ) {
    }

    public function scan(string $absolutePath): string
    {
        if (! is_file($absolutePath) || ! is_readable($absolutePath)) {
            return self::ERROR;
        }

        $process = @proc_open(
            [$this->binary, '--no-summary', '--fdpass', $absolutePath],
            [1 => ['pipe', 'w'], 2 => ['pipe', 'w']],
            $pipes,
        );
        if (! is_resource($process)) {
            return self::ERROR;
        }

        foreach ($pipes as $pipe) {
            stream_set_blocking($pipe, false);
        }

        $deadline = microtime(true) + $this->timeoutSeconds;
        $exit = null;
        while (true) {
            $state = proc_get_status($process);
            foreach ($pipes as $pipe) {
                stream_get_contents($pipe);
            }
            if (! $state['running']) {
                $exit = $state['exitcode'];
                break;
            }
            if (microtime(true) > $deadline) {
                proc_terminate($process, 9);
                break;
            }
            usleep(50_000);
        }

        foreach ($pipes as $pipe) {
            fclose($pipe);
        }
        proc_close($process);

        return match ($exit) {
            0 => self::CLEAN,
            1 => self::INFECTED,
            default => self::ERROR,
        };
    }
}
