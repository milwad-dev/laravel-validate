<?php

namespace Milwad\LaravelValidate\Tests\Rules;

use Milwad\LaravelValidate\Rules\ValidIpAddressIPV6;
use Milwad\LaravelValidate\Tests\TestCase;

class ValidIpAddressIPV6Test extends TestCase
{
    /**
     * Test ipv6 address is valid.
     */
    public function test_ipv6_address_is_valid()
    {
        $rules = ['ipv6_address' => [new ValidIpAddressIPV6]];
        $data = ['ipv6_address' => '2001:db8:3333:4444:5555:6666:7777:8888'];
        $passes = $this->app['validator']->make($data, $rules)->passes();

        $this->assertTrue($passes);
    }

    /**
     * Test ipv6 address is not valid.
     */
    public function test_ipv6_address_is_not_valid()
    {
        $rules = ['ipv6_address' => [new ValidIpAddressIPV6]];
        $data = ['ipv6_address' => '12345671213145131212'];
        $passes = $this->app['validator']->make($data, $rules)->passes();

        $this->assertFalse($passes);
    }

    /**
     * Test different valid ipv6 addresses.
     *
     * @return void
     */
    public function test_different_ipv6_addresses_are_valid()
    {
        $rules = ['ipv6_address' => [new ValidIpAddressIPV6]];
        $addresses = [
            '::',
            '::1',
            '2001:db8::8a2e:370:7334',
            '::ffff:192.0.2.1',
            '1:2:3:4:5:6:192.0.2.1',
            'fe80::1%eth0',
        ];

        foreach ($addresses as $address) {
            $passes = $this->app['validator']->make(['ipv6_address' => $address], $rules)->passes();

            $this->assertTrue($passes, "The address '$address' must be valid.");
        }
    }

    /**
     * Test text that only contains or resembles an ipv6 address is not valid.
     *
     * @return void
     */
    public function test_malformed_ipv6_addresses_are_not_valid()
    {
        $rules = ['ipv6_address' => [new ValidIpAddressIPV6]];
        $addresses = [
            '1:2:3:4:5:6:7:8:9',
            '1::2::3',
            '12345::1',
            '2001:db8::g',
            'ip ::1',
            '2001:db8::1%eth0',
            "::1\n",
        ];

        foreach ($addresses as $address) {
            $passes = $this->app['validator']->make(['ipv6_address' => $address], $rules)->passes();

            $this->assertFalse($passes, "The address '$address' must not be valid.");
        }
    }
}
