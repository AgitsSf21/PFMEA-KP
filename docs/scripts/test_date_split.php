<?php

$samples = [
    'Miqdad Aji Pangestu / 2026-10-15',
    'Budi Santoso / 2026-10-20',
    'Rian Firmansyah / 25/10/2026',
    'Dewi Anggraini / 2026.11.01',
    'Agung Budiyanto',
    'Miqdad Aji Pangestu / ',
];

foreach ($samples as $s) {
    $resp = $s;
    $targetDate = '';
    if (preg_match('/\b(\d{4}[-\/\.]\d{1,2}[-\/\.]\d{1,2}|\d{1,2}[-\/\.]\d{1,2}[-\/\.]\d{4})\b/', $resp, $m)) {
        $dateStr = $m[1];
        $cleanDate = str_replace(['/', '.'], '-', $dateStr);
        $time = strtotime($cleanDate);
        if ($time !== false) {
            $targetDate = date('Y-m-d', $time);
            $resp = trim(preg_replace('/[\/\-\|]?\s*' . preg_quote($dateStr, '/') . '/', '', $resp));
            $resp = trim($resp, " \t\n\r\0\x0B/-|");
        }
    }
    // Also clean trailing slash if no date
    $resp = trim($resp, " \t\n\r\0\x0B/-|");
    echo "Raw: $s => Resp: [$resp] | Date: [$targetDate]\n";
}
