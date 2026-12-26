<?php

namespace Milwad\LaravelValidate\Rules;

use Illuminate\Contracts\Validation\Rule;

class ValidEvenNumber implements Rule
{
    /**
     * Check number is even.
     */
    public function passes($attribute, $value): bool
    {
        if (is_float($value)) {
            return is_finite($value) && abs(fmod($value, 2)) === 0.0;
        }

        return (is_int($value) || is_string($value))
            && preg_match('/^[+-]?\d*[02468](?:\.0+)?$/D', $value) === 1;
    }

    /**
     * Get the validation error message.
     */
    public function message(): string
    {
        return __('validate.even-number');
    }
}
