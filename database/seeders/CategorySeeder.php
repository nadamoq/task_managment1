<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $categories=[
            'work',
            'business',
            'hoppy',
            'learn',
            'fitness',
            'entertainment',
            'mentality',
            'develop'
        ];
        foreach($categories as $category)
        Category::create(['name'=>$category]);
    }
}
