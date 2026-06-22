<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Promotion extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'description', 'discount', 'banner', 'start_date', 'end_date'];

    protected $casts = [
        'start_date' => 'date',
        'end_date'   => 'date',
    ];

    public function scopeActive($query)
    {
        return $query->where('end_date', '>=', Carbon::today())
                     ->where('start_date', '<=', Carbon::today());
    }

    public function getIsActiveAttribute()
    {
        return Carbon::today()->between($this->start_date, $this->end_date);
    }
}
