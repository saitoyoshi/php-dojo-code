<?php

declare(strict_types=1);

function stockBySku(array $logs): array
{
    $exsistSkus = [];
    $result = [];
    foreach ($logs as $log) {
        $sku = $log['sku'];
        if (!in_array($sku, $exsistSkus)) {
            $exsistSkus[] = $sku;
            $result[$sku] = $log['delta'];
        } else {
            $result[$sku] += $log['delta'];
        }
    }
    $result = array_filter($result,static fn(int $n):bool => $n !== 0);
    ksort($result, SORT_STRING);
    return $result;
}
var_dump(stockBySku( [
    ['sku' => 'Z', 'delta' => 2],
    ['sku' => 'Z', 'delta' => -2],
]));
