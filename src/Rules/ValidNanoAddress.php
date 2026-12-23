<?php

namespace Milwad\LaravelValidate\Rules;

use Illuminate\Contracts\Validation\Rule;
use Milwad\LaravelValidate\Utils\Blake2b;

class ValidNanoAddress implements Rule
{
    /**
     * Nano's base32 alphabet (no 0, 2, l or v).
     */
    private const ALPHABET = '13456789abcdefghijkmnopqrstuwxyz';

    /**
     * Check nano (XNO) address is valid.
     */
    public function passes($attribute, $value): bool
    {
        if (! is_string($value) || ! preg_match('/^(?:nano|xrb)_([13][13-9a-km-uw-z]{59})$/D', $value, $matches)) {
            return false;
        }

        $bits = '';
        foreach (str_split($matches[1]) as $char) {
            $bits .= str_pad(decbin(strpos(self::ALPHABET, $char)), 5, '0', STR_PAD_LEFT);
        }

        // 4 zero padding bits, the 256-bit public key, then the 40-bit checksum.
        $publicKey = $this->bitsToBytes(substr($bits, 4, 256));
        $checksum = $this->bitsToBytes(substr($bits, 260, 40));

        return hash_equals(strrev(Blake2b::hash($publicKey, 5)), $checksum);
    }

    /**
     * Convert a string of 0/1 characters to raw bytes.
     */
    private function bitsToBytes(string $bits): string
    {
        $bytes = '';
        foreach (str_split($bits, 8) as $byte) {
            $bytes .= chr(bindec($byte));
        }

        return $bytes;
    }

    /**
     * Get the validation error message.
     */
    public function message(): string
    {
        return __('validate.nano-address');
    }
}
