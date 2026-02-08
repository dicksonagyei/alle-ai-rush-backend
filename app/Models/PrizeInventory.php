<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PrizeInventory extends Model
{
    use HasFactory;

    protected $fillable = [
        'prize_id',
        'total_cap',
        'remaining',
    ];

    public function prize()
    {
        return $this->belongsTo(Prize::class);
    }
}
