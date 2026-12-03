<?php

declare(strict_types=1);

namespace AOC\Year2026\Day03;

use AOC\Util\Position2D;

final class PartOne
{
    use Shared;

    /**
     * @param array<string, Position2D> $map
     * @param int $x
     * @param int $y
     *
     * @return array<Position2D>
     */
    protected function getUpperRightPos(array $map, int $x, int $y): array
    {
        return array_filter($map, static fn(Position2D $pos) => $pos->x > $x && $pos->y === $y);
    }
}
