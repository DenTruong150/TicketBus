<?php

namespace Database\Seeders;

// Thêm dòng này để import lớp NewsSeeder
use Database\Seeders\NewsSeeder;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            ChuyenXeSeeder::class,
            NewsSeeder::class, // Thêm dòng này
        ]);
    }
}
