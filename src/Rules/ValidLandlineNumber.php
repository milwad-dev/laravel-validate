<?php

namespace Milwad\LaravelValidate\Rules;

use Illuminate\Contracts\Validation\Rule;
use Milwad\LaravelValidate\Utils\CountryLandlineCallback;

class ValidLandlineNumber implements Rule
{
    public function __construct(protected ?string $code = null) {}

    /**
     * Check phone number is valid.
     */
    public function passes($attribute, $value): bool
    {
        if ((! is_string($value) && ! is_int($value)) || preg_match('/[\r\n]/', $value)) {
            return false;
        }

        if (is_string($this->code)) {
            $passes = CountryLandlineCallback::callLandlineValidator($this->code, $value);

            return collect($passes)->some(fn ($passe) => $passe);
        }

        if (strlen($value) > 33 || ! preg_match('/^(?:\+|00)([1-9]\d*(?:[ .-]?\(\d+\)[ .-]?\d+)?(?:[ .-]\d+)*)$/D', $value, $matches)) {
            return false;
        }

        $length = strlen(preg_replace('/\D/', '', $matches[1]));

        return $length >= 7 && $length <= 15;
    }

    /**
     * Get the validation error message.
     */
    public function message(): string
    {
        return __('validate.landline-number');
    }
}
