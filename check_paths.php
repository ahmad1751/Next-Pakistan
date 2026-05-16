<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$ad = App\Models\Advertisement::where('title', 'like', '%Lahore%')->first();
if ($ad) {
    echo "Raw: " . $ad->getAttributes()['image_path'] . PHP_EOL;
    echo "Accessor: " . $ad->image_path . PHP_EOL;
} else {
    echo "Ad not found" . PHP_EOL;
}
