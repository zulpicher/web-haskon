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
     * Seed initial PT HASKON CITRA PERDANA data (Idempotent - safe to run multiple times).
     */
    public function run(): void
    {
        // Migrate legacy Indonesian default group names in-place if present
        $legacyGroupRenames = [
            'IT & Sistem' => 'IT & Systems',
            'Operasional Lapangan' => 'Field Operations',
            'Administrasi & Umum' => 'Admin & General',
        ];

        foreach ($legacyGroupRenames as $oldName => $newName) {
            if (Group::where('name', $oldName)->exists() && ! Group::where('name', $newName)->exists()) {
                Group::where('name', $oldName)->update(['name' => $newName]);
            }
        }

        // 1. Seed Core Company Groups ('Finance' must keep exact name for User::isFinance())
        $groupsData = [
            'Finance' => 'Finance, accounting, and company Cash Book management.',
            'IT & Systems' => 'Technical support, network, hardware, and internal systems.',
            'Field Operations' => 'Project teams, technicians, and site operations.',
            'Admin & General' => 'Office administration and general operations.',
        ];

        $groups = [];
        foreach ($groupsData as $name => $description) {
            $groups[$name] = Group::updateOrCreate(
                ['name' => $name],
                ['description' => $description]
            );
        }

        // 2. Seed Primary Administrator Account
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

        // 3. Seed Default Department Staff Accounts
        $staffAccounts = [
            [
                'name' => 'Finance Staff',
                'legacy_name' => 'Staf Finance',
                'email' => 'finance@haskon.co.id',
                'group' => 'Finance',
            ],
            [
                'name' => 'IT Staff',
                'legacy_name' => 'Staf IT',
                'email' => 'it@haskon.co.id',
                'group' => 'IT & Systems',
            ],
            [
                'name' => 'Field Staff',
                'legacy_name' => 'Staf Lapangan',
                'email' => 'lapangan@haskon.co.id',
                'group' => 'Field Operations',
            ],
        ];

        foreach ($staffAccounts as $account) {
            $staff = User::firstOrNew(['email' => $account['email']]);
            if (! $staff->exists) {
                $staff->name = $account['name'];
                $staff->password = $defaultPassword;
            } elseif ($staff->name === $account['legacy_name']) {
                $staff->name = $account['name'];
            }
            $staff->forceFill([
                'role' => 'user',
                'email_verified_at' => $staff->email_verified_at ?? now(),
            ])->save();

            $groups[$account['group']]->users()->syncWithoutDetaching([$staff->id]);
        }
    }
}
