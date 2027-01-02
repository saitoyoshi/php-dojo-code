<?php

declare(strict_types=1);

function mergeSlots(array $slots): array
{
    if ($slots === []) {
        return [];
    }
    usort($slots,static function (array $a,array $b): int {
        return $a[0] <=> $b[0] ?: $a[1] <=> $b[1];
    });
    $merged = [$slots[0]];
    for ($i = 1, $n = count($slots); $i < $n; $i++) {
        [$currentStart,$currentEnd] = $slots[$i];
        $lastIdx = count($merged)-1;

        if ($merged[$lastIdx][1] >= $currentStart) {
            $merged[$lastIdx][1] = max($merged[$lastIdx][1], $currentEnd);
        } else {
            $merged[] = [$currentStart, $currentEnd];
        }
    }
    return $merged;
}
var_dump(mergeSlots([
    [30, 50],
    [0, 20],
    [20, 40],
    [70, 80],
]));
