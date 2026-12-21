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
     * Seed data fondasi sistem PT HASKON CITRA PERDANA.
     */
    public function run(): void
    {
        // 1. Migrasi otomatis jika masih ada group lama bernama 'Finance', atau buat 'Accountant' kosong
        $legacyFinance = Group::where('name', 'Finance')->first();
        $accountantExists = Group::where('name', Group::ACCOUNTANT)->exists();

        if ($legacyFinance && ! $accountantExists) {
            $legacyFinance->update([
                'name' => Group::ACCOUNTANT,
                'description' => 'Cash flow recording and company Cash Book management.',
            ]);
        } else {
            Group::firstOrCreate(
                ['name' => Group::ACCOUNTANT],
                ['description' => 'Cash flow recording and company Cash Book management.']
            );
        }

        // 2. Seed Akun Admin Utama dari konfigurasi .env (tanpa hardcode kredensial di kode)
        $adminEmail = trim((string) config('haskon.admin.email'));
        $adminPassword = (string) config('haskon.admin.password');
        $adminName = trim((string) config('haskon.admin.name')) ?: 'Admin HASKON';

        if ($adminEmail === '') {
            $this->command?->warn('ADMIN_EMAIL is not set in .env — skipping initial Admin account creation.');
            return;
        }

        $admin = User::firstOrNew(['email' => strtolower($adminEmail)]);

        if (! $admin->exists) {
            if ($adminPassword === '') {
                $this->command?->warn('ADMIN_PASSWORD is not set in .env — cannot create a new Admin account.');
                return;
            }

            $admin->name = $adminName;
            $admin->password = Hash::make($adminPassword);
        } elseif ($adminPassword !== '') {
            $admin->name = $adminName;
        }

        $admin->forceFill([
            'role' => 'admin',
            'email_verified_at' => $admin->email_verified_at ?? now(),
        ])->save();
    }
}