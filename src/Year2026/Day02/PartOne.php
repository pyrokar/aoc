<?php

declare(strict_types=1);

namespace AOC\Year2026\Day02;

use function str_split;

final class PartOne
{
    use Shared;

    /**
     * @param string $input
     *
     * @return list<string>
     */
    private function initProgram(string $input): array
    {
        return str_split($input);
    }
}
