<?php

namespace Milwad\LaravelValidate\Rules;

use Illuminate\Contracts\Validation\Rule;

class ValidJalaliDate implements Rule
{
    /**
     * The years in which the 33-year cycle of the leap years starts again.
     */
    protected const CYCLE_YEARS = [
        -61, 9, 38, 199, 426, 686, 756, 818, 1111, 1181, 1210,
        1635, 2060, 2097, 2192, 2262, 2324, 2394, 2456, 3178,
    ];

    public function __construct(
        public string $character = '/',
    ) {}

    /**
     * Check jalali date is valid.
     */
    public function passes($attribute, $value): bool
    {
        if ($this->character === '' || ! is_string($value)) {
            return false;
        }

        $date = explode($this->character, $value);

        if (count($date) !== 3) {
            return false;
        }

        foreach ($date as $part) {
            if (! preg_match('/^ *-?\d{1,4} *$/D', $part)) {
                return false;
            }
        }

        return $this->checkValidDate((int) $date[0], (int) $date[1], (int) $date[2]);
    }

    /**
     * Get the validation error message.
     */
    public function message(): string
    {
        return __('validate.jalali_date');
    }

    /**
     * Checking whether the date is a Jalali date or not.
     */
    protected function checkValidDate(int $year, int $month, int $day): bool
    {
        return ($year >= -61 && $year <= 3177)
            && ($month >= 1 && $month <= 12)
            && $day >= 1 && $day <= $this->jalaliMonthLength($year, $month, $day);
    }

    /**
     * Getting the number of days through the length of the month.
     */
    protected function jalaliMonthLength(int $year, int $month, int $day): int
    {
        if ($month === 12) {
            return $this->isLeapYear($year) ? 30 : 29;
        }
        if ($month <= 6) {
            return 31;
        }

        return 30;
    }

    /**
     * Checking whether the Jalali year is a leap year or not.
     *
     * @see https://github.com/jalaali/jalaali-js
     */
    protected function isLeapYear(int $year): bool
    {
        $start = self::CYCLE_YEARS[0];

        foreach (self::CYCLE_YEARS as $next) {
            if ($year < $next) {
                break;
            }

            $start = $next;
        }

        $length = $next - $start;
        $n = $year - $start;

        if ($length - $n < 6) {
            $n += intdiv($length + 4, 33) * 33 - $length;
        }

        return (($n + 1) % 33 - 1) % 4 === 0;
    }
}
