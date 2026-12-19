<?php

namespace App\Http\Requests;

use App\Services\ReservationSlots;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

/**
 * Reservierungsanfrage eines Gastes über die Website.
 */
class StoreReservationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => trim((string) $this->input('name')),
            'email' => mb_strtolower(trim((string) $this->input('email'))),
            'phone' => trim((string) $this->input('phone')),
        ]);
    }

    public function rules(): array
    {
        return [
            'date' => ['required', 'date_format:Y-m-d'],
            'time' => ['required', 'date_format:H:i'],
            'guests' => ['required', 'integer', 'min:1', 'max:'.config('gasthaus.reservations.max_guests')],
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['required', 'string', 'min:6', 'max:40', 'regex:/^[0-9 +()\/-]+$/'],
            'message' => ['nullable', 'string', 'max:1000'],
            'privacy' => ['accepted'],
            // Honeypot – bleibt bei echten Gästen leer
            'website' => ['prohibited'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                if ($validator->errors()->hasAny(['date', 'time'])) {
                    return;
                }
                if (! app(ReservationSlots::class)->isBookable($this->input('date'), $this->input('time'))) {
                    $validator->errors()->add('time', 'Dieser Termin ist online leider nicht (mehr) reservierbar. Bitte wähle eine andere Uhrzeit.');
                }
            },
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'Bitte fülle dieses Feld aus.',
            'date.required' => 'Bitte wähle einen Tag.',
            'time.required' => 'Bitte wähle eine Uhrzeit.',
            'email.email' => 'Bitte gib eine gültige E-Mail-Adresse an.',
            'phone.regex' => 'Bitte gib eine gültige Telefonnummer an.',
            'phone.min' => 'Bitte gib eine gültige Telefonnummer an.',
            'name.min' => 'Bitte gib deinen Namen an.',
            'guests.min' => 'Mindestens 1 Person.',
            'guests.max' => 'Online bis :max Personen – für größere Gruppen ruf uns bitte an.',
            'privacy.accepted' => 'Bitte bestätige die Datenschutzhinweise.',
            'message.max' => 'Die Nachricht ist zu lang (max. :max Zeichen).',
            'website.prohibited' => 'Ungültige Anfrage.',
        ];
    }
}
