<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Podcast;
use App\Models\Episode;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
       
        User::factory()->create([
            'first_name' => 'Admin',
            'last_name' => 'Principal',
            'email' => 'admin@test.com',
            'role' => 'admin'
        ]);

       
        $animateurs = User::factory()->count(3)->create([
            'role' => 'animateur'
        ]);

       
        User::factory()->count(5)->create();

        
        foreach ($animateurs as $animateur) {
            $podcasts = Podcast::factory()->count(2)->create([
                'user_id' => $animateur->id
            ]);

           
            foreach ($podcasts as $podcast) {
                Episode::factory()->count(3)->create([
                    'podcast_id' => $podcast->id
                ]);
            }
        }
    }
}