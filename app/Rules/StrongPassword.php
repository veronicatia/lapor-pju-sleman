<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class StrongPassword implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        // Minimal 8 karakter
        if (strlen($value) < 8) {
            $fail('Password minimal 8 karakter.');
        }
        
        // Harus mengandung huruf
        if (!preg_match('/[a-zA-Z]/', $value)) {
            $fail('Password harus mengandung huruf.');
        }
        
        // Harus mengandung angka
        if (!preg_match('/[0-9]/', $value)) {
            $fail('Password harus mengandung angka.');
        }
        
        // Optional: boleh tambahkan special character
        // if (!preg_match('/[!@#$%^&*(),.?":{}|<>]/', $value)) {
        //     $fail('Password harus mengandung karakter khusus.');
        // }
    }
}