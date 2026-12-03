<?php

declare(strict_types=1);

namespace AOC\Year2026\Day03;

use AOC\Util\Position2D;
use Generator;
use ValueError;

trait Shared
{
    /**
     * @param Generator<int, string> $input
     *
     * @throws ValueError
     *
     * @return int
     */
    public function __invoke(Generator $input): int
    {
        $squares = 0;

        $map = [];
        $rows = [];

        foreach ($input as $y => $line) {
            $rows[$y] = [];

            foreach (str_split($line) as $x => $char) {
                if ($char !== '#') {
                    continue;
                }

                $pos = new Position2D($x, $y);

                $map[$pos->getKey()] = $pos;
                $rows[$y][] = $x;
            }
        }

        foreach ($rows as $y => $row) {
            foreach ($row as $upperLeftX) {
                foreach ($this->getUpperRightPos($map, $upperLeftX, $y) as $upperRightPos) {
                    $dx = $upperRightPos->x - $upperLeftX;
                    $dy = $upperRightPos->y - $y;

                    $keyLeftBottom = Position2D::key($upperLeftX - $dy, $y + $dx);
                    $keyRightBottom = Position2D::key($upperRightPos->x - $dy, $upperRightPos->y + $dx);

                    if (isset($map[$keyLeftBottom], $map[$keyRightBottom])) {
                        ++$squares;
                    }
                }
            }
        }

        return $squares;
    }
}
