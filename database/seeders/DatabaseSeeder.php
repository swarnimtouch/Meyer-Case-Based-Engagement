<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        SiteSetting::put('project_title', 'Meyer-Case-Based-Engagement');

        User::updateOrCreate(['email' => 'admin@gmail.com'], [
            'name' => 'Main Admin',
            'password' => '123456',
            'role' => 'admin',
            'is_active' => true,
        ]);

        User::updateOrCreate(['email' => 'subadmin@gmail.com'], [
            'name' => 'Sub Admin',
            'password' => '123456',
            'role' => 'sub_admin',
            'is_active' => true,
        ]);

        $this->call([
            CaseOneSeeder::class,
            CaseTwoSeeder::class,
        ]);
    }
}
