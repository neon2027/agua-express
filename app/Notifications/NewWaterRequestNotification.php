<?php

namespace App\Notifications;

use App\Models\WaterRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Sent to the branch email when a new water delivery request is submitted.
 */
class NewWaterRequestNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public readonly WaterRequest $waterRequest) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $request = $this->waterRequest;
        $user = $request->user;
        $branch = $request->branch;

        return (new MailMessage)
            ->subject("🚰 New Water Delivery Request — {$branch->name}")
            ->greeting("Hello, {$branch->name} Team!")
            ->line("You have a new water delivery request from **{$user->name}**.")
            ->line("**Order Details:**")
            ->line("• Customer: {$user->name} ({$user->email})")
            ->line("• Delivery Address: {$request->delivery_address}")
            ->line("• Container Size: {$request->container_size}")
            ->line("• Quantity: {$request->quantity} container(s)")
            ->when($request->notes, fn ($mail) => $mail->line("• Notes: {$request->notes}"))
            ->action('View Request in Dashboard', url('/dashboard'))
            ->line('Please confirm or contact the customer at your earliest convenience.')
            ->salutation('— AguaExpress System');
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'water_request_id' => $this->waterRequest->id,
            'customer_name' => $this->waterRequest->user->name,
            'delivery_address' => $this->waterRequest->delivery_address,
            'quantity' => $this->waterRequest->quantity,
            'container_size' => $this->waterRequest->container_size,
        ];
    }
}
