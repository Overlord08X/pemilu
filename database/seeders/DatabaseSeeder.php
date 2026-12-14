<?php

namespace Database\Seeders;

use App\Models\ElectionSetting;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'superadmin@pemilu.tech'],
            ['name' => 'Super Admin', 'password' => 'password', 'role' => User::ROLE_SUPERADMIN]
        );

        User::firstOrCreate(
            ['email' => 'admin@pemilu.tech'],
            ['name' => 'Admin PPI Sakarya', 'password' => 'password', 'role' => User::ROLE_ADMIN]
        );

        SiteSetting::currentFresh();

        ElectionSetting::firstOrCreate(
            ['election_title' => 'Pemilihan Ketua PPI Sakarya'],
            [
                'description' => 'Pemilihan daring. Gunakan hak pilih Anda dengan bijak.',
                'start_time' => now()->startOfDay(),
                'end_time' => now()->endOfDay(),
                'is_active' => true,
                'show_live_results' => true,
            ]
        );

        if ($this->command) {
            $this->command->newLine();
            $this->command->info('Akun staf: superadmin@pemilu.tech / password, admin@pemilu.tech / password');
            $this->command->info('Tambahkan kandidat dan impor pemilih melalui panel admin.');
        }
    }
}
