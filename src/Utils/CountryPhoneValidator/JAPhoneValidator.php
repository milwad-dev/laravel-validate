<?php

namespace Milwad\LaravelValidate\Utils\CountryPhoneValidator;

class JAPhoneValidator implements CountryPhoneValidator
{
    /**
     * Validate Japanese phone numbers.
     */
    public function validate($value): bool
    {
        return preg_match('/^(?:\+81-?|0)\d{1,2}-?\d{3,4}-?\d{4}$/D', $value);
    }
}
