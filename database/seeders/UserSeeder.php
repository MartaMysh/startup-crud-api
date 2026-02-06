<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\UserEmail;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::factory(10)->create()->each(function ($user) {
            UserEmail::factory(rand(1,3))->create([
                'user_id' => $user->id
            ]);
        });
    }
}
