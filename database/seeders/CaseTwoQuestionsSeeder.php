<?php

namespace Database\Seeders;

use App\Models\Question;
use Illuminate\Database\Seeder;

class CaseTwoQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $questions = [
            [
                'sort_order' => 1,
                'question_title' => '1. Clinical assessment and diagnosis',
                'question_text' => "What is your overall diagnosis and interpretation of this patient's ovarian reserve? How would you distinguish diminished ovarian reserve from predicted poor ovarian response and documented poor ovarian response in her current situation? Consider the relevance of the Bologna and POSEIDON frameworks.",
            ],
            [
                'sort_order' => 2,
                'question_title' => '2. Additional history',
                'question_text' => 'What additional history would you obtain from the patient and her partner before deciding on treatment? Consider menstrual and reproductive history, family history, lifestyle, medical and surgical factors, duration of infertility and details of intercourse or previous fertility evaluation.',
            ],
            [
                'sort_order' => 3,
                'question_title' => '3. Further investigations and assessment',
                'question_text' => 'Are the available investigations sufficient to plan treatment? What additional investigations or clinical parameters, if any, would you recommend? Consider the need to review ovulatory status, ovarian reserve assessment, tubal and uterine factors, and male-factor evaluation.',
            ],
            [
                'sort_order' => 4,
                'question_title' => '4. Fertility management and treatment selection',
                'question_text' => "What would be your recommended next step: continued expectant management, ovarian stimulation with IUI, or IVF? Explain how age, infertility duration, ovarian reserve findings, tubal status, semen analysis and the patient's reproductive preferences should influence this decision. If IVF is selected, outline an appropriate initial stimulation strategy.",
            ],
            [
                'sort_order' => 5,
                'question_title' => '5. Counselling and prognosis',
                'question_text' => 'How would you counsel the patient regarding natural conception potential and future reproductive prospects? Explain the limitations of using AMH and AFC to predict natural conception, oocyte quality or live birth, and discuss the implications of a potentially low response if she proceeds to IVF.',
            ],
        ];

        foreach ($questions as $item) {
            Question::updateOrCreate(
                [
                    'case_number' => 2,
                    'question_title' => $item['question_title'],
                ],
                [
                    'question_text' => $item['question_text'],
                    'answer_type' => 'textarea',
                    'options' => null,
                    'correct_answer' => null,
                    'correct_answer_description' => null,
                    'status' => 'active',
                    'sort_order' => $item['sort_order'],
                ]
            );
        }
    }
}
