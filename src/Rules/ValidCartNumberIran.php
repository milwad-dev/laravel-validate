<?php

namespace Milwad\LaravelValidate\Rules;

use Illuminate\Contracts\Validation\Rule;

class ValidCartNumberIran implements Rule
{
    /**
     * Check cart number is valid.
     */
    public function passes($attribute, $value): bool
    {
        return (is_string($value) || is_int($value))
            && preg_match('/^\d{16}$/D', $value)
            && (new ValidCreditCard)->passes($attribute, $value);
    }

    /**
     * Get the validation error message.
     */
    public function message(): string
    {
        return __('validate.cart-number-iran');
    }
}
