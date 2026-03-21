<?php

namespace Src\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

use Src\Http\Enum\AvailabilityStatusEnum;
use Src\Http\Enum\RiderStatusEnum;

class RiderRequest extends FormRequest
{
    /**
     * Determine if the user is authorized
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Validation rules
     */
    public function rules(): array
    {
        return [

            'name' => ['required', 'string', 'max:255'],

            'vehicle_name' => ['required', 'string', 'max:255'],
            'vehicle_number' => ['required', 'string', 'max:50'],

            'license_number' => ['required', 'string', 'max:100'],
            'license_document' => ['nullable', 'string'],
            'rc_document' => ['nullable', 'string'],
            'insurance_document' => ['nullable', 'string'],

            'availability_status' => ['nullable', new Enum(AvailabilityStatusEnum::class)],
            'rider_status' => ['nullable', new Enum(RiderStatusEnum::class)],

            'lat' => ['nullable', 'numeric'],
            'lng' => ['nullable', 'numeric'],

            'current_order_id' => ['nullable', 'exists:orders,id'],

            'last_active_at' => ['nullable', 'date'],
        ];
    }

    /**
     * Custom validation messages
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Rider name is required.',
            'phone.required' => 'Phone number is required.',
            'phone.unique' => 'This phone number is already registered.',

            'vehicle_name.required' => 'Vehicle name is required.',
            'vehicle_number.required' => 'Vehicle number is required.',

            'license_number.required' => 'License number is required.',

            'current_order_id.exists' => 'Selected order does not exist.',
        ];
    }
}