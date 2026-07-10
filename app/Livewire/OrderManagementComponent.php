<?php

namespace App\Livewire;

use App\Mail\OrderApprovedMail;
use App\Models\Order;
use App\Notifications\OrderApprovedNotification;
use Illuminate\Support\Facades\Mail;
use Livewire\Attributes\Layout;
use Livewire\Component;

class OrderManagementComponent extends Component
{
    public function approveOrder($orderId)

    {

        $order = Order::with(['user', 'product'])->find($orderId);

        if ($order) {

        $order->update(['status' => 'approved']);

        // Send the email
        Mail::to($order->user->email)->send(new OrderApprovedMail($order));

        // Send a database notification so the user sees it on their dashboard
        try {
            $order->user->notify(new OrderApprovedNotification($order));
        } catch (\Throwable $e) {
            // swallow so admin UI isn't broken if notifications table doesn't exist
        }

        session()->flash('message', "Order #{$order->id} approved successfully, and the user has been notified.");

    } else {

        session()->flash('error', "Order #{$orderId} not found.");

    }

    }

    public function cancelOrder($orderId)

    {

        $order = Order::find($orderId);

        $order->update(['status' => 'cancelled']);

        session()->flash('message', 'Order cancelled successfully!');

    }

    #[Layout('components.layouts.admin')]
    public function render()
    {
        return view('livewire.order-management-component', [
            'orders' => Order::with('product', 'user')->get(),
        ]);
    }
}

