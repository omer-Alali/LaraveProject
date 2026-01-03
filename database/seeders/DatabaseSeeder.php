<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // استدعاء Seeder الخاص بالأدوار
        $this->call(RoleSeeder::class);

        // يمكنك إضافة Seeders أخرى هنا إذا أردت
        // $this->call(ClassRoomSeeder::class);
        // $this->call(StudentSeeder::class);
        // $this->call(SubjectSeeder::class);
    }
}