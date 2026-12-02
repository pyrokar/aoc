<?php

declare(strict_types=1);

namespace AOCTest\Year2026\Day02;

use AOC\Year2026\Day02\PartTwo;
use AOCTest\Util\SolutionTestCase;
use Override;
use Safe\Exceptions\FilesystemException;

final class PartTwoTest extends SolutionTestCase
{
    /** @var class-string */
    public string $solutionClass = PartTwo::class;

    /**
     * @throws FilesystemException
     *
     * @return array<int, array<mixed>>
     */
    #[Override]
    public function data(): array
    {
        return [
            [['rybryb'], 32],
            [['vrvbvg'], 33],
            [['groovyyoyo'], 55],
            [['roygbvroygbvroygbv'], 103],
            [[$this->lineFromFile(__DIR__ . DS . 'input')], 6409],
        ];
    }
}
