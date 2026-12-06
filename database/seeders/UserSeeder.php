<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $adminRole = Role::where('name', 'Admin')
            ->where('guard_name', 'web')
            ->firstOrFail();

        $admin = User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'employee_id'    => '000000',
                'first_name'     => 'Admin',
                'middle_name'    => 'System',
                'last_name'      => 'User',
                'contact_number' => '+639000000000',
                'password'       => Hash::make('@dminP@mav00'),
            ]
        );

        $admin->syncRoles([$adminRole]);

        $commonPassword = Hash::make('password123');

        for ($i = 1; $i <= 25; $i++) {
            $user = User::updateOrCreate(
                ['email' => "user{$i}@example.com"],
                [
                    'employee_id' => '018' . str_pad($i, 3, '0', STR_PAD_LEFT),
                    'first_name'  => 'User' . $i,
                    'last_name'   => 'Test',
                    'middle_name' => 'Sample',
                    'status'      => 'active',
                    'password'    => $commonPassword,
                ]
            );
        }
    }
}
