<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

foreach (App\Models\Advertisement::all() as $ad) {
    echo "ID: " . $ad->id . " | Title: " . $ad->title . " | Raw: '" . $ad->getAttributes()['image_path'] . "' | Accessor: " . $ad->image_path . PHP_EOL;
}
