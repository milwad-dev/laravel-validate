<?php

namespace Milwad\LaravelValidate\Rules;

use Illuminate\Contracts\Validation\Rule;

class ValidPort implements Rule
{
    /**
     * Check port is valid.
     */
    public function passes($attribute, $value): bool
    {
        return (is_string($value) || is_int($value))
            && preg_match('/^[0-9]{1,5}$/D', $value)
            && (int) $value <= 65535;
    }

    /**
     * Get the validation error message.
     */
    public function message(): string
    {
        return __('validate.port');
    }
}
