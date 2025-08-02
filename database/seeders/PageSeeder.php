<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pages = [
            [
                'id' => 1,
                'title' => 'Home',
                'slug' => 'home',
                'content' => 'Welcome to our store',
                'status' => 1
            ],
            [
                'id' => 2,
                'title' => 'Contact',
                'slug' => 'contact',
                'content' => 'Contact us page',
                'status' => 1
            ],
            [
                'id' => 3,
                'title' => 'About',
                'slug' => 'about',
                'content' => 'About us page',
                'status' => 1
            ]
        ];

        foreach ($pages as $page) {
            \App\Models\Page::create($page);
        }
    }
}
