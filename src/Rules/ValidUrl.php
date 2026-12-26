<?php

namespace Milwad\LaravelValidate\Rules;

use Illuminate\Contracts\Validation\Rule;

class ValidUrl implements Rule
{
    /**
     * Check url is valid.
     */
    public function passes($attribute, $value): bool
    {
        return is_string($value)
            && preg_match('/^https?:\/\//i', $value)
            && filter_var($value, FILTER_VALIDATE_URL) !== false;
    }

    /**
     * Get the validation error message.
     */
    public function message(): string
    {
        return __('validate.url');
    }
}
