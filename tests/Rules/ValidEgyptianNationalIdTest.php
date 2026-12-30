<?php

namespace Milwad\LaravelValidate\Tests\Rules;

use Milwad\LaravelValidate\Rules\ValidEgyptianNationalId;
use Milwad\LaravelValidate\Tests\TestCase;

class ValidEgyptianNationalIdTest extends TestCase
{
    private function passes($value): bool
    {
        $rules = ['national_id' => [new ValidEgyptianNationalId]];

        return $this->app['validator']->make(['national_id' => $value], $rules)->passes();
    }

    /**
     * Test Egyptian national ID is valid.
     *
     * All values are synthetic examples, not real national IDs.
     */
    public function test_egyptian_national_id_is_valid(): void
    {
        // Born 2000-01-01, governorate 01 (Cairo).
        $this->assertTrue($this->passes('30001010112345'));
        // Born 1990-05-15, governorate 21 (Giza).
        $this->assertTrue($this->passes('29005152112345'));
        // Born 2001-12-31, governorate 88 (born abroad).
        $this->assertTrue($this->passes('30112318812345'));
        // Leap day in a leap year: 2000-02-29.
        $this->assertTrue($this->passes('30002290112345'));
        // Integer input.
        $this->assertTrue($this->passes(30001010112345));
    }

    public function test_egyptian_national_id_accepts_arabic_indic_digits(): void
    {
        // 30001010112345 written with Arabic-Indic digits.
        $this->assertTrue($this->passes('٣٠٠٠١٠١٠١١٢٣٤٥'));
        // The same value written with Eastern Arabic-Indic digits.
        $this->assertTrue($this->passes('۳۰۰۰۱۰۱۰۱۱۲۳۴۵'));
    }

    /**
     * Test Egyptian national ID is not valid.
     */
    public function test_egyptian_national_id_is_not_valid(): void
    {
        // Wrong length.
        $this->assertFalse($this->passes('3000101011234'));
        $this->assertFalse($this->passes('300010101123456'));
        // Non-digit characters and surrounding whitespace.
        $this->assertFalse($this->passes('3000101011234a'));
        $this->assertFalse($this->passes(' 30001010112345'));
        $this->assertFalse($this->passes("30001010112345\n"));
        // Unknown century digit.
        $this->assertFalse($this->passes('10001010112345'));
        $this->assertFalse($this->passes('40001010112345'));
        // Not a real birth date.
        $this->assertFalse($this->passes('30013010112345')); // Month 13.
        $this->assertFalse($this->passes('30001320112345')); // Day 32.
        $this->assertFalse($this->passes('30004310112345')); // April 31.
        $this->assertFalse($this->passes('20002290112345')); // 1900 was not a leap year.
        $this->assertFalse($this->passes('30000000112345')); // Month and day 00.
        // Birth date in the future.
        $this->assertFalse($this->passes('39901010112345'));
        // Unknown governorate codes.
        $this->assertFalse($this->passes('30001010012345'));
        $this->assertFalse($this->passes('30001010512345'));
        $this->assertFalse($this->passes('30001011012345'));
        $this->assertFalse($this->passes('30001012012345'));
        $this->assertFalse($this->passes('30001013012345'));
        $this->assertFalse($this->passes('30001013612345'));
        $this->assertFalse($this->passes('30001019912345'));
        // Wrong types and empty values, checked on the rule directly:
        // Laravel skips non-implicit rules for empty values, so these
        // would pass through the validator without the rule running.
        foreach ([null, true, '', ['30001010112345']] as $value) {
            $this->assertFalse((new ValidEgyptianNationalId)->passes('national_id', $value));
        }
    }
}
