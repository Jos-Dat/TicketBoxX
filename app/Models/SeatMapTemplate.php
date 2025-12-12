<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SeatMapTemplate extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'description', 'note', 'layout_data'];

    // chuyển layout_data sang array khi lấy
    protected $casts = [
        'layout_data' => 'array',
    ];

    public function seats()
    {
        return $this->hasMany(SeatMapTemplateSeat::class, 'template_id');
    }
}
