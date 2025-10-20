<?php

namespace Database\Seeders\assets;

use Illuminate\{
    Database\Seeder,
    Support\Facades\Hash
};


use App\{
    Models\User,
    Models\People\Admin\Admin,
};

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $adminUser = User::create([ 
            'email'             => 'admin@example.com',
            'password'          => Hash::make('password'),
            'last_login_ip'     => '127.0.0.1',
            'last_login_device' => 'Seeder CLI',
            'last_active_at'    => now(),
        ]);

        $adminUser->assignRole('admin');

        Admin::create([
            'user_id' => $adminUser->id,
            'name'    => 'Super Admin',
            'phone'   => '081234567890',
        ]);
    }
}
