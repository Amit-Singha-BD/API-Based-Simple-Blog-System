<?php

namespace Database\Seeders;

use App\Models\Contact;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder {
    use WithoutModelEvents;

    public function run(): void{
        $this->call([
            UserSeeder::class,
            CategorySeeder::class,
            SettingSeeder::class,
        ]);

        Post::factory()->count(20)->create();
        Contact::factory()->count(10)->create();
    }
}
