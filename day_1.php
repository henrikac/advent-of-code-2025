<?php

declare(strict_types=1);

solve_puzzle();

function solve_puzzle(): void {
    $result_puzzle_one = 0;
    $result_puzzle_two = 0;
    $pointer = 50;

    $handle = fopen(__DIR__ . '/input-1.txt', 'r');

    if (false === $handle) {
        echo 'failed to read input data';
        exit(1);
    }

    while (($line = fgets($handle)) !== false) {
        if (!preg_match('/^(?<direction>[LR])(?<steps>\d+)$/', $line, $matches)) {
            echo 'failed to parse line: ' . $line;
            exit(1);
        }

        $direction = $matches['direction'];
        $steps = (int) $matches['steps'];

        list($clicked_end, $zero_hits_during) = rotate_dial($steps, $direction, $pointer);

        $result_puzzle_one += $clicked_end;
        $result_puzzle_two += $zero_hits_during;
    }

    fclose($handle);

    echo "Puzzle one: $result_puzzle_one" . PHP_EOL;
    echo "Puzzle two: $result_puzzle_two" . PHP_EOL;
}

function rotate_dial(int $steps, string $direction, int &$pointer): array {
    $zero_hits_during = 0;

    for ($i = 0; $i < $steps; $i++) {
        if ($direction === 'L') {
            $pointer = ($pointer + 99) % 100;
        } else {
            $pointer = ($pointer + 1) % 100;
        }

        if ($pointer === 0) {
            $zero_hits_during++;
        }
    }

    $landed_on_zero = $pointer === 0 ? 1 : 0;

    return [$landed_on_zero, $zero_hits_during];
}