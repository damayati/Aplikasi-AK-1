<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityLog extends Model
{
    protected $table = 'activitylogs';

    protected $fillable = [
        'adminid',
        'aktivitas',
        'keterangan',
    ];

    public function admin(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'adminid'
        );
    }
}