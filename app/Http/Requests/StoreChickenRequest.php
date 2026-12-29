<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreChickenRequest extends FormRequest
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
        return [
            'flock_id' => ['required', 'integer', 'exists:flocks,id'],
            'house_id' => ['required', 'integer', 'exists:houses,id'],
            'jumlah' => ['required', 'integer', 'min:1', 'max:1000'],
            'arrival_date' => ['required', 'date'],
            'birth_date' => ['nullable', 'date', 'before_or_equal:arrival_date'],
            'notes' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'flock_id.required' => 'Pilih kelompok ayam.',
            'house_id.required' => 'Pilih kandang tujuan.',
            'jumlah.min' => 'Jumlah minimal 1 ekor.',
            'arrival_date.required' => 'Tanggal masuk wajib diisi.',
            'birth_date.before_or_equal' => 'Tanggal menetas tidak boleh setelah tanggal masuk.',
        ];
    }
}