<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    /** @use HasFactory<\Database\Factories\PaymentFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'order_id',
        'amount',
        'method',
        'transaction_id',
        'status',
        'payload',
        'paid_at'
    ];
    protected $casts = ['paid_at' => 'datetime'];
    public function order(){
        return $this->belongsTo(Order::class);
    }

}