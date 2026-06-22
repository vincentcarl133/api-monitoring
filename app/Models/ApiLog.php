<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApiLog extends Model
{
    protected $fillable = [
        'api_id',
        'status',
        'status_code',
        'response_time',
        'checked_at',
        'error_message'
    ];

    public function api()
    {
        return $this->belongsTo(Api::class);
    }
}