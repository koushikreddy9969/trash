<?php

namespace Src\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

use Src\Http\Enum\AssignmentStatusEnum;

class RiderAssignmentRequest extends FormRequest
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
            'order_id' => ['required', 'exists:orders,id'],
            'rider_id' => ['required', 'exists:riders,id'],

            'rider_lat' => ['required', 'numeric'],
            'rider_lng' => ['required', 'numeric'],

            'distance_km' => ['required', 'numeric', 'min:0'],

            'status' => ['nullable', new Enum(AssignmentStatusEnum::class)],

            'assigned_at' => ['nullable', 'date'],
            'accepted_at' => ['nullable', 'date'],
            'rejected_at' => ['nullable', 'date'],
        ];
    }

    /**
     * Custom validation messages
     */
    public function messages(): array
    {
        return [
            'order_id.required' => 'Order is required.',
            'order_id.exists' => 'Selected order does not exist.',

            'rider_id.required' => 'Rider is required.',
            'rider_id.exists' => 'Selected rider does not exist.',

            'rider_lat.required' => 'Rider latitude is required.',
            'rider_lng.required' => 'Rider longitude is required.',

            'distance_km.required' => 'Distance is required.',
            'distance_km.min' => 'Distance must be positive.',
        ];
    }
}