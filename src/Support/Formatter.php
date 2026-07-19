<?php

declare(strict_types=1);

namespace Tequia\AboutPlus\Support;

/**
 * Value formatting helpers shared by every section.
 */
class Formatter
{
    public const NOT_AVAILABLE = 'Not available';

    private const BYTE_UNITS = ['B', 'KB', 'MB', 'GB', 'TB', 'PB'];

    /**
     * Format a byte count using binary units: 1023 B, 12 KB, 2.3 GB.
     */
    public function bytes(int $bytes): string
    {
        if ($bytes < 1024) {
            return $bytes.' B';
        }

        $power = min(
            (int) floor(log($bytes, 1024)),
            count(self::BYTE_UNITS) - 1,
        );

        $value = $bytes / (1024 ** $power);

        // Keep one decimal for the smaller magnitudes only — "2.3 GB" reads
        // well, "348.7 KB" is just noise.
        $decimals = $value < 10 ? 1 : 0;

        return $this->trimZero(number_format($value, $decimals)).' '.self::BYTE_UNITS[$power];
    }

    /**
     * Format a duration expressed in milliseconds.
     */
    public function duration(float $milliseconds): string
    {
        if ($milliseconds < 1000) {
            return round($milliseconds).' ms';
        }

        return $this->trimZero(number_format($milliseconds / 1000, 2)).' s';
    }

    public function boolean(bool $value): string
    {
        return $value ? 'true' : 'false';
    }

    /**
     * Fall back to "Not available" for values a section could not resolve.
     */
    public function fallback(string|int|float|null $value): string
    {
        $value = is_string($value) ? trim($value) : $value;

        return $value === null || $value === '' ? self::NOT_AVAILABLE : (string) $value;
    }

    /**
     * Shorten a string, keeping whole characters and appending an ellipsis.
     */
    public function truncate(string $value, int $limit): string
    {
        if (mb_strlen($value) <= $limit) {
            return $value;
        }

        return rtrim(mb_substr($value, 0, max($limit - 1, 1))).'…';
    }

    private function trimZero(string $number): string
    {
        return str_contains($number, '.')
            ? rtrim(rtrim($number, '0'), '.')
            : $number;
    }
}
