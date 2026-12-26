<?php

namespace Milwad\LaravelValidate\Rules;

use Illuminate\Contracts\Validation\Rule;

class ValidSlug implements Rule
{
    /**
     * Check slug is valid.
     */
    public function passes($attribute, $value): bool
    {
        if (! is_string($value) && ! is_int($value)) {
            return false;
        }

        return preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/D', $value);
    }

    /**
     * Get the validation error message.
     */
    public function message(): string
    {
        return __('validate.slug');
    }
}
