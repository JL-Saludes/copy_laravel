<?php

use App\Models\Application;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('applicant can open the requirements page for a draft application', function () {
    $applicant = User::factory()->create();
    $application = Application::factory()
        ->for($applicant)
        ->draft()
        ->create();

    $response = $this->actingAs($applicant)
        ->get(route('applicant.documents.index', $application));

    $response->assertOk()
        ->assertViewIs('documents.index')
        ->assertSee('Admission Requirements');
});
