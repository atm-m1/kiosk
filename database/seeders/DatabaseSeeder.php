<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Bid;
use App\Models\JobVacancy;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Faros',
            'email' => 'faros@email.com',
            'password' => bcrypt('password'),
        ]);
        
        $this->call([
            SegmentSeeder::class,
        ]);

        User::factory(10)->create();
        Bid::factory(15)->create();
        JobVacancy::factory(12)->create();

    }
}
