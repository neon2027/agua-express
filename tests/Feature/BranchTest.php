<?php

use App\Models\Branch;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('shows active branches on the welcome page', function () {
    Branch::factory()->count(3)->create(['is_active' => true]);
    Branch::factory()->inactive()->create();

    $this->get('/')
        ->assertSuccessful()
        ->assertViewHas('branches', fn ($branches) => $branches->count() === 3);
});

it('does not show inactive branches on welcome page', function () {
    $active = Branch::factory()->create(['is_active' => true]);
    Branch::factory()->inactive()->create();

    $this->get('/')
        ->assertSuccessful()
        ->assertViewHas('branches', fn ($branches) => $branches->every(
            fn ($b) => (bool) $b->is_active === true
        ));
});

it('generates a correct google maps url', function () {
    $branch = Branch::factory()->create([
        'latitude' => 13.13906,
        'longitude' => 123.74375,
    ]);

    expect($branch->googleMapsUrl())
        ->toContain('13.13906')
        ->toContain('123.74375')
        ->toContain('google.com/maps');
});

it('orders branches by name on the welcome page', function () {
    Branch::factory()->create(['name' => 'Tabaco City Branch', 'is_active' => true]);
    Branch::factory()->create(['name' => 'Aguaville Daraga', 'is_active' => true]);
    Branch::factory()->create(['name' => 'Aquawell Legazpi', 'is_active' => true]);

    $this->get('/')
        ->assertSuccessful()
        ->assertViewHas('branches', fn ($branches) => $branches->first()->name === 'Aguaville Daraga');
});
