<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$files = scandir('storage/app/public/ads');
$imageFiles = array_values(array_filter($files, function($f) {
    return !in_array($f, ['.', '..', '.gitignore']);
}));

echo "Found files on disk: " . count($imageFiles) . PHP_EOL;
foreach($imageFiles as $f) echo "- $f" . PHP_EOL;

$ads = App\Models\Advertisement::all();
echo "Found ads in DB: " . count($ads) . PHP_EOL;

foreach ($ads as $index => $ad) {
    if (isset($imageFiles[$index])) {
        $newPath = 'storage/ads/' . $imageFiles[$index];
        $ad->image_path = $newPath;
        $ad->save();
        echo "Updated Ad ID {$ad->id} ('{$ad->title}') to use file {$imageFiles[$index]}" . PHP_EOL;
    }
}
