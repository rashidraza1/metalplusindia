<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Create Super Admin role if it doesn't exist
        $superAdminRole = Role::firstOrCreate(['name' => 'Super Admin', 'guard_name' => 'web']);
        $editorRole = Role::firstOrCreate(['name' => 'Editor', 'guard_name' => 'web']);

        $user = User::firstOrNew(['email' => 'admin@metalplusindia.com']);
        $user->name = 'Metal Plus Administrator';
        $user->password = Hash::make('MetalPlus@2026!');
        $user->email_verified_at = now();
        $user->save();

        if (!$user->hasRole('Super Admin')) {
            $user->assignRole($superAdminRole);
        }
    }
}
