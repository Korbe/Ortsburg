<?php

namespace App\Models;

use App\Enums\ReservationStatus;
use Database\Factories\ReservationFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property Carbon $date
 * @property string $time
 * @property ReservationStatus $status
 */
class Reservation extends Model
{
    /** @use HasFactory<ReservationFactory> */
    use HasFactory;

    protected $fillable = [
        'date', 'time', 'guests', 'name', 'email', 'phone', 'message',
        'status', 'source', 'status_note', 'internal_note',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'guests' => 'integer',
            'status' => ReservationStatus::class,
            'handled_at' => 'datetime',
        ];
    }

    public function handledBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'handled_by');
    }

    public function startsAt(): Carbon
    {
        return $this->date->copy()->setTimeFromTimeString($this->time);
    }

    /** Darstellung fürs Dashboard. */
    public function toAdminArray(): array
    {
        return [
            'id' => $this->id,
            'date' => $this->date->toDateString(),
            'time' => $this->time,
            'guests' => $this->guests,
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'message' => $this->message,
            'status' => $this->status->value,
            'source' => $this->source,
            'status_note' => $this->status_note,
            'internal_note' => $this->internal_note,
            'created_at' => $this->created_at?->toIso8601String(),
            'handled_at' => $this->handled_at?->toIso8601String(),
        ];
    }

    /** Nur Reservierungen, die einen Tisch belegen (offen oder bestätigt). */
    public function scopeActive(Builder $query): void
    {
        $query->whereIn('status', [ReservationStatus::Pending, ReservationStatus::Confirmed]);
    }

    public function scopeUpcoming(Builder $query): void
    {
        $query->whereDate('date', '>=', today());
    }

    public function scopePast(Builder $query): void
    {
        $query->whereDate('date', '<', today());
    }

    public function scopeChronological(Builder $query, string $direction = 'asc'): void
    {
        $query->orderBy('date', $direction)->orderBy('time', $direction);
    }
}
