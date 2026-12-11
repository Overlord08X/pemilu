<?php

namespace Database\Seeders;

use App\Models\Candidate;
use App\Models\ElectionSetting;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'superadmin@kantor.test'],
            ['name' => 'Super Admin', 'password' => 'password', 'role' => User::ROLE_SUPERADMIN]
        );

        User::firstOrCreate(
            ['email' => 'admin@kantor.test'],
            ['name' => 'Admin Kantor', 'password' => 'password', 'role' => User::ROLE_ADMIN]
        );

        $election = ElectionSetting::firstOrCreate(
            ['election_title' => 'Pemilihan Ketua dan Wakil Ketua'],
            [
                'description' => 'Pemilihan daring satu hari untuk seluruh karyawan. Gunakan hak pilih Anda dengan bijak.',
                'start_time' => now()->startOfDay(),
                'end_time' => now()->endOfDay(),
                'is_active' => true,
                'show_live_results' => true,
            ]
        );

        $candidates = [
            [
                'candidate_number' => 1,
                'name' => 'Andi Pratama',
                'vice_name' => 'Siti Rahmawati',
                'vision' => 'Mewujudkan perusahaan yang transparan, inklusif, dan responsif terhadap aspirasi seluruh karyawan.',
                'mission' => "1. Membuka kanal aspirasi digital.\n2. Meningkatkan transparansi laporan keuangan.\n3. Mengadakan program pelatihan rutin.",
            ],
            [
                'candidate_number' => 2,
                'name' => 'Budi Santoso',
                'vice_name' => 'Dewi Lestari',
                'vision' => 'Perusahaan yang kolaboratif dan berdaya saing melalui penguatan solidaritas antarkaryawan.',
                'mission' => "1. Memperkuat komunikasi lintas divisi.\n2. Menyediakan program pengembangan kompetensi.\n3. Mengembangkan kemitraan eksternal.",
            ],
            [
                'candidate_number' => 3,
                'name' => 'Citra Kirana',
                'vice_name' => 'Rizky Hidayat',
                'vision' => 'Membangun perusahaan yang adaptif terhadap teknologi dan berorientasi pada pelayanan karyawan.',
                'mission' => "1. Digitalisasi seluruh layanan administrasi.\n2. Meningkatkan kesejahteraan karyawan.\n3. Menggelar forum terbuka setiap bulan.",
            ],
        ];

        foreach ($candidates as $data) {
            Candidate::firstOrCreate(
                ['election_id' => $election->id, 'candidate_number' => $data['candidate_number']],
                $data
            );
        }

        $voters = [
            ['name' => 'Ahmad Fauzi', 'identifier' => 'KRY001'],
            ['name' => 'Bella Anjani', 'identifier' => 'KRY002'],
            ['name' => 'Chandra Wijaya', 'identifier' => 'KRY003'],
            ['name' => 'Dinda Permata', 'identifier' => 'KRY004'],
            ['name' => 'Eko Nugroho', 'identifier' => 'KRY005'],
            ['name' => 'Fitri Handayani', 'identifier' => 'KRY006'],
            ['name' => 'Gilang Ramadhan', 'identifier' => 'KRY007'],
            ['name' => 'Hana Safitri', 'identifier' => 'KRY008'],
            ['name' => 'Indra Kusuma', 'identifier' => 'KRY009'],
            ['name' => 'Julia Rahayu', 'identifier' => 'KRY010'],
        ];

        $rows = [];

        foreach ($voters as $data) {
            $voter = User::firstOrCreate(
                ['identifier' => $data['identifier']],
                [
                    'name' => $data['name'],
                    'role' => User::ROLE_USER,
                    'token' => User::generateToken(),
                ]
            );

            $rows[] = [$voter->name, $voter->identifier, $voter->token];
        }

        if ($this->command) {
            $this->command->newLine();
            $this->command->info('Akun staf: superadmin@kantor.test / password, admin@kantor.test / password');
            $this->command->info('Token pemilih untuk pengujian:');
            $this->command->table(['Nama', 'Identifier', 'Token'], $rows);
        }
    }
}
