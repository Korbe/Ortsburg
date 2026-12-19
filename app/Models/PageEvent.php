<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PageEvent extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'type', 'target', 'visitor', 'referrer', 'device', 'browser', 'os', 'language', 'occurred_at',
    ];

    protected function casts(): array
    {
        return ['occurred_at' => 'datetime'];
    }
}
