<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Setting::create([
            'meta_title' => 'أريموسوفت | Arimosoft - تصميم مواقع ودورات برمجة',
            'og_title' => 'أريموسوفت | Arimosoft - تصميم مواقع ودورات برمجة',
            'meta_description' => 'انضم إلى أريموسوفت لتتعلم البرمجة أو تطور مشروعك بخدماتنا الاحترافية في تصميم المواقع والتسويق الإلكتروني.',
            'og_description' => 'انضم إلى أريموسوفت لتتعلم البرمجة أو تطور مشروعك بخدماتنا الاحترافية في تصميم المواقع والتسويق الإلكتروني.',
            'meta_keywords' => 'أريموسوفت, تصميم مواقع, برمجة, تطوير ويب, كورسات برمجة, full stack, تسويق الكتروني, arimosoft',
            'logo' => null,
            'favicon' => null,
            'facebook' => 'https://www.facebook.com/arimosoft',
            'twitter' => 'https://twitter.com/arimosoft',
            'instagram' => 'https://www.instagram.com/arimosoft',
            'linkedin' => 'https://www.linkedin.com/company/arimosoft',
            'youtube' => 'https://www.youtube.com/@arimosoft',
            'phone' => '+201012345678',
            'email' => 'info@arimosoft.com',
            'status' => 1,
        ]);
    }
}
