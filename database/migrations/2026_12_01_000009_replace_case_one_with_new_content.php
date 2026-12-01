<?php

use Database\Seeders\CaseOneSeeder;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        (new CaseOneSeeder())->run();
    }

    public function down(): void
    {
        // Case 1 replacement data is managed via CaseOneSeeder.
    }
};
