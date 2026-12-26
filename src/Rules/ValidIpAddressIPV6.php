<?php

namespace Milwad\LaravelValidate\Rules;

use Illuminate\Contracts\Validation\Rule;

class ValidIpAddressIPV6 implements Rule
{
    /**
     * Check ip address (ipv6) is valid.
     */
    public function passes($attribute, $value): bool
    {
        if (! is_string($value)) {
            return false;
        }

        // filter_var() does not know the zone of a link-local address, for ex (fe80::1%eth0)
        $value = preg_replace('/^(fe80:.*)%[0-9a-z]+$/iD', '$1', $value);

        return filter_var($value, FILTER_VALIDATE_IP, FILTER_FLAG_IPV6) !== false;
    }

    /**
     * Get the validation error message.
     */
    public function message(): string
    {
        return __('validate.ipv6');
    }
}
