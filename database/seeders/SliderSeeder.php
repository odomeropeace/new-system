<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SliderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $sliders = [
            [
                'title' => 'Welcome to Our Store',
                'description' => 'Find the best products at the best prices',
                'image' => '333296.jpg',
                'link' => '#',
                'status' => 1
            ],
            [
                'title' => 'New Arrivals',
                'description' => 'Check out our latest products',
                'image' => '372045.jpg',
                'link' => '#',
                'status' => 1
            ],
            [
                'title' => 'Special Offers',
                'description' => 'Limited time offers on selected items',
                'image' => '633089.jpg',
                'link' => '#',
                'status' => 1
            ]
        ];

        foreach ($sliders as $slider) {
            \App\Models\Slider::create($slider);
        }
    }
}
