<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prize extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'type',
        'probability',
        'value',
    ];

    public function inventory()
    {
        return $this->hasOne(PrizeInventory::class);
    }
}
