<?php

namespace Milwad\LaravelValidate\Rules;

use Illuminate\Contracts\Validation\Rule;

class ValidDuplicate implements Rule
{
    /**
     * Check duplicate value.
     */
    public function passes($attribute, $value): bool
    {
        if ((! is_string($value) && ! is_int($value)) || ! mb_check_encoding((string) $value, 'UTF-8')) {
            return false;
        }

        return collect(mb_str_split((string) $value, 1, 'UTF-8'))->duplicatesStrict()->isEmpty();
    }

    /**
     * Get the validation error message.
     */
    public function message(): string
    {
        return __('validate.duplicate');
    }
}
