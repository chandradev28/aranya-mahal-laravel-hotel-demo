<?php

namespace App\Http\Requests;

use App\Models\BookingRequest as BookingRequestModel;
use App\Models\RoomType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'room_type_id' => ['required', 'integer', 'exists:room_types,id'],
            'arrival_on' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'departure_on' => ['required', 'date_format:Y-m-d', 'after:arrival_on'],
            'adults' => ['required', 'integer', 'min:1', 'max:8'],
            'children' => ['nullable', 'integer', 'min:0', 'max:6'],
            'guest_name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:254'],
            'phone' => ['required', 'string', 'max:32'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function after(): array
    {
        return [function (Validator $validator): void {
            if ($validator->errors()->hasAny(['room_type_id', 'arrival_on', 'departure_on', 'adults', 'children'])) {
                return;
            }

            $roomType = RoomType::query()->whereKey($this->integer('room_type_id'))->where('is_active', true)->first();

            if ($roomType === null) {
                $validator->errors()->add('room_type_id', 'Please choose an available stay.');

                return;
            }

            $guestCount = $this->integer('adults') + $this->integer('children');

            if ($guestCount > $roomType->max_guests) {
                $validator->errors()->add('adults', 'This stay is best suited to up to '.$roomType->max_guests.' guests.');
            }

            $confirmedRequests = BookingRequestModel::query()
                ->where('room_type_id', $roomType->id)
                ->where('status', 'confirmed')
                ->where('arrival_on', '<', $this->string('departure_on')->toString())
                ->where('departure_on', '>', $this->string('arrival_on')->toString())
                ->count();

            if ($confirmedRequests >= $roomType->inventory_count) {
                $validator->errors()->add('room_type_id', 'This stay is no longer available for those dates. Please choose another room or dates.');
            }
        }];
    }
}
