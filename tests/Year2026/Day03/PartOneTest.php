<?php

declare(strict_types=1);

namespace AOCTest\Year2026\Day03;

use AOC\Year2026\Day03\PartOne;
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
            [[$this->generatorFromFile(__DIR__ . DS . 'PartOne' . DS . 'test_1')], 1],
            [[$this->generatorFromFile(__DIR__ . DS . 'PartOne' . DS . 'test_2')], 2],
            [[$this->generatorFromFile(__DIR__ . DS . 'PartOne' . DS . 'test_5')], 5],
            [[$this->generatorFromFile(__DIR__ . DS . 'PartOne' . DS . 'test_30')], 30],
            [[$this->generatorFromFile(__DIR__ . DS . 'input')], 384],
        ];
    }
}
