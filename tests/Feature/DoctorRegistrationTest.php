<?php

namespace Tests\Feature;

use App\Models\Doctor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DoctorRegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_doctor_registration_form_is_displayed(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Doctor Registration')
            ->assertSee('Doctor Email ID')
            ->assertSee('Already registered?')
            ->assertSee('Login Here')
            ->assertDontSee('Your information is encrypted and strictly confidential.')
            ->assertSee(route('doctor.login'), false)
            ->assertSee('fertivision_logo.png')
            ->assertSee('ifs_logo.png')
            ->assertSee('logo.png')
            ->assertSee('meyer/favicon.png')
            ->assertSee('id="city" name="city" type="text"', false)
            ->assertDontSee('name="password"', false);
    }

    public function test_registered_doctor_can_login_again_with_email_only(): void
    {
        $doctor = Doctor::create([
            'name' => 'Dr. Return User',
            'degree' => 'MD',
            'mobile_number' => '9876543211',
            'email' => 'return@example.com',
            'city' => 'Delhi',
            'state' => 'Delhi',
            'is_active' => true,
        ]);

        $this->get(route('doctor.login'))
            ->assertOk()
            ->assertSee('Doctor Login')
            ->assertSee('Doctor Email ID')
            ->assertSee('New doctor?')
            ->assertSee('Register here')
            ->assertDontSee('Access is limited to registered, active doctors.')
            ->assertSee('name="email"', false)
            ->assertDontSee('name="password"', false);

        $this->post(route('doctor.login.store'), ['email' => 'RETURN@example.com'])
            ->assertRedirect(route('doctor.cases'))
            ->assertSessionHas('assessment_doctor_id', $doctor->id);

        $this->assertNotNull($doctor->fresh()->last_login_at);
    }

    public function test_duplicate_registration_redirects_to_login_with_email_prefilled(): void
    {
        Doctor::create([
            'name' => 'Dr. Existing',
            'degree' => 'MD',
            'mobile_number' => '9876543213',
            'email' => 'existing@example.com',
            'city' => 'Delhi',
            'state' => 'Delhi',
            'is_active' => true,
        ]);

        $this->post(route('doctors.store'), [
            'name' => 'Dr. Existing Again',
            'degree' => 'MD',
            'mobile_number' => '9876543214',
            'email' => 'EXISTING@example.com',
            'city' => 'Delhi',
            'state' => 'Delhi',
        ])
            ->assertRedirect(route('doctor.login'))
            ->assertSessionHasInput('email', 'existing@example.com')
            ->assertSessionHas('login_message', 'This email ID is already registered. Please log in to continue.');

        $this->get(route('doctor.login'))
            ->assertOk()
            ->assertSee('value="existing@example.com"', false)
            ->assertSee('This email ID is already registered. Please log in to continue.');

        $this->assertSame(1, Doctor::where('email', 'existing@example.com')->count());
    }

    public function test_unknown_or_inactive_doctor_cannot_login(): void
    {
        Doctor::create([
            'name' => 'Dr. Inactive',
            'degree' => 'MD',
            'mobile_number' => '9876543212',
            'email' => 'inactive@example.com',
            'city' => 'Delhi',
            'state' => 'Delhi',
            'is_active' => false,
        ]);

        $this->from(route('doctor.login'))
            ->post(route('doctor.login.store'), ['email' => 'inactive@example.com'])
            ->assertRedirect(route('doctor.login'))
            ->assertSessionHasErrors(['email' => 'This doctor account is inactive. Please contact the administrator.'])
            ->assertSessionMissing('assessment_doctor_id');

        $this->from(route('doctor.login'))
            ->post(route('doctor.login.store'), ['email' => 'missing@example.com'])
            ->assertRedirect(route('doctor.login'))
            ->assertSessionHasErrors(['email' => 'This email ID is not registered. Please register first.'])
            ->assertSessionMissing('assessment_doctor_id');

        $this->get(route('doctor.login'))
            ->assertOk()
            ->assertSee('class="login-error" role="alert"', false)
            ->assertSee('This email ID is not registered. Please register first.')
            ->assertSee('value="missing@example.com"', false);
    }

    public function test_valid_doctor_details_are_saved(): void
    {
        $response = $this->post(route('doctors.store'), [
            'name' => 'Dr. Ananya Sharma',
            'degree' => 'MBBS, MD',
            'mobile_number' => '+91 98765 43210',
            'email' => 'Ananya@example.com',
            'city' => 'Custom Town',
            'state' => 'Rajasthan',
        ]);

        $response->assertRedirect(route('doctor.cases'))
            ->assertSessionHas('assessment_doctor_id');

        $this->assertDatabaseHas(Doctor::class, [
            'name' => 'Dr. Ananya Sharma',
            'mobile_number' => '9876543210',
            'email' => 'ananya@example.com',
            'city' => 'Custom Town',
        ]);
    }

    public function test_invalid_doctor_details_are_rejected(): void
    {
        $this->from(route('doctors.create'))
            ->post(route('doctors.store'), [
                'name' => '1',
                'degree' => '',
                'mobile_number' => '12345',
                'email' => 'not-an-email',
                'city' => '9',
                'state' => 'Not a state',
            ])
            ->assertRedirect(route('doctors.create'))
            ->assertSessionHasErrors([
                'name',
                'degree',
                'mobile_number',
                'email',
                'city',
                'state',
            ]);

        $this->assertDatabaseEmpty('doctors');
    }
}
