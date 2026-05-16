<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;

class BackfillUserPoints extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'users:calculate-points';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Backfill points for all users based on their existing posts, comments, and likes';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting calculation of user points...');

        $users = User::withCount(['posts', 'comments', 'likes'])->get();

        $bar = $this->output->createProgressBar(count($users));

        $bar->start();

        foreach ($users as $user) {
            $points = 0;
            $points += $user->posts_count * 10;
            $points += $user->comments_count * 5;
            $points += $user->likes_count * 2;

            $user->points = $points;
            $user->save();

            $bar->advance();
        }

        $bar->finish();

        $this->newLine();
        $this->info('Successfully calculated points for all users!');
    }
}
