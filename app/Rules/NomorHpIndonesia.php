<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * Validasi format nomor HP/WhatsApp Indonesia.
 * Menerima format: 08xxxxxxxxx, +628xxxxxxxxx, atau 628xxxxxxxxx
 * Panjang total 10-14 digit (termasuk kode negara/awalan 0).
 */
class NomorHpIndonesia implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (blank($value)) {
            return; // kosong ditangani oleh rule 'nullable' terpisah
        }

        $bersih = preg_replace('/[\s\-\(\)]/', '', $value);

        if (! preg_match('/^(\+62|62|0)8[1-9][0-9]{6,10}$/', $bersih)) {
            $fail('Format :attribute tidak valid. Gunakan format 08xxxxxxxxxx atau +628xxxxxxxxxx.');
        }
    }
}
