<?php

declare(strict_types=1);

function teamScores(array $scores): array
{
    return collect($scores)
        ->whereStrict('valid', true)
        ->groupBy('team')
        ->map(fn ($group) => $group->sum('points'))
        ->sortKeys()
        ->all();
}


[
    ['team' => 'B', 'valid' => true, 'points' => 3],
    ['team' => 'A', 'valid' => true, 'points' => 7],
    ['team' => 'B', 'valid' => true, 'points' => 4],
]
