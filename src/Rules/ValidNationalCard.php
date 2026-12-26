<?php

namespace Milwad\LaravelValidate\Rules;

use Illuminate\Contracts\Validation\Rule;

class ValidNationalCard implements Rule
{
    /**
     * Check national card is valid.
     */
    public function passes($attribute, $value): bool
    {
        if (! is_string($value) && ! is_int($value)) {
            return false;
        }

        if (! preg_match('/^\d{10}$/D', $value)) {
            return false;
        }

        if (preg_match('/^(.)\1*$/uD', $value)) {
            return false;
        }

        $sum = 0;

        for ($i = 0; $i < 9; $i++) {
            $sum += ((10 - $i) * intval(substr($value, $i, 1)));
        }

        $ret = $sum % 11;
        $parity = intval(substr($value, 9, 1));

        return ($ret < 2 && $ret == $parity) || ($ret >= 2 && $ret == 11 - $parity);
    }

    /**
     * Get the validation error message.
     */
    public function message(): string
    {
        return __('validate.national-card');
    }
}
