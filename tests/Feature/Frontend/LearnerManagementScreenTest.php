<?php

declare(strict_types=1);

use App\Domains\LearnerManagement\Models\Learner;
use App\Domains\School\Context\SchoolContext;
use App\Domains\School\Models\School;
use App\Livewire\LearnerManagement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(fn (): mixed => $this->withoutVite());

function learnerScreenActor(School $school, ?string $role = 'school_admin'): User
{
    $user = User::factory()->create();
    $user->schools()->attach($school);

    if ($role !== null) {
        grantSchoolRole($user, $school, $role);
    }
    app(SchoolContext::class)->set($school);
    Auth::login($user);

    return $user;
}

it('requires authentication for learner management', function (): void {
    $this->get('/app/learners')->assertRedirect('/login');
});

it('renders the learner screen for an authorised actor', function (): void {
    $school = School::factory()->create(['name' => 'Marondera School']);
    learnerScreenActor($school);

    $this->get('/app/learners')
        ->assertOk()
        ->assertSee('Learner management');
});

it('registers a learner through the screen', function (): void {
    $school = School::factory()->create();
    learnerScreenActor($school);

    Livewire::test(LearnerManagement::class)
        ->set('fullName', 'Tariro Moyo')
        ->call('create')
        ->assertSet('successMessage', 'Learner registered.');

    $this->assertDatabaseHas('learners', [
        'school_id' => $school->id,
        'full_name' => 'Tariro Moyo',
        'status' => 'registered',
    ]);
});

it('filters learners by search term', function (): void {
    $school = School::factory()->create();
    learnerScreenActor($school);

    $offering = null;
    foreach (['Alpha Learner', 'Beta Learner'] as $name) {
        Learner::factory()->for($school)->create(['full_name' => $name]);
    }

    Livewire::test(LearnerManagement::class)
        ->set('search', 'Alpha')
        ->assertSee('Alpha Learner')
        ->assertDontSee('Beta Learner');
});
