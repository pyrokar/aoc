<?php

declare(strict_types=1);

namespace AOCTest\Year2026\Day02;

use AOC\Year2026\Day02\PartOne;
use AOCTest\Util\SolutionTestCase;
use Override;
use Safe\Exceptions\FilesystemException;

final class PartOneTest extends SolutionTestCase
{
    /** @var class-string */
    public string $solutionClass = PartOne::class;

    /**
     * @throws FilesystemException
     *
     * @return array<int, array<mixed>>
     */
    #[Override]
    public function data(): array
    {
        return [
            [['obbvb'], 16],
            [['roygbv'], 11],
            [['vbgyor'], 30],
            [['vvvvvv'], 35],
            [[$this->lineFromFile(__DIR__ . DS . 'input')], 3790],
        ];
    }
}
