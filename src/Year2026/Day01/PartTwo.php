<?php

declare(strict_types=1);

namespace AOC\Year2026\Day01;

use Generator;

use function array_keys;
use function array_product;
use function array_slice;
use function arsort;

final class PartTwo
{
    /**
     * @param Generator<int, string> $input
     *
     * @return int
     */
    public function __invoke(Generator $input): int
    {
        $ids = [];

        foreach ($input as $id) {
            inc($ids[(int) $id]);
        }

        arsort($ids);

        $bottom3 = array_slice($ids, -3, 3, preserve_keys: true);

        return (int) array_product(array_keys($bottom3));
    }
}
