<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Queue extends Model
{
    protected $fillable = [
        'registration_id',
        'queue_number',
        'status',
    ];

    public function registration()
    {
        return $this->belongsTo(Registration::class);
    }
}