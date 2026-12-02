<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $this->replaceIcon(['fa-solid fa-person-dress', 'fa-solid fa-user-injured'], 'fa-solid fa-female');
    }

    public function down(): void
    {
        $this->replaceIcon(['fa-solid fa-female'], 'fa-solid fa-user-injured');
    }

    private function replaceIcon(array $from, string $to): void
    {
        DB::table('case_studies')->orderBy('id')->each(function (object $caseStudy) use ($from, $to): void {
            $slides = json_decode($caseStudy->slides ?? '[]', true);
            $changed = false;

            foreach ($slides as &$slide) {
                if (in_array($slide['icon'] ?? null, $from, true)) {
                    $slide['icon'] = $to;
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
