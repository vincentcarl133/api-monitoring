<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Api extends Model
{
    protected $fillable = [
        'name',
        'url',
        'is_active'
    ];

    public function logs()
    {
        return $this->hasMany(ApiLog::class);
    }
}