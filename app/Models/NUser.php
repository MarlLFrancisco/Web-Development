<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NUser extends Model
{
    protected $table = 'nusers';
    
    protected $fillable = [
        'name',
        'email'
    ];

    public function blog() {
        return $this->hasMany(Blog::class, 'nuser_id');
    }
}
