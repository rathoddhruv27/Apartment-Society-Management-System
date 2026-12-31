<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $masterRole = Role::where('slug', 'master-admin')->first();
        $adminRole = Role::where('slug', 'admin')->first();
        $userRole = Role::where('slug', 'user')->first();
        $guardRole = Role::where('slug', 'security-guard')->first();

        $users = [
            ['name' => 'Master Administrator', 'role' => $masterRole],
            ['name' => 'Society Admin', 'role' => $adminRole],
            ['name' => 'Resident Member', 'role' => $userRole],
            ['name' => 'Gate Officer', 'role' => $guardRole],
        ];

        foreach ($users as $userData) {
            if (!$userData['role']) {
                continue;
            }

            $user = User::firstOrNew(['role_id' => $userData['role']->id]);
            $user->name = $userData['name'];
            $user->status = 'active';

            if (!$user->exists) {
                $user->email = Str::lower(Str::random(16)) . '@example.invalid';
                $user->password = Hash::make(Str::random(64));
            }

            $user->save();
        }
    }
}
