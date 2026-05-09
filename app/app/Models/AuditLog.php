<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    public $timestamps = false;

    protected $table = 'audit_logs';

    protected $fillable = [
        'id',
        'loggable_type',
        'loggable_id',
        'action',
        'old_value',
        'new_value',
        'actor_type',
        'actor_id',
        'timestamp',
    ];

    protected $casts = [
        'old_value' => 'array',
        'new_value' => 'array',
        'timestamp' => 'datetime',
    ];
}
