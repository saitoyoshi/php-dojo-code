<?php

declare(strict_types=1);

function mergeSlots(array $slots): array
{
    sort($slots);
    $result = [];
    foreach ($slots as [$start, $end]) {
        $i = array_key_last($result);
        if ($i === null || $start > $result[$i][1]) {
            $result[] = [$start, $end];
        } else {
            $result[$i][1] = max($result[$i][1], $end);
        }
    }
    return $result;
}

var_dump(mergeSlots([
    [30, 50],
    [0, 20],
    [20, 40],
    [70, 80],
]));
