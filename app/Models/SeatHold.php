<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SeatHold extends Model
{
    use HasFactory;

    // Bảng seat_holds chứa dữ liệu ghế đang bị giữ tạm thời
    protected $table = 'seat_holds';

    // Các cột được phép fill (mass assignment)
    protected $fillable = [
        'seat_id',      // ID ghế
        'user_id',      // ID user giữ ghế
        'status',       // holding | expired
        'expires_at',   // thời gian hết hạn
    ];

    // expires_at là kiểu datetime
    protected $casts = [
        'expires_at' => 'datetime',
    ];

    // Quan hệ với Seat (nếu bạn có bảng seats)
    public function seat()
    {
        return $this->belongsTo(Seat::class);
    }

    // Quan hệ với User
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}