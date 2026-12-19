<?php

namespace App\Enums;

enum ReservationStatus: string
{
    case Pending = 'pending';
    case Confirmed = 'confirmed';
    case Declined = 'declined';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Offen',
            self::Confirmed => 'Bestätigt',
            self::Declined => 'Abgelehnt',
            self::Cancelled => 'Storniert',
        };
    }

    /**
     * Erlaubte Statuswechsel im Dashboard.
     *
     * @return list<self>
     */
    public function transitions(): array
    {
        return match ($this) {
            self::Pending => [self::Confirmed, self::Declined],
            self::Confirmed => [self::Cancelled],
            self::Declined, self::Cancelled => [self::Pending],
        };
    }

    public function canTransitionTo(self $to): bool
    {
        return in_array($to, $this->transitions(), true);
    }

    /** Zählt der Status für die Gästeanzahl eines Tages? */
    public function occupiesTable(): bool
    {
        return in_array($this, [self::Pending, self::Confirmed], true);
    }

    /** Bekommt der Gast bei einem Wechsel auf diesen Status eine E-Mail? */
    public function notifiesGuest(): bool
    {
        return in_array($this, [self::Confirmed, self::Declined, self::Cancelled], true);
    }

    /** Labels und erlaubte Wechsel fürs Frontend. */
    public static function forFrontend(): array
    {
        return collect(self::cases())->mapWithKeys(fn (self $s) => [$s->value => [
            'label' => $s->label(),
            'transitions' => array_map(fn (self $t) => $t->value, $s->transitions()),
        ]])->all();
    }
}
