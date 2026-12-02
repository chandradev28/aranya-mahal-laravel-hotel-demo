<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SearchAvailabilityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'arrival_on' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'departure_on' => ['required', 'date_format:Y-m-d', 'after:arrival_on'],
            'guests' => ['required', 'integer', 'min:1', 'max:12'],
        ];
    }
}
