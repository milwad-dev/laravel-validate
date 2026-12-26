<?php

namespace Milwad\LaravelValidate\Tests\Rules;

use Milwad\LaravelValidate\Rules\ValidJalaliDate;
use Milwad\LaravelValidate\Tests\TestCase;

class ValidJalaliDateTest extends TestCase
{
    /**
     * Test jalali date is correct.
     */
    public function test_jalali_date_is_correct()
    {
        $rules = ['jalali_date' => [new ValidJalaliDate]];
        $data = ['jalali_date' => '1384/8/25'];
        $passes = $this->app['validator']->make($data, $rules)->passes();

        $this->assertTrue($passes);
    }

    /**
     * Test jalali date is not correct.
     */
    public function test_jalali_date_is_not_correct()
    {
        $rules = ['jalali_date' => [new ValidJalaliDate]];
        $data = ['jalali_date' => '2016/15/25'];
        $passes = $this->app['validator']->make($data, $rules)->passes();

        $this->assertFalse($passes);
    }

    /**
     * Test jalali date is not string.
     */
    public function test_jalali_date_is_not_string()
    {
        $rules = ['jalali_date' => [new ValidJalaliDate]];
        $data = ['jalali_date' => ['2016/15/25']];
        $passes = $this->app['validator']->make($data, $rules)->passes();

        $this->assertFalse($passes);
    }

    /**
     * Test jalali date is correct with different default character.
     */
    public function test_jalali_date_is_correct_with_different_default_character()
    {
        $rules = ['jalali_date' => [new ValidJalaliDate('-')]];
        $data = ['jalali_date' => '1384-8-25'];
        $passes = $this->app['validator']->make($data, $rules)->passes();

        $this->assertTrue($passes);
    }

    /**
     * Test jalali date is not correct with different default character.
     */
    public function test_jalali_date_is_not_correct_with_different_default_character()
    {
        $rules = ['jalali_date' => [new ValidJalaliDate('-')]];
        $data = ['jalali_date' => '2016/15/25'];
        $passes = $this->app['validator']->make($data, $rules)->passes();

        $this->assertFalse($passes);
    }

    /**
     * Test the last month has 30 days in a leap year only.
     */
    public function test_jalali_date_checks_the_leap_year()
    {
        $rule = new ValidJalaliDate;

        foreach ([1375, 1379, 1387, 1391, 1395, 1399, 1403, 1408] as $year) {
            $this->assertTrue($rule->passes('jalali_date', "$year/12/30"));
            $this->assertFalse($rule->passes('jalali_date', "$year/12/31"));
        }

        foreach ([1396, 1400, 1401, 1402, 1404, 1405, 1406, 1407] as $year) {
            $this->assertTrue($rule->passes('jalali_date', "$year/12/29"));
            $this->assertFalse($rule->passes('jalali_date', "$year/12/30"));
        }
    }

    /**
     * Test jalali date is not correct when a part is missing or is not a number.
     */
    public function test_jalali_date_is_not_correct_with_malformed_parts()
    {
        $rule = new ValidJalaliDate;

        foreach (['1384/8', '1384/8/25/1', '1384//25', 'a/b/c', '1384/8/25x', '99999999999999999999/1/1'] as $date) {
            $this->assertFalse($rule->passes('jalali_date', $date), $date);
        }
    }
}
