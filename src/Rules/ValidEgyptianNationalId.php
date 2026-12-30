<?php

namespace Milwad\LaravelValidate\Rules;

use Illuminate\Contracts\Validation\Rule;

class ValidEgyptianNationalId implements Rule
{
    /**
     * Governorate codes used in Egyptian national IDs.
     *
     * The 27 governorates, plus 88 for Egyptians born abroad.
     */
    private const GOVERNORATE_CODES = [
        '01', '02', '03', '04',
        '11', '12', '13', '14', '15', '16', '17', '18', '19',
        '21', '22', '23', '24', '25', '26', '27', '28', '29',
        '31', '32', '33', '34', '35',
        '88',
    ];

    /**
     * Check Egyptian national ID is valid.
     *
     * Structural validation only: 14 digits, a century digit (2 for the
     * 1900s, 3 for the 2000s), a real birth date that is not in the
     * future, and a known governorate code. The final check digit is
     * not verified, as its algorithm is not publicly documented.
     * Arabic-Indic digits are normalized before validation.
     */
    public function passes($attribute, $value): bool
    {
        if (! is_string($value) && ! is_int($value)) {
            return false;
        }

        $value = strtr((string) $value, [
            '٠' => '0', '١' => '1', '٢' => '2', '٣' => '3', '٤' => '4',
            '٥' => '5', '٦' => '6', '٧' => '7', '٨' => '8', '٩' => '9',
            '۰' => '0', '۱' => '1', '۲' => '2', '۳' => '3', '۴' => '4',
            '۵' => '5', '۶' => '6', '۷' => '7', '۸' => '8', '۹' => '9',
        ]);

        if (! preg_match('/^\d{14}$/D', $value)) {
            return false;
        }

        $century = match ($value[0]) {
            '2' => 1900,
            '3' => 2000,
            default => null,
        };

        if ($century === null) {
            return false;
        }

        $year = $century + (int) substr($value, 1, 2);
        $month = (int) substr($value, 3, 2);
        $day = (int) substr($value, 5, 2);

        if (! checkdate($month, $day, $year)) {
            return false;
        }

        if (sprintf('%04d-%02d-%02d', $year, $month, $day) > date('Y-m-d')) {
            return false;
        }

        return in_array(substr($value, 7, 2), self::GOVERNORATE_CODES, true);
    }

    /**
     * Get the validation error message.
     */
    public function message(): string
    {
        return __('validate.egyptian-national-id');
    }
}
