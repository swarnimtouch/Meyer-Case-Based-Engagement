<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $now = now();

        DB::table('case_studies')->updateOrInsert(
            ['case_number' => 2],
            [
                'title' => 'Diminished Ovarian Reserve in a Young Woman Before Her First IVF Cycle',
                'clinical_focus' => 'Interpretation of diminished ovarian reserve in a younger woman with no previous ovarian stimulation and selection of an appropriate fertility management strategy.',
                'slides' => json_encode([
                    [
                        'label' => 'Clinical Case',
                        'icon' => 'fa-solid fa-user-injured',
                        'heading' => 'Clinical case',
                        'focus_text' => 'Interpretation of diminished ovarian reserve in a younger woman with no previous ovarian stimulation and selection of an appropriate fertility management strategy.',
                        'intro_text' => '',
                        'paragraphs' => [
                            'A 33-year-old woman presents with primary infertility of approximately 2.5 years. She and her 35-year-old partner have been attempting conception through regular unprotected intercourse.',
                            'Her menstrual cycles are regular, occurring every 27–30 days. A mid-luteal serum progesterone level was 12.6 ng/mL, consistent with recent ovulation in the clinical context.',
                            'She wishes to conceive using her own oocytes. She has never undergone ovulation induction, IUI, IVF or ovarian stimulation.',
                            'There is no known history of endometriosis, ovarian or pelvic surgery, pelvic inflammatory disease, chemotherapy, radiotherapy or premature ovarian insufficiency. Her mother attained natural menopause at approximately 50 years of age. There is no known family history of early menopause or infertility.',
                        ],
                        'table_headers' => [],
                        'table_rows' => [],
                        'points' => [],
                        'note_text' => '',
                    ],
                    [
                        'label' => 'Ovarian Reserve Assessment',
                        'icon' => 'fa-solid fa-flask-vial',
                        'heading' => 'Ovarian reserve assessment',
                        'focus_text' => '',
                        'intro_text' => '',
                        'paragraphs' => [],
                        'table_headers' => ['Investigation', 'Result'],
                        'table_rows' => [
                            ['AMH (Roche Elecsys AMH Plus)', '0.78 ng/mL'],
                            ['Day-3 FSH', '8.9 IU/L'],
                            ['Day-3 LH', '4.8 IU/L'],
                            ['Day-3 estradiol', '39 pg/mL'],
                            ['TSH', '2.0 mIU/L'],
                            ['Prolactin', '13 ng/mL'],
                            ['Right ovarian AFC', '2'],
                            ['Left ovarian AFC', '2'],
                            ['Total AFC', '4'],
                        ],
                        'points' => [],
                        'note_text' => 'Ultrasonography showed no dominant follicle, ovarian cyst or endometrioma.',
                    ],
                    [
                        'label' => 'Other Fertility Evaluation',
                        'icon' => 'fa-solid fa-clipboard-check',
                        'heading' => 'Other fertility evaluation',
                        'focus_text' => '',
                        'intro_text' => '',
                        'paragraphs' => [],
                        'table_headers' => [],
                        'table_rows' => [],
                        'points' => [
                            "Partner's semen analysis: No major abnormality in the reported parameters.",
                            'HSG: Bilateral tubal patency, with no hydrosalpinx.',
                            'Transvaginal ultrasonography: Normal uterine morphology, with no significant structural abnormality identified.',
                            'No hysteroscopy or saline infusion sonography has been performed.',
                        ],
                        'note_text' => 'The patient has no previous ovarian stimulation history; therefore, her actual response to exogenous gonadotropins is not yet known.',
                    ],
                ]),
                'participant_instructions' => "Review the complete case and answer all five questions. Support your recommendations with relevant clinical evidence and guidelines. Where more than one management approach is reasonable, explain the rationale for your preferred approach. Recommendations should be individualized to the patient's age, infertility duration and reproductive preferences.",
                'participant_disclaimer' => 'This is a synthetic educational case. All patient details and investigation results are illustrative and do not represent an actual patient or a published clinical trial participant.',
                'moderator_brief' => null,
                'status' => 'active',
                'updated_at' => $now,
                'created_at' => $now,
            ]
        );
    }

    public function down(): void
    {
        DB::table('case_studies')->where('case_number', 2)->update([
            'title' => 'Clinical Case Study 2',
            'clinical_focus' => 'This clinical case study and assessment module will be available shortly.',
            'slides' => json_encode([]),
            'participant_instructions' => null,
            'participant_disclaimer' => null,
            'moderator_brief' => null,
            'status' => 'coming_soon',
            'updated_at' => now(),
        ]);
    }
};
