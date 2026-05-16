<?php

use App\Models\User;
use App\Models\Post;
use Illuminate\Support\Facades\Hash;

// Create two users
$userA = User::firstOrCreate(
    ['email' => 'userA@example.com'],
    ['name' => 'User A', 'password' => Hash::make('password')]
);

$userB = User::firstOrCreate(
    ['email' => 'userB@example.com'],
    ['name' => 'User B', 'password' => Hash::make('password')]
);

// User A posts
$post = Post::create([
    'user_id' => $userA->id,
    'title' => 'Test Post by User A',
    'body' => 'This is a test post content.',
    'type' => 'Problem',
    'status' => 'active'
]);

echo "Post created with ID: " . $post->id . "\n";

// Query as if we are the controller
$allPosts = Post::latest()->get();

echo "Total Posts found: " . $allPosts->count() . "\n";

$found = false;
foreach ($allPosts as $p) {
    if ($p->id == $post->id) {
        $found = true;
        break;
    }
}

if ($found) {
    echo "SUCCESS: Post is visible in the query.\n";
} else {
    echo "FAILURE: Post is NOT visible in the query.\n";
}

// Clean up
$post->delete();
// $userA->delete();
// $userB->delete();
