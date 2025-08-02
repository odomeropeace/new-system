<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class HomepageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $homepage = [
            [
                'key' => 'story_title',
                'label' => 'Story Title',
                'value' => 'Our Story'
            ],
            [
                'key' => 'story_description',
                'label' => 'Story Description',
                'value' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.'
            ],
            [
                'key' => 'banner_title',
                'label' => 'Banner Title',
                'value' => 'Welcome to Our Store'
            ],
            [
                'key' => 'banner_description',
                'label' => 'Banner Description',
                'value' => 'Find the best products at the best prices.'
            ]
        ];

        foreach ($homepage as $item) {
            \App\Models\Homepage::create($item);
        }
    }
}
