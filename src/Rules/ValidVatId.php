<?php

namespace Milwad\LaravelValidate\Rules;

use Illuminate\Contracts\Validation\Rule;

class ValidVatId implements Rule
{
    /**
     * Check VAT ID for validity.
     */
    public function passes($attribute, $value): bool
    {
        return is_string($value)
            && preg_match('/^[a-zA-Z]{2}(?:[ .-]?[0-9]){1,12}$/D', $value) === 1;
    }

    /**
     * Get the validation error message.
     */
    public function message(): string
    {
        return __('validate.vat-id');
    }
}
