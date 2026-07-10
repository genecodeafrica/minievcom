<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Messages\BroadcastMessage;

class OrderApprovedNotification extends Notification
{
    use Queueable;

    protected $order;

    public function __construct(Order $order)
    {
        $this->order = $order;
    }

    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
                    ->subject('Your order has been approved')
                    ->greeting('Hello ' . $notifiable->name . ',')
                    ->line("Your order #{$this->order->id} for {$this->order->product->title} has been approved.")
                    ->line('Thank you for shopping with us!')
                    ->action('View Order', url(route('product.show', $this->order->product->id)))
                    ->line('If you have any questions, reply to this email.');
    }

    public function toDatabase($notifiable)
    {
        return [
            'order_id' => $this->order->id,
            'product_id' => $this->order->product->id,
            'product_title' => $this->order->product->title,
            'message' => "Your order #{$this->order->id} has been approved.",
        ];
    }
}
