<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Post;
use App\Models\User;

class PostSeeder extends Seeder
{
    public function run()
    {
        // Get all users
        $users = User::all();

        foreach ($users as $user) {
    
            for ($i = 1; $i <= 3; $i++) {
                Post::create([
                    'user_id' => $user->id,
                    'title' => "Sample Post {$i} by {$user->name}",
                    'content' => "<p>This is a sample content for post {$i} by {$user->name}.</p>",
                ]);
            }
        }
    }
}
