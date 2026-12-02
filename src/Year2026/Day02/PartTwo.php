<?php

declare(strict_types=1);

namespace AOC\Year2026\Day02;

use function str_split;
use function uasort;

final class PartTwo
{
    use Shared;

    /**
     * @param string $input
     *
     * @return array<string>
     */
    private function initProgram(string $input): array
    {
        $program = str_split($input);

        $sortOrder = ['r' => 0, 'v' => 1, 'b' => 2, 'g' => 3, 'y' => 4, 'o' => 5];

        uasort($program, static fn(string $a, string $b): int => $sortOrder[$a] <=> $sortOrder[$b]);

        return $program;
    }
}
