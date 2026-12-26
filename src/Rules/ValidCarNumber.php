<?php

namespace Milwad\LaravelValidate\Rules;

use Illuminate\Contracts\Validation\Rule;

class ValidCarNumber implements Rule
{
    /**
     * Check car number is valid.
     */
    public function passes($attribute, $value): bool
    {
        if (! is_string($value)) {
            return false;
        }

        return preg_match('/^[A-Z]{2}[0-9]{2}[A-Z]{2}[0-9]{4}$/D', $value);
    }

    /**
     * Get the validation error message.
     */
    public function message(): string
    {
        return __('validate.car-number');
    }
}
