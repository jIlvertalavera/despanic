<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $seeders = [
            RoleSeeder::class,
        ];

        if (class_exists(ActividadSeeder::class)) {
            $seeders[] = ActividadSeeder::class;
        }

        $seeders[] = DespanicDemoSeeder::class;

        $this->call($seeders);
    }
}
