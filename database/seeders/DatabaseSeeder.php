<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        for($i = 0 ; $i < 50 ; $i++){
            \DB::table('categories')->insert([]);
            Category::create([
                'name' => 'Category ' .($i + 1),
                'user_id' => 1 //User::inRandomOrder()->first()->id,
            ]);
        }
    }
}
