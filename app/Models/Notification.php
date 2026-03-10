<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $fillable = [
        'type', 'title', 'message', 'data', 'is_general', 'read_at', 'notifiable_id', 'notifiable_type'
    ];

    protected $casts = [
        'data' => 'array',
        'is_general' => 'boolean',
        'read_at' => 'datetime',
    ];

    public function notifiable()
    {
        return $this->morphTo();
    }

    public function markAsRead()
    {
        $this->update(['read_at' => now()]);
    }
}
