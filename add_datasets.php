<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$user = App\Models\User::where('role', 'admin')->first() ?? App\Models\User::first();

if (!$user) {
    echo "No user found to assign datasets to." . PHP_EOL;
    exit;
}

$newDatasets = [
    [
        'title' => 'Pakistan E-commerce Trends 2024',
        'description' => 'A comprehensive analysis of e-commerce behavior, popular categories, and regional sales trends across Pakistan in 2024.',
        'category' => 'Data Science / Business',
        'file_path' => '/storage/dummy/pak_ecommerce_trends_2024.csv',
    ],
    [
        'title' => 'Karachi Stock Exchange Daily Indices (2020-2023)',
        'description' => 'Historical daily closing prices and growth metrics for the KSE-100 index and other major sectors over the last 3 years.',
        'category' => 'Finance / Economics',
        'file_path' => '/storage/dummy/kse_indices_2020_2023.csv',
    ],
    [
        'title' => 'Urdu Hand-written Digit Recognition Dataset',
        'description' => 'A computer vision dataset containing thousands of scanned Urdu hand-written digits for OCR and neural network training.',
        'category' => 'Computer Vision / AI',
        'file_path' => '/storage/dummy/urdu_handwritten_digits.json',
    ],
    [
        'title' => 'National University Ranking Metrics 2024',
        'description' => 'Aggregated data showing university performance across research output, student satisfaction, and faculty quality in Pakistan.',
        'category' => 'Education',
        'file_path' => '/storage/datasets/1771044194_world_university_survey_dataset.csv',
    ]
];

foreach ($newDatasets as $data) {
    App\Models\Dataset::create(array_merge($data, [
        'user_id' => $user->id,
        'status' => 'approved'
    ]));
    echo "Added dataset: {$data['title']}" . PHP_EOL;
}
