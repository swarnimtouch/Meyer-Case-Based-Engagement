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

        Question::create([
            'case_number' => 1,
            'question_text' => 'Hidden question', 'answer_type' => 'text',
            'status' => 'inactive', 'sort_order' => 99,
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
            ->assertSee('Diminished Ovarian Reserve in a Young Woman Before Her First IVF Cycle')
            ->assertSee('Open Case 1');

        $caseOnePage = $this->withSession(['assessment_doctor_id' => $doctor->id])
            ->get(route('doctor.case.show', 1))
            ->assertOk()
            ->assertSee('id="fullscreenToggleBtn"', false)
            ->assertSee('id="backToCasesBtn" hidden style="display:none"', false)
            ->assertSee('const showPrev = currentIndex >= 2;', false)
            ->assertSee('href="'.route('doctor.case.show', 1).'" class="btn-prev btn-case-view" id="backToCasesBtn"', false)
            ->assertSee('<span>View Case 1</span>', false)
            ->assertDontSee('<span>Cases</span>', false)
            ->assertDontSee('fa-folder-open')
            ->assertDontSee('fa-arrow-right-arrow-left')
            ->assertSee('card-bottom-brand--with-switch')
            ->assertSee('href="'.route('doctor.case.show', 1).'" class="btn-prev btn-case-view" id="qaBackToCasesBtn"', false)
            ->assertSee('class="case-section-woman-icon"', false)
            ->assertDontSee('fa-solid fa-user-injured')
            ->assertSee('sweetalert2@11')
            ->assertSee('Swal.fire', false)
            ->assertSee('Your submitted responses are already saved.')
            ->assertSee("confirmButtonText: 'Switch Case'", false)
            ->assertSee("cancelButtonText: 'Stay Here'", false)
            ->assertSee('data-case-number="2"', false)
            ->assertSee('data-case-label="Case Study 2"', false)
            ->assertSee('View Case Study 2')
            ->assertSee('CASE 1: Diminished Ovarian Reserve in a Young Woman Before Her First IVF Cycle')
            ->assertSee('Patient profile')
            ->assertSee('Relevant clinical details:')
            ->assertSee('0.78 ng/mL')
            ->assertSee('48 million/mL')
            ->assertSee('Female reproductive tract assessment')
            ->assertSee('Review the case and answer all clinical questions and MCQs.')
            ->assertSee('Start Question')
            ->assertDontSee('Questions for participants')
            ->assertDontSee('Clinical Question 1');

        $caseOneHtml = $caseOnePage->getContent();
        $qaPos = strpos($caseOneHtml, 'id="qaStageWrap"');
        $backPos = strpos($caseOneHtml, 'id="backToCasesBtn"');
        $this->assertNotFalse($backPos);
        $this->assertNotFalse($qaPos);
        $this->assertLessThan($qaPos, $backPos);

        CaseStudy::create([
            'case_number' => 99,
            'title' => 'Future Case',
            'status' => 'coming_soon',
        ]);

        $this->withSession(['assessment_doctor_id' => $doctor->id])
            ->get(route('doctor.case.show', 99))
            ->assertRedirect(route('doctor.cases'));

        $caseOneQuestions = Question::where('case_number', 1)
            ->where('status', 'active')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
        $this->assertCount(4, $caseOneQuestions);
        [$mcq1, $mcq2, $mcq3, $openEnded] = $caseOneQuestions->all();

        $this->withSession(['assessment_doctor_id' => $doctor->id, 'assessment_case_number' => 1])
            ->get(route('doctor.questions'))
            ->assertOk()
            ->assertSee('id="fullscreenToggleBtn"', false)
            ->assertSee('id="qaBackToCasesBtn"', false)
            ->assertSee('<span>View Case 1</span>', false)
            ->assertDontSee('fa-arrow-right-arrow-left')
            ->assertSee('MCQ 1')
            ->assertSee('POSEIDON classification')
            ->assertSee('id="qaPreviousBtn"', false)
            ->assertSee('hidden style="display:none"', false)
            ->assertSee('<span id="qaSubmitLabel">Next</span>', false)
            ->assertSee('View Case Study 2')
            ->assertDontSee('<span id="qaSubmitLabel">Submit Answer</span>', false)
            ->assertDontSee('Hidden question');

        $resp1 = $this->withSession(['assessment_doctor_id' => $doctor->id, 'assessment_case_number' => 1])
            ->postJson(route('doctor.questions.store', $mcq1), ['answer' => 'C. Group 3']);
        $resp1->assertOk()
            ->assertJson([
                'answered' => 1,
                'total' => 4,
                'is_complete' => false,
            ])
            ->assertJsonMissing(['is_correct' => true])
            ->assertJsonPath('next_question.question_title', 'MCQ 2');
        $this->assertTrue(DoctorResponse::where('question_id', $mcq1->id)->firstOrFail()->is_correct);

        $resp2 = $this->withSession(['assessment_doctor_id' => $doctor->id, 'assessment_case_number' => 1])
            ->postJson(route('doctor.questions.store', $mcq2), ['answer' => 'D. No, because only one Bologna criterion is currently documented.']);
        $resp2->assertOk()
            ->assertJson(['answered' => 2, 'total' => 4, 'is_complete' => false])
            ->assertJsonPath('next_question.question_title', 'MCQ 3');
        $this->assertTrue(DoctorResponse::where('question_id', $mcq2->id)->firstOrFail()->is_correct);

        $resp3 = $this->withSession(['assessment_doctor_id' => $doctor->id, 'assessment_case_number' => 1])
            ->postJson(route('doctor.questions.store', $mcq3), ['answer' => 'A. Higher oocyte yield, improved fertilization rate and an increased number of high-quality embryos.']);
        $resp3->assertOk()
            ->assertJson(['answered' => 3, 'total' => 4, 'is_complete' => false])
            ->assertJsonPath('next_question.question_title', 'Open-ended clinical question');
        $this->assertTrue(DoctorResponse::where('question_id', $mcq3->id)->firstOrFail()->is_correct);

        $this->withSession(['assessment_doctor_id' => $doctor->id, 'assessment_case_number' => 1])
            ->get(route('doctor.questions'))
            ->assertOk()
            ->assertSee('Open-ended clinical question')
            ->assertDontSee('Open-ended clinical question for Case 1')
            ->assertSee('how would you assess her reproductive potential')
            ->assertSee('<span id="qaSubmitLabel">Submit Answer</span>', false)
            ->assertSee('id="qaPreviousBtn"', false)
            ->assertDontSee('id="qaPreviousBtn" hidden', false)
            ->assertDontSee('Your answer')
            ->assertDontSee('class="feedback-status"', false)
            ->assertSee('id="qaBackToCasesBtn"', false)
            ->assertSee('<span>View Case 1</span>', false);

        $this->withSession(['assessment_doctor_id' => $doctor->id, 'assessment_case_number' => 1])
            ->post(route('doctor.questions.store', $openEnded), ['answer' => 'DOR in a younger patient; proceed to IVF after counseling.'])
            ->assertRedirect(route('doctor.questions'));

        $this->withSession(['assessment_doctor_id' => $doctor->id, 'assessment_case_number' => 1])
            ->get(route('doctor.questions'))
            ->assertOk()
            ->assertDontSee('MODERATOR BRIEF')
            ->assertDontSee('MCQ 1')
            ->assertSee('body:has(#thankYouBanner.visible) .register-card.case-card', false)
            ->assertSee('class="success-banner visible"', false)
            ->assertSee('Thank You, Dr. Test')
            ->assertSee('Thank you for submitting your response. Please proceed to the next case study.')
            ->assertSee('Next Case')
            ->assertSee(route('doctor.case.show', 2), false)
            ->assertSessionHas('assessment_doctor_id', $doctor->id);
    }

    public function test_case_two_content_multitable_mcqs_and_open_ended_flow(): void
    {
        $doctor = Doctor::create([
            'name' => 'Dr. Case Two', 'degree' => 'MD', 'mobile_number' => '9876543222',
            'email' => 'casetwo@example.com', 'city' => 'Mumbai', 'state' => 'Maharashtra',
            'is_active' => true,
        ]);

        $caseTwoPage = $this->withSession(['assessment_doctor_id' => $doctor->id])
            ->get(route('doctor.case.show', 2))
            ->assertOk()
            ->assertSee('CASE 2: Unexpected Poor Ovarian Response Despite Apparently Adequate Ovarian Reserve')
            ->assertSee('class="case-section-woman-icon"', false)
            ->assertDontSee('fa-solid fa-user-injured')
            ->assertSee('data-case-label="Case Study 1"', false)
            ->assertSee('View Case Study 1')
            ->assertSee('Before IVF 1')
            ->assertSee('Before IVF 2')
            ->assertSee('Current')
            ->assertSee('IVF Cycle 1')
            ->assertSee('IVF Cycle 2')
            ->assertSee('clinical-table--multi')
            ->assertSee('border-right: 1px solid #e2e7ef', false)
            ->assertSee('Six follicles 10–12 mm')
            ->assertSee('Review the case and answer all clinical questions and MCQs.')
            ->assertDontSee('Questions for participants')
            ->assertDontSee('Clinical Question 1');

        $this->withSession(['assessment_doctor_id' => $doctor->id])
            ->get(route('doctor.cases'))
            ->assertOk()
            ->assertSee('data-case-switch-confirm="true"', false)
            ->assertSee('data-case-label="Case Study 1"', false);

        $caseTwoHtml = $caseTwoPage->getContent();
        $tablePos = strpos($caseTwoHtml, 'Before IVF 1');
        $amhNotePos = strpos($caseTwoHtml, 'All AMH measurements were performed using the Roche Elecsys AMH Plus assay');
        $tshNotePos = strpos($caseTwoHtml, 'TSH was 2.0 mIU/L and prolactin was 14 ng/mL.');
        $this->assertNotFalse($tablePos);
        $this->assertNotFalse($amhNotePos);
        $this->assertNotFalse($tshNotePos);
        $this->assertLessThan($amhNotePos, $tablePos);
        $this->assertLessThan($tshNotePos, $amhNotePos);

        $caseTwoQuestions = Question::where('case_number', 2)
            ->where('status', 'active')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
        $this->assertCount(4, $caseTwoQuestions);
        [$mcq1, $mcq2, $mcq3, $openEnded] = $caseTwoQuestions->all();

        $this->withSession(['assessment_doctor_id' => $doctor->id, 'assessment_case_number' => 2])
            ->postJson(route('doctor.questions.store', $mcq1), ['answer' => 'A. Group 1a'])
            ->assertOk()
            ->assertJson(['answered' => 1, 'total' => 4, 'is_complete' => false])
            ->assertJsonPath('next_question.question_title', 'MCQ 2');
        $this->assertTrue(DoctorResponse::where('question_id', $mcq1->id)->firstOrFail()->is_correct);

        $this->withSession(['assessment_doctor_id' => $doctor->id, 'assessment_case_number' => 2])
            ->postJson(route('doctor.questions.store', $mcq2), ['answer' => 'B. A high proportion of the baseline antral follicle cohort resulted in retrieved oocytes, indicating optimal ovarian sensitivity.'])
            ->assertOk()
            ->assertJson(['answered' => 2, 'total' => 4, 'is_complete' => false])
            ->assertJsonPath('next_question.question_title', 'MCQ 3');
        $this->assertFalse(DoctorResponse::where('question_id', $mcq2->id)->firstOrFail()->is_correct);

        $this->withSession(['assessment_doctor_id' => $doctor->id, 'assessment_case_number' => 2])
            ->postJson(route('doctor.questions.store', $mcq3), ['answer' => 'A. Increased oocyte yield, higher peak estradiol levels and improvements in selected embryological parameters.'])
            ->assertOk()
            ->assertJson(['answered' => 3, 'total' => 4, 'is_complete' => false])
            ->assertJsonPath('next_question.question_title', 'Open-ended clinical question');
        $this->assertTrue(DoctorResponse::where('question_id', $mcq3->id)->firstOrFail()->is_correct);

        $this->withSession(['assessment_doctor_id' => $doctor->id, 'assessment_case_number' => 2])
            ->get(route('doctor.questions'))
            ->assertOk()
            ->assertSee('Open-ended clinical question')
            ->assertDontSee('for Case 2')
            ->assertSee('repeated low oocyte yield following IVF stimulation')
            ->assertSee('<span id="qaSubmitLabel">Submit Answer</span>', false);

        $this->withSession(['assessment_doctor_id' => $doctor->id, 'assessment_case_number' => 2])
            ->postJson(route('doctor.questions.store', $openEnded), ['answer' => 'POSEIDON Group 1a suboptimal responder.'])
            ->assertOk()
            ->assertJson(['answered' => 4, 'total' => 4, 'is_complete' => true]);

        $this->withSession(['assessment_doctor_id' => $doctor->id, 'assessment_case_number' => 2])
            ->get(route('doctor.questions'))
            ->assertOk()
            ->assertSee('Thank you for submitting your response. Please proceed to the next case study.')
            ->assertSee('Next Case')
            ->assertSee(route('doctor.case.show', 1), false);

        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $this->actingAs($admin)->get(route('admin.doctors.index'))
            ->assertOk()
            ->assertSee('Correct</span>', false)
            ->assertSee('Incorrect</span>', false)
            ->assertSee('Correct Answer:</strong>', false)
            ->assertSee('A. A relatively low proportion of the baseline antral follicle cohort resulted in retrieved oocytes, suggesting suboptimal ovarian responsiveness to stimulation.')
            ->assertSee('Subjective</span>', false);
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
            ->assertSee('Last Login At')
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
            ->assertSee('Showing 1 to 8 of 8 questions');
        $this->actingAs($admin)->get(route('admin.settings.edit'))->assertOk()->assertSee('Project title')->assertSee('meyer/favicon.png');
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
        $this->assertContains('Last Login At (IST)', $headers);
        $this->assertSame('Last Login At (IST)', end($headers));
        $this->assertNotContains('Correct Answer', $headers);
        $this->assertNotContains('Answered At (IST)', $headers);
        $this->assertNotContains('Result', $headers);
        $this->assertNotContains('Explanation', $headers);
        $workbook->disconnectWorksheets();
        unlink($temporaryFile);
    }

    public function test_admin_and_doctor_login_pages_are_separate(): void
    {
        $this->get(route('admin.login'))
            ->assertOk()
            ->assertSee('Admin Portal Login')
            ->assertDontSee('doctor.login');

        $this->get(route('doctor.login'))
            ->assertOk()
            ->assertSee('Doctor Login')
            ->assertDontSee('Admin Portal Login');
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
        $doctor->forceFill([
            'created_at' => '2026-12-01 00:30:00',
            'last_login_at' => '2026-12-02 04:00:00',
        ])->saveQuietly();

        $this->actingAs($admin)->get(route('admin.doctors.index'))
            ->assertOk()
            ->assertSee('01 Dec 2026, 06:00 AM IST')
            ->assertSee('02 Dec 2026, 09:30 AM IST');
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
        $this->assertLessThan(strpos($html, '<th>Last Login At</th>'), strpos($html, '<th>Registered At</th>'));
        $this->assertLessThan(strpos($html, '<th>Action</th>'), strpos($html, '<th>Last Login At</th>'));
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
        $this->assertContains('Registered At (IST)', $headers);
        $this->assertSame('Last Login At (IST)', end($headers));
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

    public function test_previous_question_answer_can_be_reopened_and_updated_before_final_submit(): void
    {
        $doctor = Doctor::create([
            'name' => 'Dr. Edit Previous',
            'degree' => 'MD',
            'mobile_number' => '9876543277',
            'email' => 'edit-previous@example.com',
            'city' => 'Delhi',
            'state' => 'Delhi',
            'selected_case' => 1,
            'is_active' => true,
        ]);

        $questions = Question::where('case_number', 1)
            ->where('status', 'active')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
        $firstQuestion = $questions->firstOrFail();
        $firstAnswer = $firstQuestion->options[0];
        $editedAnswer = $firstQuestion->options[1];

        $this->withSession(['assessment_doctor_id' => $doctor->id, 'assessment_case_number' => 1])
            ->postJson(route('doctor.questions.store', $firstQuestion), ['answer' => $firstAnswer])
            ->assertOk()
            ->assertJsonPath('next_question.id', $questions[1]->id);

        $this->withSession(['assessment_doctor_id' => $doctor->id, 'assessment_case_number' => 1])
            ->get(route('doctor.questions'))
            ->assertOk()
            ->assertSee('id="qaPreviousBtn"', false)
            ->assertDontSee('id="qaPreviousBtn" hidden', false)
            ->assertSee('previousBtn.addEventListener', false)
            ->assertSee($firstAnswer);

        $questionPage = $this->withSession(['assessment_doctor_id' => $doctor->id, 'assessment_case_number' => 1])
            ->get(route('doctor.questions'));
        $questionHtml = $questionPage->getContent();
        $this->assertLessThan(strpos($questionHtml, 'id="qaPreviousBtn"'), strpos($questionHtml, 'id="qaBackToCasesBtn"'));
        $this->assertLessThan(strpos($questionHtml, 'id="qaSubmitBtn"'), strpos($questionHtml, 'id="qaPreviousBtn"'));

        $this->withSession(['assessment_doctor_id' => $doctor->id, 'assessment_case_number' => 1])
            ->postJson(route('doctor.questions.store', $firstQuestion), ['answer' => $editedAnswer])
            ->assertOk()
            ->assertJsonPath('next_question.id', $questions[1]->id);

        $this->assertSame(1, DoctorResponse::where('doctor_id', $doctor->id)->where('question_id', $firstQuestion->id)->count());
        $this->assertSame([$editedAnswer], DoctorResponse::where('doctor_id', $doctor->id)->where('question_id', $firstQuestion->id)->firstOrFail()->answer);
    }

    public function test_checkbox_question_keeps_submit_button_visible(): void
    {
        Question::where('case_number', 1)->delete();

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

    public function test_completed_case_can_be_retaken_without_removing_other_case_answers(): void
    {
        $doctor = Doctor::create([
            'name' => 'Dr. Retake',
            'degree' => 'MD',
            'mobile_number' => '9876543299',
            'email' => 'retake@example.com',
            'city' => 'Delhi',
            'state' => 'Delhi',
            'selected_case' => 1,
            'is_active' => true,
        ]);

        $caseOneQuestions = Question::where('case_number', 1)->where('status', 'active')->get();
        $caseTwoQuestion = Question::where('case_number', 2)->where('status', 'active')->firstOrFail();

        foreach ($caseOneQuestions as $question) {
            DoctorResponse::create([
                'doctor_id' => $doctor->id,
                'question_id' => $question->id,
                'case_number' => 1,
                'answer' => ['Previous answer'],
                'answered_at' => now(),
            ]);
        }

        $caseTwoResponse = DoctorResponse::create([
            'doctor_id' => $doctor->id,
            'question_id' => $caseTwoQuestion->id,
            'case_number' => 2,
            'answer' => ['Keep this answer'],
            'answered_at' => now(),
        ]);

        $this->withSession(['assessment_doctor_id' => $doctor->id])
            ->get(route('doctor.case.show', 1))
            ->assertOk()
            ->assertSee('Retake Assessment')
            ->assertSee(route('doctor.case.retake', 1), false);

        $this->withSession(['assessment_doctor_id' => $doctor->id, 'assessment_case_number' => 1])
            ->post(route('doctor.case.retake', 1))
            ->assertRedirect(route('doctor.questions'))
            ->assertSessionHas('assessment_doctor_id', $doctor->id)
            ->assertSessionHas('assessment_case_number', 1);

        $this->assertSame(0, DoctorResponse::where('doctor_id', $doctor->id)->where('case_number', 1)->count());
        $this->assertDatabaseHas('doctor_responses', ['id' => $caseTwoResponse->id]);

        $this->withSession(['assessment_doctor_id' => $doctor->id, 'assessment_case_number' => 1])
            ->get(route('doctor.questions'))
            ->assertOk()
            ->assertSee($caseOneQuestions->first()->question_text)
            ->assertSee('Question 1 of '.$caseOneQuestions->count());
    }

    public function test_finishing_both_cases_shows_final_message_and_ok_returns_to_registration(): void
    {
        $doctor = Doctor::create([
            'name' => 'Dr. Both Complete',
            'degree' => 'MD',
            'mobile_number' => '9876543288',
            'email' => 'both-complete@example.com',
            'city' => 'Delhi',
            'state' => 'Delhi',
            'selected_case' => 2,
            'is_active' => true,
        ]);

        $questions = Question::whereIn('case_number', [1, 2])
            ->where('status', 'active')
            ->get();

        foreach ($questions as $question) {
            DoctorResponse::create([
                'doctor_id' => $doctor->id,
                'question_id' => $question->id,
                'case_number' => $question->case_number,
                'answer' => ['Completed answer'],
                'answered_at' => now(),
            ]);
        }

        $this->withSession(['assessment_doctor_id' => $doctor->id, 'assessment_case_number' => 2])
            ->get(route('doctor.questions'))
            ->assertOk()
            ->assertSee('Thank you for completing the case-based questions and submitting your responses.')
            ->assertSee('We appreciate your time and commitment.')
            ->assertSee('id="thankYouOkBtn" href="'.route('doctors.create').'">OK</a>', false);
    }

    public function test_case_questions_are_filtered_by_case_number_and_shown_in_admin_table(): void
    {
        Question::where('case_number', 1)->delete();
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
