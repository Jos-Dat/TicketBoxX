<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    /** @use HasFactory<\Database\Factories\OrderItemFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'order_id',
        'ticket_type_id',
        'seat_id',
        'quantity',
        'price'
    ];
    public function order(){
        return $this->belongsTo(Order::class);
    }
    public function seat(){
        return $this->belongsTo(EventSeat::class, 'seat_id');
    }
    public function ticketType(){
        return $this->belongsTo(TicketType::class, 'ticket_type_id');
    }
}