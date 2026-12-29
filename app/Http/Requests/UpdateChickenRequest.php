<?php

namespace App\Http\Requests;

use App\Models\Chicken;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateChickenRequest extends FormRequest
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
            'current_zone_id' => [
                'required',
                'integer',
                'exists:house_zones,id',
                // Kamar tidak boleh dipakai ayam aktif lain (hanya dicek bila ayam ini aktif).
                Rule::when($this->input('status') === 'aktif', [
                    Rule::unique('chickens', 'current_zone_id')
                        ->where('status', 'aktif')
                        ->ignore($this->route('chicken')),
                ]),
            ],
            'status' => ['required', Rule::in(Chicken::STATUS)],
            'arrival_date' => ['required', 'date'],
            'birth_date' => ['nullable', 'date', 'before_or_equal:arrival_date'],
            'exit_date' => ['nullable', 'required_unless:status,aktif', 'date', 'after_or_equal:arrival_date'],
            'notes' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'current_zone_id.unique' => 'Kamar itu sudah ditempati ayam lain.',
            'exit_date.required_unless' => 'Tanggal keluar wajib diisi bila ayam sudah keluar.',
            'exit_date.after_or_equal' => 'Tanggal keluar tidak boleh sebelum tanggal masuk.',
            'birth_date.before_or_equal' => 'Tanggal menetas tidak boleh setelah tanggal masuk.',
        ];
    }
}