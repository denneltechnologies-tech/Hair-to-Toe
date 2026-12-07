<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Primary Hair To Toe admin
        $admin = User::firstOrNew(['email' => 'admin@hairtotoegh.com']);
        $admin->name = 'Hair To Toe Admin';
        $admin->phone = '0558420080';
        $admin->password = bcrypt(env('ADMIN_PASSWORD', 'password'));
        $admin->role = User::ROLE_SUPER_ADMIN;
        $admin->status = User::STATUS_ACTIVE;
        $admin->save();

        // 2. Owner / Super Admin (Dennis)
        $owner = User::firstOrNew(['email' => 'otooaggreydennis@gmail.com']);
        $owner->name = 'Dennis Aggrey Otoo';
        $owner->phone = '0558420080';
        $owner->password = bcrypt('Ghana2026!!!');
        $owner->role = User::ROLE_SUPER_ADMIN;
        $owner->status = User::STATUS_ACTIVE;
        $owner->save();

        // 3. Storekeeper (Inventory, Wigs, and Orders Management)
        $storekeeper = User::firstOrNew(['email' => 'storekeeper@hairtotoegh.com']);
        $storekeeper->name = 'Hair To Toe Storekeeper';
        $storekeeper->phone = '0543723752';
        $storekeeper->password = bcrypt(env('STOREKEEPER_PASSWORD', 'storekeeper123'));
        $storekeeper->role = User::ROLE_STOREKEEPER;
        $storekeeper->status = User::STATUS_ACTIVE;
        $storekeeper->save();
    }
}
