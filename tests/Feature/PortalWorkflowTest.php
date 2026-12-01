<?php

namespace Tests\Feature;

use App\Models\CaseStudy;
use App\Models\Doctor;
use App\Models\DoctorResponse;
use App\Models\Question;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Tests\TestCase;

class PortalWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_doctor_answer_is_saved_and_next_question_opens_without_feedback_page(): void
    {
        $doctor = Doctor::create([
            'name' => 'Dr. Test', 'degree' => 'MBBS', 'mobile_number' => '9876543210',
            'email' => 'doctor@example.com', 'city' => 'Delhi', 'state' => 'Delhi',
            'password' => 'Doctor@123', 'is_active' => true,
        ]);
        $question = Question::create([
            'question_title' => 'Clinical assessment and diagnosis',
            'question_text' => 'Which value is normal?', 'answer_type' => 'radio',
            'options' => ['Option A', 'Option B'], 'correct_answer' => ['Option B'],
            'correct_answer_description' => 'Option B is the expected value.',
            'status' => 'active', 'sort_order' => 1,
        ]);
        Question::create([
            'question_text' => 'What is your next observation?', 'answer_type' => 'text',
            'status' => 'active', 'sort_order' => 2,
        ]);
        Question::create([
            'question_text' => 'Hidden question', 'answer_type' => 'text',
            'status' => 'inactive', 'sort_order' => 3,
        ]);

        $this->withSession(['assessment_doctor_id' => $doctor->id])
            ->get(route('doctor.cases'))
            ->assertOk()
            ->assertDontSee('id="fullscreenToggleBtn"', false)
            ->assertDontSee('popstate')
            ->assertSee('fertivision_logo.png')
            ->assertSee('ifs_logo.png')
            ->assertSee('logo.png')
            ->assertSee('Case 1')
            ->assertSee('Case 2')
            ->assertSee('Diminished Ovarian Reserve with Documented Poor Ovarian Response')
            ->assertSee('Diminished Ovarian Reserve in a Young Woman Before Her First IVF Cycle')
            ->assertSee('Open Case 2');

        $this->withSession(['assessment_doctor_id' => $doctor->id])
            ->get(route('doctor.case.show', 2))
            ->assertOk()
            ->assertSee('id="fullscreenToggleBtn"', false)
            ->assertSee('CASE 2: Diminished Ovarian Reserve in a Young Woman Before Her First IVF Cycle')
            ->assertSee('0.78 ng/mL')
            ->assertSee('12.6 ng/mL');

        CaseStudy::create([
            'case_number' => 99,
            'title' => 'Future Case',
            'status' => 'coming_soon',
        ]);

        $this->withSession(['assessment_doctor_id' => $doctor->id])
            ->get(route('doctor.case.show', 99))
            ->assertRedirect(route('doctor.cases'));

        $this->withSession(['assessment_doctor_id' => $doctor->id])
            ->get(route('doctor.case.show', 1))
            ->assertOk()
            ->assertSee('id="fullscreenToggleBtn"', false)
            ->assertSee('CASE 1: Diminished Ovarian Reserve')
            ->assertSee('Ovarian reserve assessment')
            ->assertSee('0.65 ng/mL')
            ->assertSee('Previous IVF cycle')
            ->assertSee('Treatment outcomes')
            ->assertSee('Other fertility evaluation')
            ->assertSee('Participant instructions')
            ->assertSee('Start Question');

        $this->withSession(['assessment_doctor_id' => $doctor->id, 'assessment_case_number' => 1])
            ->get(route('doctor.questions'))
            ->assertOk()
            ->assertSee('id="fullscreenToggleBtn"', false)
            ->assertSee('Clinical assessment and diagnosis')
            ->assertSee('Which value is normal?')
            ->assertSee('Submit Answer')
            ->assertDontSee('Hidden question');

        $response = $this->withSession(['assessment_doctor_id' => $doctor->id, 'assessment_case_number' => 1])
            ->postJson(route('doctor.questions.store', $question), ['answer' => 'Option B']);

        $response->assertOk()
            ->assertJson([
                'answered' => 1,
                'total' => 2,
                'is_complete' => false,
            ])
            ->assertJsonPath('next_question.question_text', 'What is your next observation?');
        $storedResponse = DoctorResponse::firstOrFail();
        $this->assertTrue($storedResponse->is_correct);
        $this->assertSame(1, $storedResponse->case_number);

        $this->withSession(['assessment_doctor_id' => $doctor->id, 'assessment_case_number' => 1])
            ->get(route('doctor.questions'))
            ->assertOk()
            ->assertSee('What is your next observation?')
            ->assertDontSee('Your answer')
            ->assertDontSee('Option B is the expected value.');

        $secondQuestion = Question::where('question_text', 'What is your next observation?')->firstOrFail();
        $this->withSession(['assessment_doctor_id' => $doctor->id, 'assessment_case_number' => 1])
            ->post(route('doctor.questions.store', $secondQuestion), ['answer' => 'Second answer'])
            ->assertRedirect(route('doctor.questions'));

        $this->withSession(['assessment_doctor_id' => $doctor->id, 'assessment_case_number' => 1])
            ->get(route('doctor.questions'))
            ->assertOk()
            ->assertSee('MODERATOR BRIEF')
            ->assertSee('Complete Assessment')
            ->assertSee('Thank You, Dr. Test')
            ->assertSee(route('doctors.create'), false);
    }

    public function test_sub_admin_cannot_access_question_management(): void
    {
        $subAdmin = User::factory()->create(['role' => 'sub_admin', 'is_active' => true]);

        $this->actingAs($subAdmin)->get(route('admin.cases.index'))->assertForbidden();
        $this->actingAs($subAdmin)->get(route('admin.cases.create'))->assertForbidden();
        $this->actingAs($subAdmin)->post(route('admin.cases.store'), ['case_number' => 3, 'title' => 'Blocked', 'status' => 'active'])->assertForbidden();
        $this->actingAs($subAdmin)->get(route('admin.questions.index'))->assertForbidden();
        $this->actingAs($subAdmin)->get(route('admin.settings.edit'))->assertForbidden();
        $this->actingAs($subAdmin)->get(route('admin.dashboard'))
            ->assertOk()
            ->assertDontSee('Case Studies')
            ->assertDontSee('Site Settings')
            ->assertDontSee('Questions &amp; Answers', false)
            ->assertSee('Logout');
    }

    public function test_main_admin_can_create_dynamic_question(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);

        $this->actingAs($admin)->post(route('admin.questions.store'), [
            'question_text' => 'Select all correct values',
            'answer_type' => 'checkbox',
            'options_text' => "A\nB\nC",
            'correct_answer_text' => "A\nC",
            'correct_answer_description' => 'A and C are correct.',
            'status' => 'active',
            'sort_order' => 5,
        ])->assertRedirect(route('admin.questions.index'));

        $this->assertDatabaseHas('questions', [
            'question_text' => 'Select all correct values',
            'answer_type' => 'checkbox',
            'status' => 'active',
        ]);
    }

    public function test_admin_pages_and_excel_export_render(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);

        $this->actingAs($admin)->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Active Doctors')
            ->assertSee('Total Responses')
            ->assertDontSee('Active Questions')
            ->assertDontSee('Correct Answers')
            ->assertDontSee('fullscreenToggleBtn')
            ->assertDontSee('Recent responses')
            ->assertDontSee('Total Doctors');
        $this->actingAs($admin)->get(route('admin.doctors.index'))
            ->assertOk()
            ->assertSee('Specialty')
            ->assertSee('Phone Number')
            ->assertSee('<th>Case</th>', false)
            ->assertSee('id="doctorCaseFilter"', false)
            ->assertSee('dataTables.responsive.min.js')
            ->assertSee('Registered At')
            ->assertSee('Showing 0 to 0 of 0 doctors')
            ->assertSee('sweetalert2@11')
            ->assertDontSee('<th>Type</th>', false);
        $this->actingAs($admin)->get(route('admin.doctors.index', ['case' => 1]))
            ->assertOk()
            ->assertSee('Reset')
            ->assertDontSee('placeholder="Search doctor"', false);
        $this->actingAs($admin)->get(route('admin.questions.index'))
            ->assertOk()
            ->assertSee('Dynamic questions')
            ->assertSee('status-switch')
            ->assertSee('dataTables.responsive.min.js')
            ->assertSee('Showing 0 to 0 of 0 questions');
        $this->actingAs($admin)->get(route('admin.settings.edit'))->assertOk()->assertSee('Project title');
        $export = $this->actingAs($admin)->get(route('admin.responses.export'));
        $export->assertOk()->assertHeader('content-type', 'application/vnd.ms-excel');
        $this->assertStringContainsString('.xls', (string) $export->headers->get('content-disposition'));

        $content = $export->streamedContent();
        $this->assertStringStartsWith("\xD0\xCF\x11\xE0", $content);

        $temporaryFile = tempnam(sys_get_temp_dir(), 'doctor-export-');
        file_put_contents($temporaryFile, $content);
        $workbook = IOFactory::load($temporaryFile);
        $sheet = $workbook->getActiveSheet();
        $headers = $sheet->rangeToArray('A1:'.$sheet->getHighestColumn().'1')[0];
        $this->assertContains('Registered At (IST)', $headers);
        $this->assertSame('Registered At (IST)', end($headers));
        $this->assertNotContains('Correct Answer', $headers);
        $this->assertNotContains('Answered At (IST)', $headers);
        $this->assertNotContains('Result', $headers);
        $this->assertNotContains('Explanation', $headers);
        $workbook->disconnectWorksheets();
        unlink($temporaryFile);
    }

    public function test_admin_login_page_renders_without_doctor_login_route(): void
    {
        $this->get(route('admin.login'))
            ->assertOk()
            ->assertSee('Admin Portal Login')
            ->assertDontSee('doctor.login');
    }

    public function test_doctor_registration_time_is_displayed_in_ist(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $doctor = Doctor::create([
            'name' => 'Dr. IST',
            'degree' => 'MBBS',
            'mobile_number' => '9876543212',
            'email' => 'ist@example.com',
            'city' => 'Kolkata',
            'state' => 'West Bengal',
            'is_active' => true,
        ]);
        $doctor->forceFill(['created_at' => '2026-12-01 00:30:00'])->saveQuietly();

        $this->actingAs($admin)->get(route('admin.doctors.index'))
            ->assertOk()
            ->assertSee('01 Dec 2026, 06:00 AM IST');
    }

    public function test_user_responses_are_hidden_until_view_responses_is_clicked(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $doctor = Doctor::create([
            'name' => 'Dr. Collapsed',
            'degree' => 'MBBS',
            'mobile_number' => '9876543213',
            'email' => 'collapsed@example.com',
            'city' => 'Pune',
            'state' => 'Maharashtra',
            'is_active' => true,
        ]);
        $question = Question::create([
            'question_text' => 'Collapsed response question',
            'answer_type' => 'text',
            'status' => 'active',
            'sort_order' => 1,
        ]);
        DoctorResponse::create([
            'doctor_id' => $doctor->id,
            'question_id' => $question->id,
            'answer' => ['Collapsed response answer'],
            'answered_at' => now(),
        ]);

        $response = $this->actingAs($admin)->get(route('admin.doctors.index'));
        $response->assertOk()
            ->assertSee('View Responses (1)')
            ->assertSee('id="responses-'.$doctor->id.'" class="responses-detail" hidden', false)
            ->assertSee('Collapsed response question')
            ->assertSee('Collapsed response answer');

        $html = $response->getContent();
        $this->assertLessThan(strpos($html, '<th>Action</th>'), strpos($html, '<th>Registered At</th>'));
    }

    public function test_excel_export_uses_questions_as_headers_and_answers_as_values(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $doctor = Doctor::create([
            'name' => 'Dr. Export',
            'degree' => 'MD',
            'mobile_number' => '9876543214',
            'email' => 'export@example.com',
            'city' => 'Surat',
            'state' => 'Gujarat',
            'is_active' => true,
        ]);
        $answeredQuestion = Question::create([
            'question_text' => 'Export question one',
            'answer_type' => 'text',
            'status' => 'active',
            'sort_order' => 1,
        ]);
        Question::create([
            'question_text' => 'Export question two',
            'answer_type' => 'text',
            'status' => 'inactive',
            'sort_order' => 2,
        ]);
        DoctorResponse::create([
            'doctor_id' => $doctor->id,
            'question_id' => $answeredQuestion->id,
            'answer' => ['Answer below header'],
            'answered_at' => now(),
        ]);

        $export = $this->actingAs($admin)->get(route('admin.responses.export'));
        $content = $export->streamedContent();
        $temporaryFile = tempnam(sys_get_temp_dir(), 'doctor-export-');
        file_put_contents($temporaryFile, $content);
        $workbook = IOFactory::load($temporaryFile);
        $sheet = $workbook->getActiveSheet();
        $headers = $sheet->rangeToArray('A1:'.$sheet->getHighestColumn().'1')[0];

        $this->assertContains('Case', $headers);
        $this->assertContains('Export question one', $headers);
        $this->assertContains('Export question two', $headers);
        $this->assertSame('Registered At (IST)', end($headers));
        $this->assertNotContains('Correct Answer', $headers);
        $this->assertNotContains('Answered At (IST)', $headers);
        $this->assertSame(2, $sheet->getHighestRow());

        $caseColumn = Coordinate::stringFromColumnIndex(array_search('Case', $headers, true) + 1);
        $this->assertSame('Case 1', $sheet->getCell($caseColumn.'2')->getValue());

        $questionColumn = Coordinate::stringFromColumnIndex(array_search('Export question one', $headers, true) + 1);
        $this->assertSame('Answer below header', $sheet->getCell($questionColumn.'2')->getValue());

        $workbook->disconnectWorksheets();
        unlink($temporaryFile);
    }

    public function test_admin_can_toggle_question_status_and_delete_doctor(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $question = Question::create([
            'question_text' => 'Toggle me',
            'answer_type' => 'text',
            'status' => 'active',
            'sort_order' => 1,
        ]);
        $doctor = Doctor::create([
            'name' => 'Dr. Delete Me',
            'degree' => 'Cardiology',
            'mobile_number' => '9876543210',
            'email' => 'delete@example.com',
            'city' => 'Jaipur',
            'state' => 'Rajasthan',
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.questions.toggle', $question))
            ->assertRedirect();
        $this->assertDatabaseHas('questions', ['id' => $question->id, 'status' => 'inactive']);

        $this->actingAs($admin)
            ->delete(route('admin.doctors.destroy', $doctor))
            ->assertRedirect();
        $this->assertDatabaseMissing('doctors', ['id' => $doctor->id]);
    }

    public function test_checkbox_question_keeps_submit_button_visible(): void
    {
        $doctor = Doctor::create([
            'name' => 'Dr. Checkbox',
            'degree' => 'MBBS',
            'mobile_number' => '9876543211',
            'email' => 'checkbox@example.com',
            'city' => 'Abu Road',
            'state' => 'Rajasthan',
            'is_active' => true,
        ]);
        Question::create([
            'question_text' => 'Select every applicable option',
            'answer_type' => 'checkbox',
            'options' => ['A', 'B', 'C'],
            'status' => 'active',
            'sort_order' => 1,
        ]);

        $this->withSession(['assessment_doctor_id' => $doctor->id, 'assessment_case_number' => 1])
            ->get(route('doctor.questions'))
            ->assertOk()
            ->assertSee('type="checkbox"', false)
            ->assertSee('Submit Answer');
    }

    public function test_case_questions_are_filtered_by_case_number_and_shown_in_admin_table(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);

        $this->actingAs($admin)->post(route('admin.questions.store'), [
            'case_number' => 2,
            'question_title' => 'Case 2 Title',
            'question_text' => 'Case 2 specific question',
            'answer_type' => 'text',
            'status' => 'active',
            'sort_order' => 1,
        ])->assertRedirect(route('admin.questions.index'));

        $this->assertDatabaseHas('questions', [
            'case_number' => 2,
            'question_title' => 'Case 2 Title',
            'question_text' => 'Case 2 specific question',
        ]);

        $doctor = Doctor::create([
            'name' => 'Dr. Case One',
            'degree' => 'MD',
            'mobile_number' => '9876543215',
            'email' => 'case1@example.com',
            'city' => 'Mumbai',
            'state' => 'Maharashtra',
            'selected_case' => 1,
            'is_active' => true,
        ]);

        $case1Question = Question::create([
            'case_number' => 1,
            'question_text' => 'Case 1 active question',
            'answer_type' => 'text',
            'status' => 'active',
            'sort_order' => 1,
        ]);

        $this->withSession(['assessment_doctor_id' => $doctor->id, 'assessment_case_number' => 1])
            ->get(route('doctor.questions'))
            ->assertOk()
            ->assertSee('Case 1 active question')
            ->assertDontSee('Case 2 specific question');

        $this->withSession(['assessment_doctor_id' => $doctor->id, 'assessment_case_number' => 1])
            ->post(route('doctor.questions.store', $case1Question), ['answer' => 'My Case 1 answer'])
            ->assertRedirect(route('doctor.questions'));

        $this->actingAs($admin)->get(route('admin.doctors.index'))
            ->assertOk()
            ->assertSee('Dr. Case One')
            ->assertSee('Case 1');

        $this->actingAs($admin)->get(route('admin.doctors.index', ['case' => 2]))
            ->assertOk()
            ->assertDontSee('Dr. Case One');
    }

    public function test_main_admin_can_create_case_three_and_use_it_across_questions_and_doctor_portal(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);

        $this->actingAs($admin)->post(route('admin.cases.store'), [
            'case_number' => 3,
            'title' => 'PCOS Ovulation Induction Case',
            'clinical_focus' => 'Individualized ovulation induction in PCOS.',
            'status' => 'active',
            'participant_instructions' => 'Review Case 3 carefully and answer all questions.',
            'participant_disclaimer' => 'Synthetic educational case 3.',
            'moderator_brief' => "Case 3 Moderator summary line 1.\n\nCase 3 Moderator summary line 2.",
            'slides' => [
                [
                    'label' => 'Case 3 Overview',
                    'heading' => 'Clinical Case 3',
                    'focus_text' => 'Individualized ovulation induction in PCOS.',
                    'paragraphs_text' => "29-year-old woman with oligomenorrhea.\nBMI 27 kg/m2.",
                    'table_col_1' => 'Test',
                    'table_col_2' => 'Value',
                    'table_rows_text' => "AMH | 6.4 ng/mL\nLH | 11.5 IU/L",
                    'points_text' => 'Ultrasound: Polycystic ovarian morphology.',
                    'note_text' => 'No contraindications noted.',
                ],
            ],
        ])->assertRedirect(route('admin.cases.index'));

        $this->assertDatabaseHas('case_studies', [
            'case_number' => 3,
            'title' => 'PCOS Ovulation Induction Case',
            'status' => 'active',
        ]);

        $this->actingAs($admin)->get(route('admin.questions.create'))
            ->assertOk()
            ->assertSee('Case 3');

        $this->actingAs($admin)->get(route('admin.doctors.index'))
            ->assertOk()
            ->assertSee('Case 3');

        $this->actingAs($admin)->post(route('admin.questions.store'), [
            'case_number' => 3,
            'question_title' => 'First-line induction',
            'question_text' => 'Which agent is first-line?',
            'answer_type' => 'text',
            'status' => 'active',
            'sort_order' => 1,
        ])->assertRedirect(route('admin.questions.index'));

        $doctor = Doctor::create([
            'name' => 'Dr. Case Three',
            'degree' => 'MD',
            'mobile_number' => '9876543219',
            'email' => 'case3@example.com',
            'city' => 'Delhi',
            'state' => 'Delhi',
            'is_active' => true,
        ]);

        $this->withSession(['assessment_doctor_id' => $doctor->id])
            ->get(route('doctor.cases'))
            ->assertOk()
            ->assertSee('PCOS Ovulation Induction Case')
            ->assertSee('Open Case 3');

        $this->withSession(['assessment_doctor_id' => $doctor->id])
            ->get(route('doctor.case.show', 3))
            ->assertOk()
            ->assertSee('CASE 3: PCOS Ovulation Induction Case')
            ->assertSee('6.4 ng/mL')
            ->assertSee('Review Case 3 carefully and answer all questions.');

        $case3Question = Question::where('case_number', 3)->firstOrFail();
        $this->withSession(['assessment_doctor_id' => $doctor->id, 'assessment_case_number' => 3])
            ->post(route('doctor.questions.store', $case3Question), ['answer' => 'Letrozole'])
            ->assertRedirect(route('doctor.questions'));

        $this->withSession(['assessment_doctor_id' => $doctor->id, 'assessment_case_number' => 3])
            ->get(route('doctor.questions'))
            ->assertOk()
            ->assertSee('MODERATOR BRIEF')
            ->assertSee('Case 3 Moderator summary line 1.');
    }
}
