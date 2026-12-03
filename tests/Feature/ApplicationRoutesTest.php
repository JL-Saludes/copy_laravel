<?php

use App\Models\Program;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('admin can view the application form', function () {
    $program = Program::factory()->create();
    $admin = User::factory()->admin()->create();

    $response = $this->actingAs($admin)->get('/applicant/application/create');

    $response->assertOk()
        ->assertViewIs('apply')
        ->assertSee($program->name);
});

test('admin can submit an application', function () {
    $program = Program::factory()->create();
    $admin = User::factory()->admin()->create();

    $response = $this->actingAs($admin)->post('/applicant/application', [
        'program_id' => $program->id,
        'first_name' => 'Avery',
        'middle_name' => '',
        'last_name' => 'Santos',
        'birth_date' => now()->subYears(17)->toDateString(),
        'sex' => 'female',
        'contact_number' => '09123456789',
        'address' => 'Sample address',
        'last_school_attended' => 'Sample High School',
        'general_average' => 90,
    ]);

    $response->assertRedirect(route('admin.dashboard'));
    $this->assertDatabaseHas('applications', [
        'user_id' => $admin->id,
        'program_id' => $program->id,
        'first_name' => 'Avery',
        'status' => 'submitted',
    ]);
});

test('the not found page is rendered for missing routes', function () {
    config(['app.debug' => false]);

    $response = $this->get('/missing-page');

    $response->assertNotFound()
        ->assertSee('Page Not Found')
        ->assertSee('404');
});

test('the forbidden page is rendered for unauthorized roles', function () {
    config(['app.debug' => false]);
    $applicant = User::factory()->create();

    $response = $this->actingAs($applicant)->get('/admin/dashboard');

    $response->assertForbidden()
        ->assertSee('Access Denied')
        ->assertSee('403');
});
