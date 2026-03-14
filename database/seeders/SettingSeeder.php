<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingSeeder extends Seeder {

    public function run(): void{
        Setting::create([
            'site_name'        => 'My Awesome Blog',
            'tag_line'         => 'Sharing Knowledge & Ideas',
            'site_description' => 'This is a modern blog platform built with Laravel, featuring dynamic content management and clean UI design.',
            'logo'             => 'default-logo.png',
            'favicon'          => 'default-favicon.ico',
            'facebook_url'     => 'https://facebook.com/yourpage',
            'twitter_url'      => 'https://twitter.com/yourprofile',
            'instagram_url'    => 'https://instagram.com/yourprofile',
            'linkedin_url'     => 'https://linkedin.com/in/yourprofile',
        ]);
    }
}
