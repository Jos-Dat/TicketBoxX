<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Seat extends Model
{
    use HasFactory;
    protected $fillable = [
        'seat_code',
        'event_id',
        'row',
        'number',
        'section_id',
        'price',
        'status',
        'hold_expire_at',
        'hold_token',
        'held_by'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'hold_expire_at' => 'datetime',
    ];
    public function section()
    {
        return $this->belongsTo(Section::class);
    }
    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function isHoldExpired(): bool
    {
        return $this->hold_expire_at && $this->hold_expire_at->isPast();
    }
}