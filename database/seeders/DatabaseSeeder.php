<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::factory()->create([
            'name' => 'Test Student',
            'email' => 'student@example.com',
            'github_username' => 'test_student',
            'role' => 'student',
        ]);

        User::factory()->create([
            'name' => 'Test Mentor',
            'email' => 'mentor@example.com',
            'github_username' => 'test_mentor',
            'role' => 'mentor',
        ]);
    }
}