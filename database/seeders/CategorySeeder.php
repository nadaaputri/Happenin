<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['Bisnis', '💼', 'orange'], 
            ['Hiburan', '🎭', 'teal'],
            ['Sosial', '🥂', 'blue'],
            ['Edukasi', '🎓', 'cyan'],
            ['Olahraga', '🏃‍♂️', 'indigo'],
            ['Amal', '❤️', 'pink'],
        ];

        foreach ($categories as $category) {
            Category::create([
                'nama'  => $category[0],
                'slug'  => Str::slug($category[0]),
                'ikon'  => $category[1],
                'warna' => $category[2],
            ]);
        }
    }
}
