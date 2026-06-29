<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{

    protected $fillable = [
        'title',
        'status',
        'priority',
        'user_id',
        'attachment',
        'attachment_name',
        'attachment_type',
        'attachment_size',
    ];

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }
}
