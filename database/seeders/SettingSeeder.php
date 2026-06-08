<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            ['key' => 'contact_phone', 'value' => '17508', 'type' => 'string', 'group' => 'contact'],
            ['key' => 'contact_hotline', 'value' => '17508', 'type' => 'string', 'group' => 'contact'],
            ['key' => 'whatsapp_number', 'value' => '+20 10 05003993', 'type' => 'string', 'group' => 'contact'],
            ['key' => 'contact_location', 'value' => 'سوق السيارات – المعادي، الأوتوستراد بجوار بنك مصر', 'type' => 'string', 'group' => 'contact'], // legacy fallback
            ['key' => 'contact_location_ar', 'value' => 'سوق السيارات – المعادي، الأوتوستراد بجوار بنك مصر', 'type' => 'string', 'group' => 'contact'],
            ['key' => 'contact_location_en', 'value' => 'Car Market – Maadi, Autostrad beside Banque Misr', 'type' => 'string', 'group' => 'contact'],
            ['key' => 'contact_email', 'value' => 'info@souqelsyarat.test', 'type' => 'string', 'group' => 'contact'],
            ['key' => 'whatsapp_number', 'value' => '+971-000-0000', 'type' => 'string', 'group' => 'contact'],
            ['key' => 'default_locale', 'value' => 'ar', 'type' => 'string', 'group' => 'localization'],
            ['key' => 'show_whatsapp_button', 'value' => '1', 'type' => 'boolean', 'group' => 'feature'],
        ];

        foreach ($defaults as $row) {
            \App\Models\Setting::set($row['key'], $row['value'], $row['type'], $row['group']);
        }
    }
}
