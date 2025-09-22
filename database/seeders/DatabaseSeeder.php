<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user
        User::firstOrCreate(
            ['email' => 'admin@wealth-academy.com'],
            [
                'name' => 'مدير الموقع',
                'password' => Hash::make('admin123'),
                'email_verified_at' => now(),
            ]
        );

        // Create default settings
        $defaultSettings = [
            'free_gift_link' => 'https://drive.google.com/file/d/example/view',
            'book_purchase_link' => 'https://pay.example.com/buy-book',
            'book_original_price' => '19.99',
            'book_sale_price' => '9.99',
            'site_title' => 'أكاديمية الثراء - خطوتك الأولى نحو الربح من انستجرام',
            'site_description' => 'احصل على خارطة الطريق المجانية لتحويل حسابك على انستجرام إلى مصدر دخل حقيقي',
            'instagram_url' => 'https://instagram.com/wealth_academy',
            'facebook_url' => 'https://facebook.com/wealth_academy',
            'email_from_name' => 'أكاديمية الثراء',
            'email_from_address' => 'noreply@wealth-academy.com',
            'analytics_code' => '', // Google Analytics
            'pixel_code' => '', // Facebook Pixel
        ];

        foreach ($defaultSettings as $key => $value) {
            Setting::firstOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }
    }
}
