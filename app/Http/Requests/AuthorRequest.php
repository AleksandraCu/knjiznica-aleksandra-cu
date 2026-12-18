<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AuthorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:150'],
            'email' => ['nullable', 'email', 'max:255', Rule::unique('authors', 'email')->ignore($this->route('author'))],
            'birth_year' => ['nullable', 'integer', 'between:1000,' . date('Y')],
            'bio' => ['nullable', 'string', 'max:5000'],
            'is_active' => ['required', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'Polje :attribute je obvezno.',
            'string' => 'Polje :attribute mora biti besedilo.',
            'max' => 'Polje :attribute ima lahko največ :max znakov.',
            'email.email' => 'Vnesite veljaven e-naslov.',
            'email.unique' => 'Avtor s tem e-naslovom že obstaja.',
            'birth_year.integer' => 'Letnica rojstva mora biti celo število.',
            'birth_year.between' => 'Letnica rojstva mora biti med :min in :max.',
            'is_active.boolean' => 'Izberite, ali je avtor aktiven.',
        ];
    }

    public function attributes(): array
    {
        return [
            'first_name' => 'ime',
            'last_name' => 'priimek',
            'email' => 'e-naslov',
            'birth_year' => 'letnica rojstva',
            'bio' => 'biografija',
            'is_active' => 'aktiven',
        ];
    }
}
