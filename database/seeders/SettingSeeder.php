<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            [
                'key' => 'title',
                'label' => 'Site Title',
                'value' => 'Laravel Store'
            ],
            [
                'key' => 'description',
                'label' => 'Site Description',
                'value' => 'Laravel Store - Your one-stop shop for all your needs'
            ],
            [
                'key' => 'email',
                'label' => 'Contact Email',
                'value' => 'contact@example.com'
            ],
            [
                'key' => 'phone',
                'label' => 'Contact Phone',
                'value' => '+1234567890'
            ],
            [
                'key' => 'address',
                'label' => 'Address',
                'value' => '123 Main St, City, Country'
            ],
            [
                'key' => 'footer_text',
                'label' => 'Footer Text',
                'value' => '© 2025 Laravel Store. All rights reserved.'
            ]
        ];

        foreach ($settings as $setting) {
            \App\Models\Setting::create($setting);
        }
    }
}
