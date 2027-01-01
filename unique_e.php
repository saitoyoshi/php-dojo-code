<?php

declare(strict_types=1);

function uniqueEmails(array $emails): array
{
    $result = [];
    // ここに処理を実装してください
    foreach ($emails as $email) {
        $sanitized = trim($email ?? '');
        if ($sanitized !== '') {
            $sanitized = strtolower($sanitized);
            $result[] = $sanitized;
        }
    }
    return array_unique($result);

}
var_dump(uniqueEmails([
    null,
    ' ',
    '0',
    ' X ',
]));
