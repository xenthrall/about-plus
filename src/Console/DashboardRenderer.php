<?php

declare(strict_types=1);

namespace Tequia\AboutPlus\Console;

use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Terminal;
use Tequia\AboutPlus\Support\Formatter;

/**
 * Paints the dashboard.
 *
 * This is the only class in the package that knows about colours, box drawing
 * characters and terminal width; sections deal in plain values alone.
 */
class DashboardRenderer
{
    private const MIN_WIDTH = 48;

    private const MAX_WIDTH = 74;

    private const INDENT = '  ';

    public function __construct(
        private readonly Formatter $formatter,
        private readonly Terminal $terminal = new Terminal,
    ) {}

    public function banner(OutputInterface $output, string $title, string $subtitle = ''): void
    {
        $width = $this->width();
        $inner = $width - 2;

        $heading = $subtitle === '' ? $title : $title.'  ·  '.$subtitle;
        $heading = $this->formatter->truncate($heading, $inner - 4);

        $output->writeln('');
        $output->writeln(self::INDENT.'<fg=bright-magenta>╭'.str_repeat('─', $inner).'╮</>');
        $output->writeln(sprintf(
            '%s<fg=bright-magenta>│</>%s<options=bold>%s</>%s<fg=bright-magenta>│</>',
            self::INDENT,
            str_repeat(' ', $this->leftPad($heading, $inner)),
            $heading,
            str_repeat(' ', $inner - $this->leftPad($heading, $inner) - $this->widthOf($heading)),
        ));
        $output->writeln(self::INDENT.'<fg=bright-magenta>╰'.str_repeat('─', $inner).'╯</>');
    }

    /**
     * @param  array<string, string>  $entries
     */
    public function section(OutputInterface $output, string $label, array $entries): void
    {
        if ($entries === []) {
            return;
        }

        $output->writeln('');
        $output->writeln(self::INDENT.'<fg=bright-cyan;options=bold>'.$label.'</>');
        $output->writeln(self::INDENT.'<fg=gray>'.str_repeat('─', $this->width()).'</>');

        foreach ($entries as $key => $value) {
            $output->writeln(self::INDENT.$this->entry($key, $value));
        }
    }

    public function footer(OutputInterface $output, string $duration, string $memory): void
    {
        $output->writeln('');
        $output->writeln(self::INDENT.'<fg=gray>'.str_repeat('─', $this->width()).'</>');
        $output->writeln(sprintf(
            '%s<fg=gray>Rendered in</> <fg=bright-white>%s</> <fg=gray>using</> <fg=bright-white>%s</> <fg=gray>of memory</>',
            self::INDENT,
            $duration,
            $memory,
        ));
        $output->writeln('');
    }

    /**
     * Render one "Label ······ value" line, padded to the section width.
     */
    private function entry(string $label, string $value): string
    {
        $width = $this->width();

        // Never let a long value eat the label: it keeps its half of the line.
        $value = $this->formatter->truncate($value, max($width - $this->widthOf($label) - 4, 12));

        $dots = max($width - $this->widthOf($label) - $this->widthOf($value) - 2, 1);

        return sprintf(
            '<fg=default>%s</> <fg=gray>%s</> %s',
            $label,
            str_repeat('·', $dots),
            $this->style($value),
        );
    }

    /**
     * Colour a value by what it says, so sections stay presentation free.
     */
    private function style(string $value): string
    {
        return match (true) {
            $value === Formatter::NOT_AVAILABLE => '<fg=gray>'.$value.'</>',
            $value === 'true' => '<fg=yellow>true</>',
            $value === 'false' => '<fg=gray>false</>',
            in_array($value, ['production', 'prod'], true) => '<fg=bright-red;options=bold>'.$value.'</>',
            in_array($value, ['local', 'testing', 'staging'], true) => '<fg=bright-green>'.$value.'</>',
            default => '<fg=bright-white>'.$value.'</>',
        };
    }

    private function leftPad(string $heading, int $inner): int
    {
        return max((int) floor(($inner - $this->widthOf($heading)) / 2), 0);
    }

    private function widthOf(string $value): int
    {
        return mb_strwidth($value);
    }

    private function width(): int
    {
        $width = $this->terminal->getWidth() - (mb_strlen(self::INDENT) * 2);

        return max(min($width, self::MAX_WIDTH), self::MIN_WIDTH);
    }
}
