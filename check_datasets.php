<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

foreach (App\Models\Dataset::all() as $d) {
    echo "ID: " . $d->id . " | Title: " . $d->title . " | Path: '" . $d->file_path . "'" . PHP_EOL;
}
