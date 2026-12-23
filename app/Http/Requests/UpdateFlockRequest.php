<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateFlockRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $flock = $this->route('flock');

        // Populasi awal tidak boleh lebih kecil dari ayam yang sudah terdaftar.
        $terdaftar = $flock->chickens()->count();

        return [
            'code' => ['required', 'string', 'max:30', Rule::unique('flocks', 'code')->ignore($flock)],
            'breed' => ['required', 'string', 'max:40'],
            'start_date' => ['required', 'date'],
            'initial_population' => ['required', 'integer', 'min:'.max(1, $terdaftar)],
            'source' => ['nullable', 'string', 'max:60'],
            'notes' => ['nullable', 'string', 'max:255'],
        ];
    }
}