<?php

namespace App\Notifications;

use App\Models\WaterRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Sent to the customer confirming their water delivery request was received.
 */
class WaterRequestConfirmationNotification extends Notification implements ShouldQueue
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
        $branch = $request->branch;

        return (new MailMessage)
            ->subject('💧 Your Water Delivery Request Has Been Received!')
            ->greeting("Hi {$notifiable->name}!")
            ->line('Your water delivery request has been received and is now **pending confirmation** from the branch.')
            ->line("**Your Order Summary:**")
            ->line("• Branch: {$branch->name}")
            ->line("• Delivery Address: {$request->delivery_address}")
            ->line("• Container Size: {$request->container_size}")
            ->line("• Quantity: {$request->quantity} container(s)")
            ->line("• Branch Contact: {$branch->phone}")
            ->action('Track Your Order', url('/dashboard'))
            ->line('The branch will contact you shortly to confirm your delivery schedule.')
            ->line('Thank you for choosing AguaExpress — Fresh Water for Albay! 🌊')
            ->salutation('— The AguaExpress Team');
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'water_request_id' => $this->waterRequest->id,
            'branch_name' => $this->waterRequest->branch->name,
            'status' => $this->waterRequest->status,
            'container_size' => $this->waterRequest->container_size,
            'quantity' => $this->waterRequest->quantity,
        ];
    }
}
