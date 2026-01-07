<?php

namespace App\Events;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;

class TicketCheckedIn implements ShouldBroadcast
{
    public function __construct(
        public Ticket $ticket,
        public User $staff
    ) {
        $this->ticket->load('order.event', 'seat');
    }

    public function broadcastOn()
    {
        return new PrivateChannel('event.' . $this->ticket->order->event_id);
    }

    public function broadcastAs()
    {
        return 'ticket.checked_in';
    }
}