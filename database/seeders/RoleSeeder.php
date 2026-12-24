<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // Create TenderFlow's 3 core roles
        $adminRole       = Role::firstOrCreate(['name' => 'admin']);
        $salesRole       = Role::firstOrCreate(['name' => 'sales']);
        $storekeeperRole = Role::firstOrCreate(['name' => 'storekeeper']);

        // Default Admin account
        $admin = User::firstOrCreate(
            ['email' => 'admin@tenderflow.test'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password'),
            ]
        );
        $admin->assignRole($adminRole);

        // Default Sales account
        $sales = User::firstOrCreate(
            ['email' => 'sales@tenderflow.test'],
            [
                'name' => 'Sales Officer',
                'password' => Hash::make('password'),
            ]
        );
        $sales->assignRole($salesRole);

        // Default Storekeeper account
        $storekeeper = User::firstOrCreate(
            ['email' => 'store@tenderflow.test'],
            [
                'name' => 'Storekeeper',
                'password' => Hash::make('password'),
            ]
        );
        $storekeeper->assignRole($storekeeperRole);
    }
}