<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StaffLog extends Model
{
    /** @use HasFactory<\Database\Factories\StaffLogFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'staff_id',
        'ticket_id',
        'scanned_at',
        'status',
        'raw_qr'
    ];
    protected $casts = ['scanned_at' => 'datetime'];
    public function ticket(){
        return $this->belongsTo(Ticket::class);
    }
    public function staff(){
        return $this->belongsTo(User::class, 'staff_id');
    }
}