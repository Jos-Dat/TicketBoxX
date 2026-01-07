<?php
namespace App\Events;
use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Queue\SerializesModels;

class SeatStatusChanged implements ShouldBroadcastNow
{
    use SerializesModels;

    public function __construct(
        public int $eventId,
        public string $seatId,
        public string $status,
        public ?string $held_by = null,
        public ?string $expires_at = null
    ) {}
    public function broadcastOn(): Channel
    {
        return new Channel('event.' . $this->eventId);
    }
    public function broadcastAs(): string
    {
        return 'seat.updated';
    }
    public function broadcastWith(): array
    {
        return [
            'seatId'     => $this->seatId,
            'status'     => $this->status,
            'held_by'    => $this->held_by,
            'expires_at' => $this->expires_at,
        ];
    }
}