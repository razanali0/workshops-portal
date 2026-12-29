<?php

use App\Models\Workshop;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

/**
 * @param  array<string, mixed>  $overrides
 * @return array<string, mixed>
 */
function validWorkshopData(array $overrides = []): array
{
    return array_merge([
        'title' => 'Intro to Laravel Testing',
        'category' => 'Web Development',
        'trainer' => 'Dr. Test Trainer',
        'date' => now()->addWeek()->format('Y-m-d'),
        'seats' => 20,
        'location' => 'IT Faculty - Lab 2',
        'description' => 'A practical session about writing feature tests in Laravel.',
    ], $overrides);
}

it('shows the create workshop form', function () {
    $this->get(route('workshops.create'))
        ->assertOk()
        ->assertSee('Add a New Workshop')
        ->assertSee('name="_token"', false);
});

it('stores a valid workshop and redirects to its details page', function () {
    $response = $this->post(route('workshops.store'), validWorkshopData());

    $workshop = Workshop::where('title', 'Intro to Laravel Testing')->firstOrFail();

    $response->assertRedirect(route('workshops.show', $workshop))
        ->assertSessionHas('success');

    expect($workshop->seats)->toBe(20);
});

it('limits lab workshops to 25 seats', function () {
    $this->post(route('workshops.store'), validWorkshopData(['location' => 'IT Faculty - Lab 7', 'seats' => 26]))
        ->assertSessionHasErrors(['seats' => 'The selected location allows a maximum of 25 seats.']);

    $this->post(route('workshops.store'), validWorkshopData(['location' => 'IT Faculty - Lab 7', 'seats' => 25]))
        ->assertSessionHasNoErrors();
});

it('limits hall workshops to 50 seats', function () {
    $this->post(route('workshops.store'), validWorkshopData(['location' => 'IT Faculty - Hall 103', 'seats' => 51]))
        ->assertSessionHasErrors(['seats' => 'The selected location allows a maximum of 50 seats.']);

    $this->post(route('workshops.store'), validWorkshopData(['location' => 'IT Faculty - Hall 103', 'seats' => 50]))
        ->assertSessionHasNoErrors();
});

it('only accepts locations from the IT Faculty list', function () {
    $this->post(route('workshops.store'), validWorkshopData(['location' => 'Lab 13']))
        ->assertSessionHasErrors('location');

    $this->post(route('workshops.store'), validWorkshopData(['location' => '']))
        ->assertSessionHasErrors('location');

    expect(Workshop::count())->toBe(0);
});

it('rejects invalid data, keeps the old input and saves nothing', function () {
    $this->from(route('workshops.create'))
        ->post(route('workshops.store'), validWorkshopData([
            'title' => 'abc',
            'category' => 'Cooking',
            'date' => now()->subDay()->format('Y-m-d'),
            'seats' => -5,
            'description' => '',
        ]))
        ->assertRedirect(route('workshops.create'))
        ->assertSessionHasErrors(['title', 'category', 'date', 'seats', 'description'])
        ->assertSessionHasInput('trainer', 'Dr. Test Trainer');

    expect(Workshop::count())->toBe(0);
});
