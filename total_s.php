<?php

declare(strict_types=1);

/**
 * 支払い済みの注文の合計金額を返す
 *
 * @param array $orders 注文一覧
 * @return int 合計金額（円）
 */
function totalSales(array $orders): int
{
    $total = 0;
    foreach ($orders as $order) {
        if ($order['status'] === 'paid') {
            $total += ($order['price'] * $order['qty']);
        }
    }
    return $total;
}
$input = [
    ['price' => 1200, 'qty' => 2, 'status' => 'paid'],
    ['price' => 800, 'qty' => 1, 'status' => 'pending'],
    ['price' => 500, 'qty' => 1, 'status' => 'paid'],
];
var_dump(totalSales($input));
