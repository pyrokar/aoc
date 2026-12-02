<?php

declare(strict_types=1);

namespace AOC\Year2026\Day02;

trait Shared
{
    /**
     * @var array<list<int>>
     */
    protected static array $incMap = [
        [6, 1, 2, 3, 4, 5],
        [5, 6, 1, 2, 3, 4],
        [4, 5, 6, 1, 2, 3],
        [3, 4, 5, 6, 1, 2],
        [2, 3, 4, 5, 6, 1],
        [1, 2, 3, 4, 5, 6],
    ];

    /**
     * @var array<string, int>
     */
    protected static array $map = [
        'r' => 0,
        'o' => 1,
        'y' => 2,
        'g' => 3,
        'b' => 4,
        'v' => 5,
    ];

    /**
     * @param string $input
     *
     * @return int
     */
    public function __invoke(string $input): int
    {
        $program = $this->initProgram($input);

        $state = 'r';
        $distance = 0;

        foreach ($program as $instruction) {
            $distance += self::$incMap[self::$map[$state]][self::$map[$instruction]];
            $state = $instruction;
        }

        return $distance;
    }
}
