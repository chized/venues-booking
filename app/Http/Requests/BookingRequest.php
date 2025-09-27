<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Booking;

class BookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check(); // any logged-in user can book
    }

    public function rules(): array
    {
        return [
            'venue_id'   => 'required|exists:venues,id',
            'start_time' => 'required|date|after:now',
            'end_time'   => 'required|date|after:start_time',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            if (!$this->hasClash()) {
                return;
            }
            $validator->errors()->add('time', 'This venue is already booked during the selected time.');
        });
    }

    protected function hasClash(): bool
    {
        return Booking::where('venue_id', $this->venue_id)
            ->where(function ($query) {
                $query->whereBetween('start_time', [$this->start_time, $this->end_time])
                      ->orWhereBetween('end_time', [$this->start_time, $this->end_time])
                      ->orWhere(function ($q) {
                          $q->where('start_time', '<=', $this->start_time)
                            ->where('end_time', '>=', $this->end_time);
                      });
            })
            ->when($this->booking, function ($query) {
                // If updating an existing booking, exclude it from conflict check
                $query->where('id', '!=', $this->booking->id);
            })
            ->exists();
    }
}
