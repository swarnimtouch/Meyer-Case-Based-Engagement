<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('case_studies', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('case_number')->unique();
            $table->string('title', 255);
            $table->text('clinical_focus')->nullable();
            $table->json('slides')->nullable();
            $table->text('participant_instructions')->nullable();
            $table->text('participant_disclaimer')->nullable();
            $table->text('moderator_brief')->nullable();
            $table->enum('status', ['active', 'coming_soon', 'inactive'])->default('active');
            $table->timestamps();
        });

        $now = now();

        DB::table('case_studies')->insert([
            [
                'case_number' => 1,
                'title' => 'Diminished Ovarian Reserve with Documented Poor Ovarian Response',
                'clinical_focus' => 'Assessment of diminished ovarian reserve and previous poor ovarian response, with individualization of subsequent IVF treatment.',
                'slides' => json_encode([
                    [
                        'label' => 'Clinical Case',
                        'icon' => 'fa-solid fa-user-injured',
                        'heading' => 'Clinical case',
                        'focus_text' => 'Assessment of diminished ovarian reserve and previous poor ovarian response, with individualization of subsequent IVF treatment.',
                        'intro_text' => '',
                        'paragraphs' => [
                            'A 38-year-old woman presents for further fertility management following an unsuccessful IVF cycle. She has primary infertility of 3.5 years and wishes to pursue pregnancy using her own oocytes, if clinically reasonable.',
                            'Her menstrual cycles are regular, occurring every 27–29 days. She has no previous pregnancy.',
                            'There is no known history of endometriosis, ovarian or pelvic surgery, pelvic inflammatory disease, chemotherapy, radiotherapy or premature ovarian insufficiency. Her mother attained natural menopause at approximately 49 years of age. There is no known family history of early menopause or infertility.',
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
                            ['AMH (Roche Elecsys AMH Plus)', '0.65 ng/mL'],
                            ['Day-3 FSH', '12.2 IU/L'],
                            ['Day-3 LH', '5.1 IU/L'],
                            ['Day-3 estradiol', '44 pg/mL'],
                            ['TSH', '2.1 mIU/L'],
                            ['Prolactin', '14 ng/mL'],
                            ['Right ovarian AFC', '2'],
                            ['Left ovarian AFC', '2'],
                            ['Total AFC', '4'],
                        ],
                        'points' => [],
                        'note_text' => 'Ultrasonography showed no dominant follicle, ovarian cyst, or endometrioma.',
                    ],
                    [
                        'label' => 'Previous IVF Cycle',
                        'icon' => 'fa-solid fa-notes-medical',
                        'heading' => 'Previous IVF cycle',
                        'focus_text' => '',
                        'intro_text' => 'One IVF cycle was performed approximately six months earlier, when the patient was 37 years old.',
                        'paragraphs' => [],
                        'table_headers' => [],
                        'table_rows' => [],
                        'points' => [
                            'Protocol: GnRH antagonist.',
                            'Gonadotropin: Recombinant FSH, 300 IU/day for 10 days (total 3,000 IU).',
                            'Cetrorelix 0.25 mg/day was initiated on stimulation day 6.',
                            'On stimulation day 10, three leading follicles measured 18, 17 and 16 mm; a fourth measured approximately 12 mm.',
                            'Recombinant hCG 250 micrograms was administered, followed by oocyte retrieval approximately 36 hours later.',
                            'No missed trigger dose, premature ovulation or retrieval difficulty was documented.',
                        ],
                        'note_text' => '',
                    ],
                    [
                        'label' => 'Treatment Outcomes',
                        'icon' => 'fa-solid fa-microscope',
                        'heading' => 'Treatment outcomes',
                        'focus_text' => '',
                        'intro_text' => '',
                        'paragraphs' => [],
                        'table_headers' => ['Parameter', 'Result'],
                        'table_rows' => [
                            ['Oocytes retrieved', '3'],
                            ['Mature oocytes (MII)', '2'],
                            ['Immature oocytes (MI)', '1'],
                            ['Normal fertilization after ICSI (2PN)', '1'],
                            ['Day-3 embryos transferred', '1'],
                            ['Frozen embryos', '0'],
                        ],
                        'points' => [],
                        'note_text' => 'The transferred embryo was an 8-cell, Grade 2 embryo with approximately 5–10% fragmentation and no multinucleation. The pregnancy test was negative.',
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
                            'Partner: 40 years old; semen analysis showed no major abnormality in the reported parameters.',
                            'HSG: Bilateral tubal patency, with no hydrosalpinx.',
                            'Previous pelvic ultrasonography: Normal uterine morphology, with no known fibroids or endometrial polyps.',
                            'No hysteroscopy or saline infusion sonography has been performed.',
                        ],
                        'note_text' => '',
                    ],
                ]),
                'participant_instructions' => "Review the complete case and answer all five questions. Support your recommendations with relevant clinical evidence and guidelines. Where more than one management approach is reasonable, explain the rationale for your preferred approach. Recommendations should be individualized to the patient's age, clinical profile and reproductive preferences.",
                'participant_disclaimer' => 'This is a synthetic educational case. All patient details, investigations and treatment outcomes are illustrative and do not represent an actual patient or a published clinical trial participant.',
                'moderator_brief' => "This case assesses participants’ ability to integrate ovarian reserve markers with an actual previous IVF response in a 38-year-old woman. The discussion should cover the diagnosis and classification of diminished ovarian reserve and poor ovarian response, interpretation of AMH/AFC and previous stimulation outcomes, and the relevance of the Bologna and POSEIDON frameworks. Participants should also identify relevant additional history and investigations, critically review the previous stimulation and embryology outcomes, and propose an individualized subsequent IVF strategy, including gonadotropin selection, dosing, trigger considerations and the evidence for adjunctive therapies.\n\nModerators should look for realistic counseling that incorporates the patient's age, limited oocyte yield, own-oocyte preference and alternative reproductive options. The emphasis should be on sound clinical reasoning, appropriate investigation and evidence-based individualization rather than a single prescribed treatment protocol. More than one management approach may be defensible; moderators should retain independent clinical judgment.",
                'status' => 'active',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'case_number' => 2,
                'title' => 'Clinical Case Study 2',
                'clinical_focus' => 'This clinical case study and assessment module will be available shortly.',
                'slides' => json_encode([]),
                'participant_instructions' => null,
                'participant_disclaimer' => null,
                'moderator_brief' => null,
                'status' => 'coming_soon',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('case_studies');
    }
};
