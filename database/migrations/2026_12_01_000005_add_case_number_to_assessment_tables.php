<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('questions', function (Blueprint $table) {
            $table->unsignedTinyInteger('case_number')->default(1)->after('id')->index();
        });

        Schema::table('doctors', function (Blueprint $table) {
            $table->unsignedTinyInteger('selected_case')->nullable()->after('state');
        });

        Schema::table('doctor_responses', function (Blueprint $table) {
            $table->unsignedTinyInteger('case_number')->default(1)->after('question_id')->index();
        });

        DB::table('doctors')
            ->whereNull('selected_case')
            ->whereExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('doctor_responses')
                    ->whereColumn('doctor_responses.doctor_id', 'doctors.id');
            })
            ->update(['selected_case' => 1]);
    }

    public function down(): void
    {
        Schema::table('doctor_responses', function (Blueprint $table) {
            $table->dropIndex(['case_number']);
            $table->dropColumn('case_number');
        });

        Schema::table('doctors', function (Blueprint $table) {
            $table->dropColumn('selected_case');
        });

        Schema::table('questions', function (Blueprint $table) {
            $table->dropIndex(['case_number']);
            $table->dropColumn('case_number');
        });
    }
};
