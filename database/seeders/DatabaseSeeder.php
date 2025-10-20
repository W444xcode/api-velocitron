<?php

namespace Database\Seeders;

use Database\{
    Seeders\assets\RolesSeeder,
    Seeders\assets\UserSeeder,
    Seeders\assets\WilayahSeeder
};

use Illuminate\{
    Database\Seeder,
    Support\Facades\DB
};

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::beginTransaction();
        try {
            $this->call([
                RolesSeeder::class,
                WilayahSeeder::class,
                UserSeeder::class,
            ]);
                DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            dd($th);
        }
    }
}
