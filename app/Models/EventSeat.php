<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EventSeat extends Model
{
    /** @use HasFactory<\Database\Factories\EventSeatFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'event_id',
        'seat_code',
        'row',
        'col',
        'price',
        'ticket_type_id',
        'status',
        'locked_until'
    ];
    protected $casts = ['locked_until' => 'datetime'];
    public function event(){
        return $this->belongsTo(Event::class);
        
    }
    public function ticketType(){
        return $this->belongsTo(TicketType::class, 'ticket_type_id');
    }
}