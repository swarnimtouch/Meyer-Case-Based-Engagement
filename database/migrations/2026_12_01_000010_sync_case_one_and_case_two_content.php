<?php

use Database\Seeders\CaseOneSeeder;
use Database\Seeders\CaseTwoSeeder;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        (new CaseOneSeeder())->run();
        (new CaseTwoSeeder())->run();
    }

    public function down(): void
    {
        // Case 1 and Case 2 content and questions are managed via CaseOneSeeder and CaseTwoSeeder.
    }
};
