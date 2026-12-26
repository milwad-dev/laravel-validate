<?php

namespace Milwad\LaravelValidate\Utils\CountryLandlineValidator;

class SALandlineValidator implements CountryLandlineValidator
{
    /**
     * Validate Saudi Arabia landline numbers.
     */
    public function validate($value): bool
    {
        return preg_match('/^(?:\+966|00966|966|0) ?\d{2} ?\d{7}$/D', $value);
    }
}
