<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\User;

class BookAppointmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'customer_name' => ['required', 'string', 'max:100'],
            'customer_email' => ['required', 'email', 'max:255'],
            'customer_phone' => ['required', 'regex:/^\+[1-9]\d{7,14}$/'],
            'barber_id' => ['required', 'exists:users,id'],
            'service_ids' => ['required', 'array', 'min:1', 'max:3'],
            'service_ids.*' => ['exists:services,id'],
            'booking_date' => ['required', 'date', 'after_or_equal:today', 'before_or_equal:+6 days'],
            'start_time' => ['required', 'date_format:H:00'],
        ];
    }

    public function after(): array
    {
        return [
            function ($validator) {
                $barberId = $this->input('barber_id');
                if ($barberId) {
                    $barber = User::find($barberId);
                    if (!$barber || $barber->role !== 'barber') {
                        $validator->errors()->add('barber_id', 'The selected user is not a barber.');
                    }
                }
            }
        ];
    }
}
