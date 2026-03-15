<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class StoreResidentRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'avatar' => 'nullable|image|max:2048',
            'password' => [
                'required',
                'confirmed',
                Password::min(8)
                    ->mixedCase() // memerlukan huruf besar dan kecil
                    ->numbers() // memerlukan angka
                    ->letters() // memerlukan huruf
            ],
        ];
    }

    public function messages()
    {
        return [
            'password.mixed' => 'Password harus mengandung huruf besar dan kecil',
            'password.numbers' => 'Password harus mengandung angka',
            'password.letters' => 'Password harus mengandung huruf',
        ];
    }
}