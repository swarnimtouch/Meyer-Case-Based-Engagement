<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('case_studies')->orderBy('id')->each(function (object $caseStudy): void {
            $slides = json_decode($caseStudy->slides ?? '[]', true);
            $changed = false;

            foreach ($slides as &$slide) {
                if (($slide['icon'] ?? null) === 'fa-solid fa-user-injured') {
                    $slide['icon'] = 'fa-solid fa-female';
                    $changed = true;
                }
            }
            unset($slide);

            if ($changed) {
                DB::table('case_studies')->where('id', $caseStudy->id)->update([
                    'slides' => json_encode($slides),
                    'updated_at' => now(),
                ]);
            }
        });
    }

    public function down(): void
    {
        DB::table('case_studies')->orderBy('id')->each(function (object $caseStudy): void {
            $slides = json_decode($caseStudy->slides ?? '[]', true);
            $changed = false;

            foreach ($slides as &$slide) {
                if (($slide['icon'] ?? null) === 'fa-solid fa-female') {
                    $slide['icon'] = 'fa-solid fa-user-injured';
                    $changed = true;
                }
            }
            unset($slide);

            if ($changed) {
                DB::table('case_studies')->where('id', $caseStudy->id)->update([
                    'slides' => json_encode($slides),
                    'updated_at' => now(),
                ]);
            }
        });
    }
};
