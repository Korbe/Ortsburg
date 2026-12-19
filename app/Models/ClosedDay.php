<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Ein Tag, an dem online nicht reserviert werden kann
 * (Betriebsurlaub, geschlossene Gesellschaft, …).
 *
 * @property string $date YYYY-MM-DD
 * @property string|null $reason
 */
class ClosedDay extends Model
{
    protected $fillable = ['date', 'reason', 'created_by'];

    /** @return list<string> */
    public static function datesFrom(string $from): array
    {
        return static::where('date', '>=', $from)->orderBy('date')->pluck('date')->all();
    }
}
