<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Call SettingSeeder first
        $this->call([
            SettingSeeder::class,
        ]);

        // Create Admin User
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@absensi.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'nip_nis' => 'ADM001',
            'phone' => '081234567890',
            'address' => 'Jl. Admin No. 1',
            'is_active' => true,
        ]);

        // Create Sample Guru
        User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@absensi.com',
            'password' => bcrypt('password'),
            'role' => 'guru',
            'nip_nis' => 'GRU001',
            'phone' => '081234567891',
            'address' => 'Jl. Guru No. 1',
            'is_active' => true,
        ]);

        // Create Sample Karyawan
        User::create([
            'name' => 'Siti Nurhaliza',
            'email' => 'siti@absensi.com',
            'password' => bcrypt('password'),
            'role' => 'karyawan',
            'nip_nis' => 'KRY001',
            'phone' => '081234567892',
            'address' => 'Jl. Karyawan No. 1',
            'is_active' => true,
        ]);

        // Create Sample Siswa
        User::create([
            'name' => 'Aminu Bil Huda',
            'email' => 'aminu@absensi.com',
            'password' => bcrypt('password'),
            'role' => 'siswa',
            'nip_nis' => 'SIS001',
            'phone' => '081234567893',
            'address' => 'Jl. Siswa No. 1',
            'is_active' => true,
        ]);

        // Create Sample Locations
        \DB::table('locations')->insert([
            [
                'name' => 'Kantor Pusat',
                'latitude' => -6.200000,
                'longitude' => 106.816666,
                'radius' => 60,
                'address' => 'Jl. Sudirman No. 1, Jakarta',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Sekolah',
                'latitude' => -6.175110,
                'longitude' => 106.865036,
                'radius' => 60,
                'address' => 'Jl. Pendidikan No. 10, Jakarta',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
