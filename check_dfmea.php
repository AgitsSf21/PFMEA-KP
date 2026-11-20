<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

$usernames = [
    'admin',
    'creator',
    'creator_dfmea',
    'creator_pfmea',
    'creator_qcpc',
    'reviewer1',
    'approver1',
    'approver2',
    'approver3',
    'approver4',
    'approver5',
    'approver6'
];

echo "=== FIXING PASSWORDS (MUTATOR SAFE: PLAIN TEXT 'password') ===" . PHP_EOL;
foreach ($usernames as $name) {
    $u = User::where('username', $name)->first();
    if ($u) {
        $u->password = 'password'; // Mutator setPasswordAttribute automatically calls bcrypt()
        $u->save();
    }
}

echo PHP_EOL . "=== RUNNING CHECK_DFMEA VERIFICATION ===" . PHP_EOL;
$users = User::whereIn('username', $usernames)->get();

foreach ($users as $u) {
    echo "--- " . $u->username . " ({$u->name}) ---" . PHP_EOL;
    echo "Password hash: " . substr($u->password, 0, 25) . "..." . PHP_EOL;
    $testPasswords = ['password', '12345678', 'creator', 'admin'];
    foreach ($testPasswords as $p) {
        if (Hash::check($p, $u->password)) {
            echo "   [MATCH] Password cocok dengan: '{$p}'" . PHP_EOL;
        }
    }
}
