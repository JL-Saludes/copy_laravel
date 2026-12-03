<?php

use App\Models\Application;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('applicant without an application sees the start link', function () {
    $applicant = User::factory()->create();

    $response = $this->actingAs($applicant)->get(route('applicant.dashboard'));

    $response->assertOk()
        ->assertSee('You have not started your application yet.')
        ->assertSee(route('applicant.application.create'));
});

test('applicant with a draft sees application details and requirements link', function () {
    $applicant = User::factory()->create();
    $application = Application::factory()
        ->for($applicant)
        ->draft()
        ->create();

    $response = $this->actingAs($applicant)->get(route('applicant.dashboard'));

    $response->assertOk()
        ->assertSee($application->reference_no)
        ->assertSee('Upload Requirements');
});
