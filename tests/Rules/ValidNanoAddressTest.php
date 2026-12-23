<?php

namespace Milwad\LaravelValidate\Tests\Rules;

use Milwad\LaravelValidate\LaravelValidateServiceProvider;
use Milwad\LaravelValidate\Rules\ValidNanoAddress;
use Milwad\LaravelValidate\Tests\TestCase;

class ValidNanoAddressTest extends TestCase
{
    /**
     * Real addresses: the genesis account and the burn address, in both prefixes.
     */
    private const VALID = [
        'nano_3t6k35gi95xu6tergt6p69ck76ogmitsa8mnijtpxm9fkcm736xtoncuohr3',
        'xrb_3t6k35gi95xu6tergt6p69ck76ogmitsa8mnijtpxm9fkcm736xtoncuohr3',
        'nano_1111111111111111111111111111111111111111111111111111hifc8npp',
    ];

    /**
     * Test nano address is valid.
     */
    public function test_nano_address_is_valid()
    {
        foreach (self::VALID as $address) {
            $this->assertTrue($this->validate($address), "Expected '$address' to be valid.");
        }
    }

    /**
     * Test nano address is not valid.
     */
    public function test_nano_address_is_not_valid()
    {
        $invalid = [
            'nano_3t6k35gi95xu6tergt6p69ck76ogmitsa8mnijtpxm9fkcm736xtoncuohr1', // wrong checksum
            'nano_3t6k35gi95xu6tergt6p69ck76ogmitsa8mnijtpxm9fkcm736xtoncuohr', // too short
            'nano_3t6k35gi95xu6tergt6p69ck76ogmitsa8mnijtpxm9fkcm736xtoncuohr33', // too long
            'nano_2t6k35gi95xu6tergt6p69ck76ogmitsa8mnijtpxm9fkcm736xtoncuohr3', // 2 is not in the alphabet
            'NANO_3T6K35GI95XU6TERGT6P69CK76OGMITSA8MNIJTPXM9FKCM736XTONCUOHR3', // upper case
            'ban_3t6k35gi95xu6tergt6p69ck76ogmitsa8mnijtpxm9fkcm736xtoncuohr3', // other prefix
            "nano_3t6k35gi95xu6tergt6p69ck76ogmitsa8mnijtpxm9fkcm736xtoncuohr3\n", // trailing newline
            '1KFHE7w8BhaENAswwryaoccDb6qcT6DbYY',
            'loremipsum',
        ];

        foreach ($invalid as $address) {
            $this->assertFalse($this->validate($address), "Expected '$address' to be invalid.");
        }
    }

    /**
     * Test nano address rule as a string rule when using container.
     */
    public function test_nano_address_as_string_rule()
    {
        config(['laravel-validate.using_container' => true]);
        (new LaravelValidateServiceProvider($this->app))->boot();

        $this->assertTrue($this->app['validator']->make(['address' => self::VALID[0]], ['address' => 'ValidNanoAddress'])->passes());
        $this->assertFalse($this->app['validator']->make(['address' => 'loremipsum'], ['address' => 'ValidNanoAddress'])->passes());
    }

    private function validate(string $address): bool
    {
        return $this->app['validator']
            ->make(['address' => $address], ['address' => [new ValidNanoAddress]])
            ->passes();
    }
}
