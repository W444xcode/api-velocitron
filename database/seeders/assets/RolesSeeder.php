<?php

namespace Database\Seeders\assets;

use Illuminate\{
    Database\Seeder,
};

use Spatie\{
    Permission\Models\Role
};

class RolesSeeder extends Seeder
{
    public function run()
    {
        $roles = [
            'admin',
            'agent',
            'member',
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate(['name' => $role]);
        }

        $this->command->info('Roles seeded successfully!');
    }
}
