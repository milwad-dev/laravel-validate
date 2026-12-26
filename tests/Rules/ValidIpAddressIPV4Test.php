<?php

namespace Milwad\LaravelValidate\Tests\Rules;

use Milwad\LaravelValidate\Rules\ValidIpAddressIPV4;
use Milwad\LaravelValidate\Tests\TestCase;

class ValidIpAddressIPV4Test extends TestCase
{
    /**
     * Test ipv4 address is valid.
     */
    public function test_ipv4_address_is_valid()
    {
        $rules = ['ipv4_address' => [new ValidIpAddressIPV4]];
        $data = ['ipv4_address' => '129.144.50.56'];
        $passes = $this->app['validator']->make($data, $rules)->passes();

        $this->assertTrue($passes);
    }

    /**
     * Test ipv4 address is not valid.
     */
    public function test_ipv4_address_is_not_valid()
    {
        $rules = ['ipv4_address' => [new ValidIpAddressIPV4]];
        $data = ['ipv4_address' => '123456789'];
        $passes = $this->app['validator']->make($data, $rules)->passes();

        $this->assertFalse($passes);
    }

    /**
     * Test different valid ipv4 addresses.
     *
     * @return void
     */
    public function test_different_ipv4_addresses_are_valid()
    {
        $rules = ['ipv4_address' => [new ValidIpAddressIPV4]];
        $addresses = [
            '0.0.0.0',
            '127.0.0.1',
            '255.255.255.255',
        ];

        foreach ($addresses as $address) {
            $passes = $this->app['validator']->make(['ipv4_address' => $address], $rules)->passes();

            $this->assertTrue($passes, "The address '$address' must be valid.");
        }
    }

    /**
     * Test text that only contains or resembles an ipv4 address is not valid.
     *
     * @return void
     */
    public function test_malformed_ipv4_addresses_are_not_valid()
    {
        $rules = ['ipv4_address' => [new ValidIpAddressIPV4]];
        $addresses = [
            '1.2.3.456',
            '1.2.3.4.5',
            '1.2.3',
            'ip 1.2.3.4',
            '1.2.3.4/24',
            "1.2.3.4\n",
        ];

        foreach ($addresses as $address) {
            $passes = $this->app['validator']->make(['ipv4_address' => $address], $rules)->passes();

            $this->assertFalse($passes, "The address '$address' must not be valid.");
        }
    }
}
