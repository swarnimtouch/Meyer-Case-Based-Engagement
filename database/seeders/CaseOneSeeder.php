<?php

namespace Database\Seeders;

use App\Models\CaseStudy;
use App\Models\Question;
use Illuminate\Database\Seeder;

class CaseOneSeeder extends Seeder
{
    public function run(): void
    {
        CaseStudy::updateOrCreate(
            ['case_number' => 1],
            [
                'title' => 'Diminished Ovarian Reserve in a Young Woman Before Her First IVF Cycle',
                'clinical_focus' => 'Interpretation of diminished ovarian reserve in a younger woman without previous ovarian stimulation and selection of an appropriate fertility management strategy.',
                'slides' => [
                    [
                        'label' => 'Patient Profile',
                        'icon' => 'fa-solid fa-user-injured',
                        'heading' => 'Patient profile',
                        'focus_text' => 'Interpretation of diminished ovarian reserve in a younger woman without previous ovarian stimulation and selection of an appropriate fertility management strategy.',
                        'intro_text' => '',
                        'paragraphs' => [
                            'A 33-year-old woman presents with primary infertility of approximately 2.5 years. She and her 35-year-old partner have been attempting conception through regular unprotected intercourse, approximately two to three times per week.',
                            'Her menstrual cycles are regular, occurring every 27–30 days. A mid-luteal serum progesterone measurement, obtained approximately seven days before the expected onset of menstruation, was 12.6 ng/mL, consistent with recent ovulation.',
                            'She wishes to conceive using her own oocytes. She has never undergone ovulation induction, IUI, IVF or ovarian stimulation.',
                            'There is no known history of endometriosis, ovarian or pelvic surgery, pelvic inflammatory disease, chemotherapy, radiotherapy or premature ovarian insufficiency. Her mother attained natural menopause at approximately 50 years of age. There is no known family history of early menopause or infertility.',
                            'Relevant clinical details:',
                        ],
                        'table_headers' => [],
                        'table_rows' => [],
                        'points' => [
                            'Height: 160 cm; weight: 58 kg; BMI: 22.7 kg/m².',
                            'No history of smoking or significant chronic medical illness.',
                            'No recent hormonal contraceptive use or long-term medication use.',
                        ],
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
                        'note_text' => 'Transvaginal ultrasonography on cycle day 3 showed no dominant follicle, ovarian cyst or endometrioma. Follicles measuring 2–10 mm were included in the AFC.',
                    ],
                    [
                        'label' => 'Male Partner Evaluation',
                        'icon' => 'fa-solid fa-vial-circle-check',
                        'heading' => 'Other fertility evaluation',
                        'focus_text' => '',
                        'intro_text' => 'Male partner – 35 years old:',
                        'paragraphs' => [],
                        'table_headers' => ['Parameter', 'Result'],
                        'table_rows' => [
                            ['Semen volume', '2.8 mL'],
                            ['Sperm concentration', '48 million/mL'],
                            ['Total sperm number', '134.4 million'],
                            ['Progressive motility', '40%'],
                            ['Non-progressive motility', '12%'],
                            ['Total motility', '52%'],
                            ['Normal morphology', '5%'],
                            ['Vitality', '62%'],
                        ],
                        'points' => [],
                        'note_text' => 'The sample was collected after 2–7 days of abstinence, with complete sample collection, using WHO sixth-edition methodology. No major abnormality is identified in the reported parameters.',
                    ],
                    [
                        'label' => 'Female Tract Assessment',
                        'icon' => 'fa-solid fa-clipboard-check',
                        'heading' => 'Female reproductive tract assessment',
                        'focus_text' => '',
                        'intro_text' => '',
                        'paragraphs' => [],
                        'table_headers' => [],
                        'table_rows' => [],
                        'points' => [
                            'HSG: Bilateral tubal patency, with no hydrosalpinx.',
                            'Transvaginal ultrasonography: Normal uterine morphology, without significant structural abnormality.',
                            'No hysteroscopy or saline infusion sonography has been performed.',
                        ],
                        'note_text' => 'The patient has no previous ovarian stimulation or oocyte retrieval history. Her actual ovarian response to exogenous gonadotropins is therefore not yet known.',
                    ],
                ],
                'participant_instructions' => 'Review the case and answer all clinical questions and MCQs. Support clinical recommendations with relevant evidence and guidelines. More than one management approach may be reasonable; explain the rationale for your preferred approach.',
                'participant_disclaimer' => 'This is a synthetic educational case. All patient details and investigation results are illustrative and do not represent an actual patient or a published clinical trial participant.',
                'moderator_brief' => null,
                'status' => 'active',
            ]
        );

        $questions = [
            [
                'sort_order' => 1,
                'question_title' => 'MCQ 1',
                'question_text' => 'Based on the POSEIDON classification, which group is most relevant to this patient before her first IVF cycle?',
                'answer_type' => 'radio',
                'options' => [
                    'A. Group 1a',
                    'B. Group 2a',
                    'C. Group 3',
                    'D. Group 4',
                ],
                'correct_answer' => ['C. Group 3'],
                'correct_answer_description' => null,
            ],
            [
                'sort_order' => 2,
                'question_title' => 'MCQ 2',
                'question_text' => 'Does this patient fulfil the ESHRE Bologna criteria for poor ovarian response at the present evaluation?',
                'answer_type' => 'radio',
                'options' => [
                    'A. Yes, because AMH is below 1.0 ng/mL.',
                    'B. Yes, because AFC is below 5.',
                    'C. Yes, because she has infertility for more than two years.',
                    'D. No, because only one Bologna criterion is currently documented.',
                ],
                'correct_answer' => ['D. No, because only one Bologna criterion is currently documented.'],
                'correct_answer_description' => null,
            ],
            [
                'sort_order' => 3,
                'question_title' => 'MCQ 3',
                'question_text' => 'A 33-year-old woman with diminished ovarian reserve is preparing for her first IVF/ICSI cycle. In a randomized controlled trial evaluating CoQ10 pretreatment in younger women with diminished ovarian reserve, which combination of outcomes was reported in the CoQ10-treated group?',
                'answer_type' => 'radio',
                'options' => [
                    'A. Higher oocyte yield, improved fertilization rate and an increased number of high-quality embryos.',
                    'B. Greater endometrial thickness, improved implantation rate and reduced miscarriage rate.',
                    'C. Increased blastocyst formation, improved embryo euploidy and higher cumulative live-birth rate.',
                    'D. Reduced gonadotropin requirement, improved oocyte maturity and significantly higher clinical pregnancy rate.',
                ],
                'correct_answer' => ['A. Higher oocyte yield, improved fertilization rate and an increased number of high-quality embryos.'],
                'correct_answer_description' => null,
            ],
            [
                'sort_order' => 4,
                'question_title' => 'Open-ended clinical question',
                'question_text' => 'Based on the patient’s clinical profile and ovarian reserve assessment, what is your diagnosis and how would you assess her reproductive potential? Briefly outline your recommended fertility management strategy, including any additional investigations, the choice and timing of treatment (expectant management, IUI, or IVF), and relevant counseling regarding spontaneous conception and future reproductive prospects.',
                'answer_type' => 'textarea',
                'options' => null,
                'correct_answer' => null,
                'correct_answer_description' => null,
            ],
        ];

        $titles = array_column($questions, 'question_title');

        Question::where('case_number', 1)
            ->where(function ($query) use ($titles) {
                $query->whereNull('question_title')
                    ->orWhereNotIn('question_title', $titles);
            })
            ->delete();

        foreach ($questions as $item) {
            Question::updateOrCreate(
                [
                    'case_number' => 1,
                    'question_title' => $item['question_title'],
                ],
                [
                    'question_text' => $item['question_text'],
                    'answer_type' => $item['answer_type'],
                    'options' => $item['options'],
                    'correct_answer' => $item['correct_answer'],
                    'correct_answer_description' => $item['correct_answer_description'],
                    'status' => 'active',
                    'sort_order' => $item['sort_order'],
                ]
            );
        }
    }
}
