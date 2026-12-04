<?php

declare(strict_types=1);

namespace AOC\Year2026\Day04;

use Generator;

final class PartTwo
{
    use Shared;

    /**
     * @param Generator<int, string> $input
     *
     * @return int
     */
    public function __invoke(Generator $input): int
    {
        $barcode = '';

        foreach ($input as $line) {
            $barcode .= $line;
        }

        return $this->getMinInstructions($barcode);
    }
}
