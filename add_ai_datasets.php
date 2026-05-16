<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$user = App\Models\User::where('role', 'admin')->first() ?? App\Models\User::first();

if (!$user) {
    echo "No user found." . PHP_EOL;
    exit;
}

$aiDatasets = [
    [
        'title' => 'Roman Urdu Social Media Sentiment Dataset (v2)',
        'description' => 'A large-scale dataset for sentiment analysis containing 10,000+ Roman Urdu comments web-scraped from social media, annotated for positive, negative, and neutral sentiment.',
        'category' => 'Natural Language Processing (NLP)',
        'file_path' => '/storage/dummy/roman_urdu_sentiment_large.jsonl',
    ],
    [
        'title' => 'Pakistan Software Engineering Salary & Skills Report',
        'description' => 'Detailed anonymous survey data from 2024 covering technologies, years of experience, remote work status, and salary ranges within the Pakistani tech industry.',
        'category' => 'Data Science / Software Engineering',
        'file_path' => '/storage/dummy/pak_software_salary_survey_v2.csv',
    ],
    [
        'title' => 'Pakistan Tech News Headlines & Categories (2018-2024)',
        'description' => 'Aggregated tech news headlines from major Pakistani publications, categorized into Funding, Infrastructure, Policy, and Education for classification tasks.',
        'category' => 'Data Science / NLP',
        'file_path' => '/storage/dummy/pak_tech_news_headlines.csv',
    ]
];

foreach ($aiDatasets as $data) {
    App\Models\Dataset::create(array_merge($data, [
        'user_id' => $user->id,
        'status' => 'approved'
    ]));
    echo "Added AI dataset: {$data['title']}" . PHP_EOL;
}
