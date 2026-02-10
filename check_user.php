<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$users = \App\Models\User::where('name', 'LIKE', '%ali%')->get(['id', 'name', 'email', 'role']);
echo "Found " . $users->count() . " users:\n";
foreach($users as $user) {
    echo "- {$user->name} ({$user->email}) [{$user->role}]\n";
}
