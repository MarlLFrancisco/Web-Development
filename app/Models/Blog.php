<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class blog extends Model
{
    protected $fillable = [
        'nuser_id',
        'title',
        'description',
        'body',
        'created_at'
    ];

    public function NUser() {
        // 2nd arg is FK, 3 arg is nusers PK
        return $this->belongsTo(NUser::class, 'nuser_id', 'id');
    }
}
