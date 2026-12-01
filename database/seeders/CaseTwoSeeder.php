<?php

namespace Database\Seeders;

use App\Models\CaseStudy;
use App\Models\Question;
use Illuminate\Database\Seeder;

class CaseTwoSeeder extends Seeder
{
    public function run(): void
    {
        CaseStudy::updateOrCreate(
            ['case_number' => 2],
            [
                'title' => 'Unexpected Poor Ovarian Response Despite Apparently Adequate Ovarian Reserve',
                'clinical_focus' => 'Evaluation of repeated poor ovarian response in a relatively young woman with apparently adequate pretreatment ovarian reserve markers.',
                'slides' => [
                    [
                        'label' => 'Patient Profile',
                        'icon' => 'fa-solid fa-user-injured',
                        'heading' => 'Patient profile',
                        'focus_text' => 'Evaluation of repeated poor ovarian response in a relatively young woman with apparently adequate pretreatment ovarian reserve markers.',
                        'intro_text' => '',
                        'paragraphs' => [
                            'A 34-year-old woman presents for further fertility management following two unsuccessful IVF cycles. She has primary infertility of approximately three years and wishes to pursue pregnancy using her own oocytes, if clinically reasonable.',
                            'Her menstrual cycles are regular, occurring every 27–29 days. She has no previous pregnancy.',
                            'There is no known history of endometriosis, ovarian or pelvic surgery, pelvic inflammatory disease, chemotherapy, radiotherapy or premature ovarian insufficiency. Her mother attained natural menopause at approximately 50 years of age. There is no known family history of early menopause or infertility.',
                            'Relevant clinical details:',
                        ],
                        'table_headers' => [],
                        'table_rows' => [],
                        'points' => [
                            'Height: 162 cm; weight: 63 kg; BMI: 24.0 kg/m².',
                            'No significant chronic systemic illness or long-term medication use.',
                            'No history of smoking or recreational drug use.',
                        ],
                        'note_text' => '',
                    ],
                    [
                        'label' => 'Ovarian Reserve Assessment',
                        'icon' => 'fa-solid fa-flask-vial',
                        'heading' => 'Ovarian reserve assessment',
                        'focus_text' => '',
                        'intro_text' => '',
                        'paragraphs' => [
                            'All AMH measurements were performed using the Roche Elecsys AMH Plus assay at the same laboratory. AFC was assessed by early follicular-phase transvaginal ultrasonography, counting follicles measuring 2–10 mm.',
                            'No ovarian cyst, endometrioma or dominant follicle was identified.',
                        ],
                        'table_headers' => ['Investigation', 'Before IVF 1', 'Before IVF 2', 'Current'],
                        'table_rows' => [
                            ['AMH (ng/mL)', '2.2', '2.0', '2.1'],
                            ['Day-3 FSH (IU/L)', '6.8', '7.1', '6.9'],
                            ['Day-3 LH (IU/L)', '4.9', '5.2', '5.0'],
                            ['Day-3 estradiol (pg/mL)', '38', '41', '40'],
                            ['Total AFC', '12', '11', '—'],
                        ],
                        'points' => [],
                        'note_text' => 'TSH was 2.0 mIU/L and prolactin was 14 ng/mL.',
                    ],
                    [
                        'label' => 'Previous IVF Treatment',
                        'icon' => 'fa-solid fa-notes-medical',
                        'heading' => 'Previous IVF treatment',
                        'focus_text' => '',
                        'intro_text' => 'The patient underwent two IVF cycles using the GnRH antagonist protocol.',
                        'paragraphs' => [],
                        'table_headers' => ['Parameter', 'IVF Cycle 1', 'IVF Cycle 2'],
                        'table_rows' => [
                            ['Age at treatment', '33 years', '34 years'],
                            ['Protocol', 'GnRH antagonist', 'GnRH antagonist'],
                            ['Gonadotropin', 'rFSH 300 IU/day', 'rFSH 300 IU/day'],
                            ['Duration', '11 days', '11 days'],
                            ['Total rFSH dose', '3,300 IU', '3,300 IU'],
                            ['Cetrorelix', '0.25 mg/day from day 6', '0.25 mg/day from day 6'],
                            ['Trigger', 'Recombinant hCG 250 micrograms', 'Recombinant hCG 250 micrograms'],
                            ['Retrieval', '36 hours after trigger', '36 hours after trigger'],
                        ],
                        'points' => [],
                        'note_text' => '',
                    ],
                    [
                        'label' => 'Follicular Monitoring',
                        'icon' => 'fa-solid fa-chart-line',
                        'heading' => 'Follicular monitoring',
                        'focus_text' => '',
                        'intro_text' => '',
                        'paragraphs' => [],
                        'table_headers' => ['Monitoring point', 'Cycle 1', 'Cycle 2'],
                        'table_rows' => [
                            ['Baseline AFC', '12', '11'],
                            ['Day 6', 'Six follicles 10–12 mm', 'Five follicles 10–12 mm'],
                            ['Day 8', 'Four follicles 13–15 mm', 'Three follicles 14–16 mm'],
                            ['Day 10', 'Three follicles 16–18 mm', 'Two follicles 16–17 mm'],
                            ['Trigger day', 'Three follicles 18–20 mm; one 13–14 mm', 'Two follicles 18–20 mm; one 14–15 mm'],
                        ],
                        'points' => [],
                        'note_text' => 'Trigger-day estradiol was 610 pg/mL in Cycle 1 and 430 pg/mL in Cycle 2. Endometrial thickness was 9.2 mm and 8.8 mm, respectively. Trigger administration was documented in both cycles, with no reported missed dose or administration error. Oocyte retrieval was performed 36 hours after the trigger in both cycles. Post-trigger serum hCG measurements were not performed.',
                    ],
                    [
                        'label' => 'Oocyte & Embryo Outcomes',
                        'icon' => 'fa-solid fa-microscope',
                        'heading' => 'Oocyte and embryo outcomes',
                        'focus_text' => '',
                        'intro_text' => '',
                        'paragraphs' => [
                            'Both transferred embryos were Grade 2 day-3 embryos without reported multinucleation. Neither transfer resulted in pregnancy.',
                        ],
                        'table_headers' => ['Parameter', 'IVF Cycle 1', 'IVF Cycle 2'],
                        'table_rows' => [
                            ['Total oocytes retrieved', '3', '2'],
                            ['Mature oocytes (MII)', '2', '2'],
                            ['Immature oocytes (MI)', '1', '0'],
                            ['Normal fertilization (2PN) after ICSI', '1', '1'],
                            ['Day-3 embryos transferred', '1', '1'],
                            ['Frozen embryos', '0', '0'],
                        ],
                        'points' => [],
                        'note_text' => 'ICSI was selected by the treating clinic because of the limited number of mature oocytes. No major male-factor indication was documented.',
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
                            'Partner: 36 years old. Semen analysis: volume 2.6 mL, concentration 52 million/mL, progressive motility 39%, total motility 52%, morphology 5% and vitality 61%. No major abnormality in the reported parameters.',
                            'HSG: Bilateral tubal patency, with no hydrosalpinx.',
                            'Uterus: Normal morphology on available transvaginal ultrasonography, without fibroids or endometrial polyps identified.',
                            'No hysteroscopy or saline infusion sonography has been performed.',
                        ],
                        'note_text' => 'The patient has not undergone a third stimulation cycle.',
                    ],
                ],
                'participant_instructions' => 'Review the case and answer all clinical questions and MCQs. Support clinical recommendations with relevant evidence and guidelines. More than one management approach may be reasonable; explain the rationale for your preferred approach.',
                'participant_disclaimer' => 'This is a synthetic educational case. All patient details, investigations, stimulation records and treatment outcomes are illustrative and do not represent an actual patient or a copied clinical trial participant.',
                'moderator_brief' => null,
                'status' => 'active',
            ]
        );

        $questions = [
            [
                'sort_order' => 1,
                'question_title' => 'MCQ 1',
                'question_text' => 'Based on the POSEIDON classification, which group best describes this patient?',
                'answer_type' => 'radio',
                'options' => [
                    'A. Group 1a',
                    'B. Group 1b',
                    'C. Group 2a',
                    'D. Group 3',
                ],
                'correct_answer' => ['A. Group 1a'],
                'correct_answer_description' => null,
            ],
            [
                'sort_order' => 2,
                'question_title' => 'MCQ 2',
                'question_text' => 'In the first IVF cycle, this patient had a baseline AFC of 12, and 3 oocytes were retrieved, giving an FOI of 25%. What is the most appropriate interpretation of this finding?',
                'answer_type' => 'radio',
                'options' => [
                    'A. A relatively low proportion of the baseline antral follicle cohort resulted in retrieved oocytes, suggesting suboptimal ovarian responsiveness to stimulation.',
                    'B. A high proportion of the baseline antral follicle cohort resulted in retrieved oocytes, indicating optimal ovarian sensitivity.',
                    'C. The patient has an increased likelihood of obtaining chromosomally normal embryos.',
                    'D. The patient has an established diagnosis of diminished ovarian reserve, irrespective of her baseline AMH and AFC.',
                ],
                'correct_answer' => ['A. A relatively low proportion of the baseline antral follicle cohort resulted in retrieved oocytes, suggesting suboptimal ovarian responsiveness to stimulation.'],
                'correct_answer_description' => null,
            ],
            [
                'sort_order' => 3,
                'question_title' => 'MCQ 3',
                'question_text' => 'In a randomized controlled study investigating Coenzyme Q10 supplementation as an adjunct before IVF/ICSI in women with poor ovarian response, which combination of outcomes was reported in the CoQ10-treated group?',
                'answer_type' => 'radio',
                'options' => [
                    'A. Increased oocyte yield, higher peak estradiol levels and improvements in selected embryological parameters.',
                    'B. Increased blastocyst formation, improved implantation rates and significantly higher cumulative live-birth rates.',
                    'C. Increased antral follicle count, reduced gonadotropin requirements and significantly shorter stimulation duration.',
                    'D. Improved oocyte maturity, increased embryo euploidy and significantly higher clinical pregnancy rates.',
                ],
                'correct_answer' => ['A. Increased oocyte yield, higher peak estradiol levels and improvements in selected embryological parameters.'],
                'correct_answer_description' => null,
            ],
            [
                'sort_order' => 4,
                'question_title' => 'Open-ended clinical question',
                'question_text' => 'Considering the patient’s apparently adequate pretreatment ovarian reserve markers and repeated low oocyte yield following IVF stimulation, what is your diagnosis and clinical assessment? Briefly outline your proposed approach for the next IVF cycle, including possible explanations for the observed response, any additional investigations or treatment considerations, modifications to the stimulation strategy, and counseling regarding further reproductive options.',
                'answer_type' => 'textarea',
                'options' => null,
                'correct_answer' => null,
                'correct_answer_description' => null,
            ],
        ];

        $titles = array_column($questions, 'question_title');

        Question::where('case_number', 2)
            ->where(function ($query) use ($titles) {
                $query->whereNull('question_title')
                    ->orWhereNotIn('question_title', $titles);
            })
            ->delete();

        foreach ($questions as $item) {
            Question::updateOrCreate(
                [
                    'case_number' => 2,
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
