<?php

namespace Milwad\LaravelValidate\Rules;

use Illuminate\Contracts\Validation\Rule;

class ValidOddNumber implements Rule
{
    /**
     * Check number is odd.
     */
    public function passes($attribute, $value): bool
    {
        if (is_float($value)) {
            return is_finite($value) && abs(fmod($value, 2)) === 1.0;
        }

        return (is_int($value) || is_string($value))
            && preg_match('/^[+-]?\d*[13579](?:\.0+)?$/D', $value) === 1;
    }

    /**
     * Get the validation error message.
     */
    public function message(): string
    {
        return __('validate.odd-number');
    }
}
