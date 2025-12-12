<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\Relationship;
use Illuminate\Database\Eloquent\Model; 
use Illuminate\Database\Eloquent\SoftDeletes;

class Event extends Model
{
    /** @use HasFactory<\Database\Factories\EventFactory> */
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'title',
        'slug',
        'description',
        'banner',
        'date',
        'has_seatmap',
        'capacity',
        'location',
        'start_time',
        'end_time',
        'status',
    ];
    protected $casts = [
        'has_seatmap' => 'boolean',
        'start_time' => 'datetime',
        'end_time' => 'datetime',
    ];

    public function ticketTypes()
    {
        return $this->hasMany(TicketType::class);
    }
    public function images()
    {
        return $this->hasMany(EventImage::class);
    }
    public function seats()
    {
        return $this->hasMany(EventSeat::class);
    }
    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}