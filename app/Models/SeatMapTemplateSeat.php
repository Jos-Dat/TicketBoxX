<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SeatMapTemplateSeat extends Model
{
    use HasFactory;
    protected $fillable = ['template_id', 'seat_code', 'area_code', 'row', 'col'];

    public function template()
    {
        return $this->belongsTo(SeatMapTemplate::class, 'template_id');
    }
}
