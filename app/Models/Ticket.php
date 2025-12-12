<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Order;
use App\Models\EventSeat;

class Ticket extends Model
{
    /** @use HasFactory<\Database\Factories\TicketFactory> */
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
        'user_name',
        'user_email',
        'qr_code',
        'pdf_path',
        'checked_in_at'
    ];
    protected $casts = ['checked_in_at' => 'datetime'];
    public function order(){
        return $this->belongsTo(Order::class);
    }
    public function seat(){
        return $this->belongsTo(EventSeat::class, 'seat_id');
    }
    public function ticketType()
    {
        return $this->belongsTo(TicketType::class, 'ticket_type_id');
    }
}