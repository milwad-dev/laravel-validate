<?php

namespace Milwad\LaravelValidate\Utils\CountryLandlineValidator;

class RULandlineValidator implements CountryLandlineValidator
{
    /**
     * Validate Russia landline numbers.
     */
    public function validate($value): bool
    {
        return preg_match('/^(?:\+7|007|8)[ -]?[3-689]\d{8,9}$/D', $value);
    }
}
