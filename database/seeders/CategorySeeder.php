<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder {

    public function run(): void{
        $categories = [
            [
                'category_name' => 'Web Development',
                'slug' => Str::slug('Web Development'),
                'category_description' => 'All topics related to frontend and backend web development.'
            ],
            [
                'category_name' => 'UI/UX Design',
                'slug' => Str::slug('UI/UX Design'),
                'category_description' => 'User interface and user experience design principles and resources.'
            ],
            [
                'category_name' => 'Mobile App Development',
                'slug' => Str::slug('Mobile App Development'),
                'category_description' => 'Android and iOS mobile application development tutorials and guides.'
            ],
            [
                'category_name' => 'Programming',
                'slug' => Str::slug('Programming'),
                'category_description' => 'General programming concepts, tips, and best practices.'
            ],
            [
                'category_name' => 'Technology News',
                'slug' => Str::slug('Technology News'),
                'category_description' => 'Latest updates and trends in the technology industry.'
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
