<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Profile;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Tạo 5 categories, mỗi category có 10 products
        \App\Models\Category::factory()
            ->count(5)
            ->hasProducts(10)
            ->create();

        // (Tuỳ chọn) Tạo user test để đăng nhập
        \App\Models\User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        $this->call(StudentCourseSeeder::class);

        User::factory()->count(5)->create()->each(function ($user) {
            $user->profile()->create([
                'address' => fake()->address(),
                'phone' => fake()->phoneNumber(),
            ]);
        });
    }
}
