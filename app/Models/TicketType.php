<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TicketType extends Model
{
    /** @use HasFactory<\Database\Factories\TicketTypeFactory> */
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'event_id',
        'name',
        'description',
        'price',
        'stock',

    ];
    public function event(){
        return $this->belongsTo(Event::class);
    }
    public function orderItems(){
        return $this->hasMany(OrderItem::class);
    }
    public function seats()
    {
        return $this->hasMany(EventSeat::class, 'ticket_type_id');
    }
}