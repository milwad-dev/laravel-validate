<?php

namespace Milwad\LaravelValidate\Tests\Rules;

use Milwad\LaravelValidate\Rules\ValidNationalCard;
use Milwad\LaravelValidate\Tests\TestCase;

class ValidNationalCardTest extends TestCase
{
    /**
     * Test national code is valid.
     */
    public function test_national_code_is_valid()
    {
        $rules = ['national_card' => [new ValidNationalCard]];
        $data = ['national_card' => '0151016437'];
        $passes = $this->app['validator']->make($data, $rules)->passes();

        $this->assertTrue($passes);
    }

    /**
     * Test national code is not valid.
     */
    public function test_national_code_is_not_valid()
    {
        $rules = ['national_card' => [new ValidNationalCard]];

        $validator = $this->app['validator']->make(['national_card' => '0151016438'], $rules)->passes();
        $this->assertFalse($validator);

        $validator = $this->app['validator']->make(['national_card' => '101010'], $rules)->passes();
        $this->assertFalse($validator);
    }

    /**
     * Test only one check digit is valid for the first nine digits.
     */
    public function test_national_code_has_one_valid_check_digit()
    {
        $rules = ['national_card' => [new ValidNationalCard]];

        foreach (range(0, 9) as $digit) {
            $passes = $this->app['validator']->make(['national_card' => "123456789$digit"], $rules)->passes();

            $this->assertSame($digit === 1, $passes, "123456789$digit");
        }
    }
}
