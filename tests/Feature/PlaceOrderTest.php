<?php

use App\Models\Branch;
use App\Models\Product;
use App\Models\User;
use App\Models\WaterRequest;
use App\Notifications\NewWaterRequestNotification;
use App\Notifications\WaterRequestConfirmationNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Livewire\Livewire;

uses(RefreshDatabase::class);

it('requires authentication to access the place order page', function () {
    $this->get(route('orders.create'))->assertRedirect(route('login'));
});

it('renders the place order page for authenticated users', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('orders.create'))
        ->assertSuccessful();
});

it('places an order and creates water request with order items', function () {
    Notification::fake();

    $user = User::factory()->create();
    $branch = Branch::factory()->create(['is_active' => true]);
    $product = Product::factory()->create(['price' => 80.00, 'is_available' => true]);

    Livewire::actingAs($user)
        ->test('pages::place-order')
        ->set('branchId', $branch->id)
        ->set('deliveryAddress', '123 Rizal St, Legazpi City, Albay')
        ->set("quantities.{$product->id}", 2)
        ->call('placeOrder');

    expect(WaterRequest::count())->toBe(1);

    $request = WaterRequest::first();
    expect($request->user_id)->toBe($user->id)
        ->and($request->branch_id)->toBe($branch->id)
        ->and($request->delivery_address)->toBe('123 Rizal St, Legazpi City, Albay')
        ->and($request->orderItems()->count())->toBe(1);

    $item = $request->orderItems()->first();
    expect($item->product_id)->toBe($product->id)
        ->and($item->quantity)->toBe(2)
        ->and((float) $item->unit_price)->toBe(80.00);
});

it('sends notifications when an order is placed', function () {
    Notification::fake();

    $user = User::factory()->create();
    $branch = Branch::factory()->create(['is_active' => true]);
    $product = Product::factory()->create(['is_available' => true]);

    Livewire::actingAs($user)
        ->test('pages::place-order')
        ->set('branchId', $branch->id)
        ->set('deliveryAddress', '456 Penaranda St, Daraga, Albay')
        ->set("quantities.{$product->id}", 1)
        ->call('placeOrder');

    Notification::assertSentTo($branch, NewWaterRequestNotification::class);
    Notification::assertSentTo($user, WaterRequestConfirmationNotification::class);
});

it('validates that a branch is required', function () {
    $user = User::factory()->create();
    $product = Product::factory()->create(['is_available' => true]);

    Livewire::actingAs($user)
        ->test('pages::place-order')
        ->set('deliveryAddress', '789 Santos Ave, Tabaco City, Albay')
        ->set("quantities.{$product->id}", 1)
        ->call('placeOrder')
        ->assertHasErrors(['branchId']);

    expect(WaterRequest::count())->toBe(0);
});

it('validates that a delivery address is required', function () {
    $user = User::factory()->create();
    $branch = Branch::factory()->create(['is_active' => true]);
    $product = Product::factory()->create(['is_available' => true]);

    Livewire::actingAs($user)
        ->test('pages::place-order')
        ->set('branchId', $branch->id)
        ->set("quantities.{$product->id}", 1)
        ->call('placeOrder')
        ->assertHasErrors(['deliveryAddress']);
});

it('shows an error when no products are selected', function () {
    $user = User::factory()->create();
    $branch = Branch::factory()->create(['is_active' => true]);
    Product::factory()->create(['is_available' => true]);

    Livewire::actingAs($user)
        ->test('pages::place-order')
        ->set('branchId', $branch->id)
        ->set('deliveryAddress', '100 Main St, Legazpi City, Albay')
        ->call('placeOrder')
        ->assertHasErrors(['quantities']);

    expect(WaterRequest::count())->toBe(0);
});

it('redirects to dashboard after successful order', function () {
    Notification::fake();

    $user = User::factory()->create();
    $branch = Branch::factory()->create(['is_active' => true]);
    $product = Product::factory()->create(['is_available' => true]);

    Livewire::actingAs($user)
        ->test('pages::place-order')
        ->set('branchId', $branch->id)
        ->set('deliveryAddress', '5 Rosario St, Guinobatan, Albay')
        ->set("quantities.{$product->id}", 1)
        ->call('placeOrder')
        ->assertRedirect(route('dashboard'));
});
