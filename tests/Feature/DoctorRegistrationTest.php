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
            ->assertSee('fertivision_logo.png')
            ->assertSee('ifs_logo.png')
            ->assertSee('logo.png')
            ->assertSee('id="city" name="city" type="text"', false)
            ->assertDontSee('name="password"', false);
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
