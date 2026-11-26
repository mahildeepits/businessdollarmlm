<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$user = \App\Models\User::where('is_paid', 1)->whereHas('unifiedTransactions', function($q) {
    $q->where('category', 'like', 'Level %');
})->first();

if ($user) {
    echo json_encode([
        'user_id' => $user->id,
        'today_tx_sum' => $user->today_team_commission,
        'dynamic_daily' => $user->getCurrentMonthDailyLevelROI(),
        'wallet_team' => $user->walletIncomesByKey('teamCommission')
    ]);
} else {
    echo "No user found";
}
