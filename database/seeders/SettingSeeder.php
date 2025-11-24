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
                'key' => 'check_in_start_time',
                'value' => '06:00',
                'type' => 'time',
                'description' => 'Waktu mulai check-in'
            ],
            [
                'key' => 'check_in_end_time',
                'value' => '09:00',
                'type' => 'time',
                'description' => 'Waktu akhir check-in'
            ],
            [
                'key' => 'check_out_start_time',
                'value' => '14:00',
                'type' => 'time',
                'description' => 'Waktu mulai check-out'
            ],
            [
                'key' => 'check_out_end_time',
                'value' => '17:00',
                'type' => 'time',
                'description' => 'Waktu akhir check-out'
            ],
            [
                'key' => 'default_location_radius',
                'value' => '60',
                'type' => 'integer',
                'description' => 'Radius default lokasi dalam meter'
            ],
        ];

        foreach ($settings as $setting) {
            \DB::table('settings')->insert($setting);
        }
    }
}
