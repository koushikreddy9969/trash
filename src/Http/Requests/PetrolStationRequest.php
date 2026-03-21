<?php

namespace Src\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PetrolStationRequest extends FormRequest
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
            'brand' => ['nullable', 'string', 'max:255'],

            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],

            'address' => ['nullable', 'string'],

            'fuel_prices' => ['nullable', 'array'],
            'fuel_prices.petrol' => ['nullable', 'numeric', 'min:0'],
            'fuel_prices.diesel' => ['nullable', 'numeric', 'min:0'],
        ];
    }

    /**
     * Custom validation messages
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Station name is required.',

            'latitude.required' => 'Latitude is required.',
            'latitude.between' => 'Latitude must be between -90 and 90.',

            'longitude.required' => 'Longitude is required.',
            'longitude.between' => 'Longitude must be between -180 and 180.',

            'fuel_prices.array' => 'Fuel prices must be a valid JSON object.',

            'fuel_prices.petrol.numeric' => 'Petrol price must be a number.',
            'fuel_prices.diesel.numeric' => 'Diesel price must be a number.',
        ];
    }
}