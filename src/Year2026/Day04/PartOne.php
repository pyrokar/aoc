<?php

declare(strict_types=1);

namespace AOC\Year2026\Day04;

use Generator;

final class PartOne
{
    use Shared;
    /**
     * @param Generator<int, string> $input
     *
     * @return int
     */
    public function __invoke(Generator $input): int
    {
        $total = 0;

        foreach ($input as $barcode) {
            $total += $this->getMinInstructions($barcode);
        }

        return $total;
    }
}
