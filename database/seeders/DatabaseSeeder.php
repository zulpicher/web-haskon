<?php

namespace Database\Seeders;

use App\Models\Group;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed data awal PT HASKON CITRA PERDANA (Idempotent - aman dijalankan berulang kali).
     */
    public function run(): void
    {
        // 1. Seed Group / Divisi Inti Perusahaan
        // Catatan: Nama 'Finance' wajib dipertahankan karena digunakan oleh User::isFinance()
        $groupsData = [
            'Finance' => 'Divisi keuangan, akuntansi, dan pengelolaan Buku Kas perusahaan.',
            'IT & Sistem' => 'Divisi dukungan teknis, jaringan, perangkat, dan sistem internal.',
            'Operasional Lapangan' => 'Tim proyek, teknisi, dan operasional lapangan.',
            'Administrasi & Umum' => 'Divisi administrasi perkantoran dan operasional umum.',
        ];

        $groups = [];
        foreach ($groupsData as $name => $description) {
            $groups[$name] = Group::firstOrCreate(
                ['name' => $name],
                ['description' => $description]
            );
        }

        // 2. Seed Akun Administrator Utama
        $defaultPassword = Hash::make('password');

        $admin = User::firstOrNew(['email' => 'admin@haskon.co.id']);
        if (! $admin->exists) {
            $admin->name = 'Admin HASKON';
            $admin->password = $defaultPassword;
        }
        $admin->forceFill([
            'role' => 'admin',
            'email_verified_at' => $admin->email_verified_at ?? now(),
        ])->save();

        // 3. Seed Akun Staf per Divisi (untuk kebutuhan operasional awal & pengujian hak akses)
        $staffAccounts = [
            [
                'name' => 'Staf Finance',
                'email' => 'finance@haskon.co.id',
                'group' => 'Finance',
            ],
            [
                'name' => 'Staf IT',
                'email' => 'it@haskon.co.id',
                'group' => 'IT & Sistem',
            ],
            [
                'name' => 'Staf Lapangan',
                'email' => 'lapangan@haskon.co.id',
                'group' => 'Operasional Lapangan',
            ],
        ];

        foreach ($staffAccounts as $account) {
            $staff = User::firstOrNew(['email' => $account['email']]);
            if (! $staff->exists) {
                $staff->name = $account['name'];
                $staff->password = $defaultPassword;
            }
            $staff->forceFill([
                'role' => 'user',
                'email_verified_at' => $staff->email_verified_at ?? now(),
            ])->save();

            // Masukkan user ke group divisinya tanpa menghapus keanggotaan group lain yang sudah ada
            $groups[$account['group']]->users()->syncWithoutDetaching([$staff->id]);
        }
    }
}