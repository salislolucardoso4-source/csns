<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $defaults = [
            ['key' => 'company_name', 'value' => 'NusaTech Solutions', 'group' => 'general'],
            ['key' => 'company_tagline', 'value' => 'End-to-End Enterprise IT Partner', 'group' => 'general'],
            ['key' => 'company_logo', 'value' => null, 'group' => 'general'],
            ['key' => 'contact_email', 'value' => 'sales@company-it.test', 'group' => 'contact'],
            ['key' => 'contact_phone', 'value' => '+62 21 5550 1234', 'group' => 'contact'],
            ['key' => 'whatsapp_number', 'value' => '6281200000001', 'group' => 'contact'],
            ['key' => 'office_address', 'value' => 'Jl. Jend. Sudirman Kav. 52-53, Jakarta Selatan', 'group' => 'contact'],
            ['key' => 'seo_meta_title', 'value' => 'NusaTech — Software Development, Network Engineering & IT Supplies', 'group' => 'seo'],
            ['key' => 'seo_meta_description', 'value' => 'Perusahaan IT penyedia jasa pembuatan aplikasi custom, instalasi jaringan MikroTik/Cisco, pengadaan hardware resmi, aplikasi siap pakai, dan IT Consultant.', 'group' => 'seo'],
        ];

        foreach ($defaults as &$row) {
            $row['created_at'] = $now;
            $row['updated_at'] = $now;
        }

        DB::table('settings')->upsert($defaults, ['key'], ['value', 'group', 'updated_at']);
    }
}
