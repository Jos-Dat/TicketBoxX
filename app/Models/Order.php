<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model; 

class Order extends Model
{
    /** @use HasFactory<\Database\Factories\OrderFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'event_id',
        'buyer_name',
        'buyer_email',
        'total_amount',
        'status',
        'expires_at',
        'payment_method',
        'payment_reference'
    ];
    protected $casts = ['expires_at' => 'datetime',];
    
    public function items(){
        return $this->hasMany(OrderItem::class);
    }
    public function tickets(){
        return $this->hasMany(Ticket::class);
    }
    public function event(){
        return $this->belongsTo(Event::class);
    }
    public function user(){
        return $this->belongsTo(User::class);
    }
    public function payment(){
        return $this->hasOne(Payment::class);
    }
}