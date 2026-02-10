<?php

// Quick script to approve all pending advertisements
require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Advertisement;

echo "Checking for pending advertisements...\n\n";

$pendingAds = Advertisement::where('status', 'pending')->get();

if ($pendingAds->isEmpty()) {
    echo "No pending advertisements found.\n";
    exit(0);
}

echo "Found {$pendingAds->count()} pending ad(s):\n\n";

foreach ($pendingAds as $ad) {
    echo "ID: {$ad->id}\n";
    echo "Title: {$ad->title}\n";
    echo "Category: {$ad->category}\n";
    echo "Status: {$ad->status} -> approved\n";
    echo "---\n";
    
    $ad->update(['status' => 'approved']);
}

echo "\nAll pending ads have been approved!\n";
echo "They will now appear on student and teacher dashboards.\n";
