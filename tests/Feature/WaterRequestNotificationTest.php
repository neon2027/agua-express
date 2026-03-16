<?php

use App\Models\Branch;
use App\Models\User;
use App\Models\WaterRequest;
use App\Notifications\NewWaterRequestNotification;
use App\Notifications\WaterRequestConfirmationNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;

uses(RefreshDatabase::class);

it('sends a branch notification when a water request is created', function () {
    Notification::fake();

    $branch = Branch::factory()->create(['email' => 'branch@test.com']);
    $user = User::factory()->create();

    $waterRequest = WaterRequest::factory()->create([
        'user_id' => $user->id,
        'branch_id' => $branch->id,
        'status' => 'pending',
    ]);

    $branch->notify(new NewWaterRequestNotification($waterRequest));

    Notification::assertSentTo($branch, NewWaterRequestNotification::class);
});

it('sends a confirmation notification to the user', function () {
    Notification::fake();

    $branch = Branch::factory()->create();
    $user = User::factory()->create();

    $waterRequest = WaterRequest::factory()->create([
        'user_id' => $user->id,
        'branch_id' => $branch->id,
    ]);

    $user->notify(new WaterRequestConfirmationNotification($waterRequest));

    Notification::assertSentTo($user, WaterRequestConfirmationNotification::class);
});

it('new water request notification mail contains order details', function () {
    $branch = Branch::factory()->create(['name' => 'Legazpi City']);
    $user = User::factory()->create(['name' => 'Juan dela Cruz']);

    $waterRequest = WaterRequest::factory()->create([
        'user_id' => $user->id,
        'branch_id' => $branch->id,
        'delivery_address' => '123 Mayon Street, Legazpi City',
        'quantity' => 3,
        'container_size' => '20L',
    ]);

    $notification = new NewWaterRequestNotification($waterRequest);
    $mail = $notification->toMail($branch);

    expect($mail->subject)->toContain('Legazpi City')
        ->and($mail->introLines)->toContain('You have a new water delivery request from **Juan dela Cruz**.');
});

it('confirmation notification mail contains branch and order details', function () {
    $branch = Branch::factory()->create(['name' => 'Daraga', 'phone' => '+63 52 480 0002']);
    $user = User::factory()->create(['name' => 'Maria Santos']);

    $waterRequest = WaterRequest::factory()->create([
        'user_id' => $user->id,
        'branch_id' => $branch->id,
        'quantity' => 2,
        'container_size' => '20L',
    ]);

    $notification = new WaterRequestConfirmationNotification($waterRequest);
    $mail = $notification->toMail($user);

    expect($mail->subject)->toContain('Received')
        ->and(implode(' ', $mail->introLines))->toContain('Daraga');
});
