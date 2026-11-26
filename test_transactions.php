<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$user = \App\Models\User::where('is_paid', 1)->whereHas('unifiedTransactions', function($q) {
    $q->where('category', 'like', 'Level %');
})->first();

if ($user) {
    $allTrans = $user->unifiedTransactions()
        ->whereIn('status', ['Completed', 'success'])
        ->get();
        
    $teamCommission = $allTrans->filter(fn($t) => str_contains($t->category, 'Level') || $t->category === 'Team Profit Income')->sum('amount');
    
    echo json_encode([
        'user_id' => $user->id,
        'teamCommission' => $teamCommission,
        'transactions' => $allTrans->filter(fn($t) => str_contains($t->category, 'Level') || $t->category === 'Team Profit Income')->pluck('category', 'id')
    ]);
}
