<?php

namespace Src\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;
use Src\Http\Enum\FuelTypeEnum;

class OrderRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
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
            'fuel_type' => ['required', new Enum(FuelTypeEnum::class)],
            'quantity' => ['required', 'numeric', 'min:1'],

            'delivery_address' => ['required', 'string', 'max:500'],

            'lat' => ['required', 'numeric', 'between:-90,90'],
            'lng' => ['required', 'numeric', 'between:-180,180'],
        ];
    }

    /**
     * Custom validation messages
     */
    public function messages(): array
    {
        return [
            'fuel_type.required' => 'Fuel type is required.',
            'quantity.required' => 'Quantity is required.',
            'quantity.min' => 'Quantity must be at least 1 liter.',

            'delivery_address.required' => 'Delivery address is required.',

            'lat.required' => 'Latitude is required.',
            'lng.required' => 'Longitude is required.',
        ];
    }
}