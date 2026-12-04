<?php

declare(strict_types=1);

namespace AOC\Year2026\Day04;

trait Shared
{
    /**
     * @param string $barcode
     *
     * @return int
     */
    protected function getMinInstructions(string $barcode): int
    {
        $barcodeArray = str_split($barcode);
        $instructionLength = 1;

        while (true) {
            $parts = array_chunk($barcodeArray, $instructionLength);
            $first = array_shift($parts) ?? [];

            foreach ($parts as $part) {
                foreach ($first as $i => $char) {
                    if ($char === '?') {
                        $first[$i] = $part[$i];
                    } elseif (!isset($part[$i]) || $part[$i] === '?') {
                        continue;
                    } elseif ($char !== $part[$i]) {
                        $instructionLength++;
                        continue 3;
                    }
                }
            }

            break;
        }

        return $instructionLength;
    }
}
