<?php

namespace Tests\Feature;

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

        $this->withSession(['assessment_doctor_id' => $doctor->id])->get(route('doctor.questions'))
            ->assertOk()
            ->assertSee('Which value is normal?')
            ->assertSee('Submit Answer')
            ->assertDontSee('Hidden question');

        $response = $this->withSession(['assessment_doctor_id' => $doctor->id])
            ->post(route('doctor.questions.store', $question), ['answer' => 'Option B']);

        $response->assertRedirect(route('doctor.questions'));
        $this->assertTrue(DoctorResponse::firstOrFail()->is_correct);

        $this->withSession(['assessment_doctor_id' => $doctor->id])
            ->get(route('doctor.questions'))
            ->assertOk()
            ->assertSee('What is your next observation?')
            ->assertDontSee('Your answer')
            ->assertDontSee('Option B is the expected value.');

        $secondQuestion = Question::where('question_text', 'What is your next observation?')->firstOrFail();
        $this->withSession(['assessment_doctor_id' => $doctor->id])
            ->post(route('doctor.questions.store', $secondQuestion), ['answer' => 'Second answer'])
            ->assertRedirect(route('doctor.questions'));

        $this->withSession(['assessment_doctor_id' => $doctor->id])
            ->get(route('doctor.questions'))
            ->assertOk()
            ->assertSee('Assessment Complete')
            ->assertSee(route('doctors.create'), false);
    }

    public function test_sub_admin_cannot_access_question_management(): void
    {
        $subAdmin = User::factory()->create(['role' => 'sub_admin', 'is_active' => true]);

        $this->actingAs($subAdmin)->get(route('admin.questions.index'))->assertForbidden();
        $this->actingAs($subAdmin)->get(route('admin.settings.edit'))->assertForbidden();
        $this->actingAs($subAdmin)->get(route('admin.dashboard'))
            ->assertOk()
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
            ->assertSee('Active Questions')
            ->assertSee('Correct Answers')
            ->assertDontSee('Recent responses')
            ->assertDontSee('Total Doctors')
            ->assertDontSee('Total Responses');
        $this->actingAs($admin)->get(route('admin.doctors.index'))
            ->assertOk()
            ->assertSee('Specialty')
            ->assertSee('Phone Number')
            ->assertSee('Registered At')
            ->assertSee('Showing 0 to 0 of 0 doctors')
            ->assertSee('sweetalert2@11')
            ->assertDontSee('<th>Type</th>', false);
        $this->actingAs($admin)->get(route('admin.doctors.index', ['search' => 'Dr.']))
            ->assertOk()
            ->assertSee('Reset');
        $this->actingAs($admin)->get(route('admin.questions.index'))
            ->assertOk()
            ->assertSee('Dynamic questions')
            ->assertSee('status-switch')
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

        $this->assertContains('Export question one', $headers);
        $this->assertContains('Export question two', $headers);
        $this->assertSame('Registered At (IST)', end($headers));
        $this->assertNotContains('Correct Answer', $headers);
        $this->assertNotContains('Answered At (IST)', $headers);
        $this->assertSame(2, $sheet->getHighestRow());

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

        $this->withSession(['assessment_doctor_id' => $doctor->id])
            ->get(route('doctor.questions'))
            ->assertOk()
            ->assertSee('type="checkbox"', false)
            ->assertSee('Submit Answer');
    }
}
