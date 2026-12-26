<?php

namespace Milwad\LaravelValidate\Rules;

use Illuminate\Contracts\Validation\Rule;

class ValidBitcoinAddress implements Rule
{
    /**
     * Check bitcoin address is valid.
     */
    public function passes($attribute, $value): bool
    {
        if (! is_string($value) || strlen($value) > 90) {
            return false;
        }

        return str_starts_with(strtolower($value), 'bc1')
            ? $this->validWitnessAddress($value)
            : $this->validLegacyAddress($value);
    }

    private function validLegacyAddress(string $address): bool
    {
        if (! preg_match('/^[13][1-9A-HJ-NP-Za-km-z]{25,34}$/D', $address)) {
            return false;
        }

        $alphabet = '123456789ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz';
        $number = '0';
        foreach (str_split($address) as $digit) {
            $number = bcadd(bcmul($number, '58', 0), (string) strpos($alphabet, $digit), 0);
        }

        $bytes = '';
        while ($number !== '0') {
            $bytes = chr((int) bcmod($number, '256', 0)).$bytes;
            $number = bcdiv($number, '256', 0);
        }

        $bytes = str_repeat("\0", strspn($address, '1')).$bytes;
        if (strlen($bytes) !== 25 || ! in_array(ord($bytes[0]), [0, 5], true)) {
            return false;
        }

        $hash = hash('sha256', hash('sha256', substr($bytes, 0, 21), true), true);

        return hash_equals(substr($hash, 0, 4), substr($bytes, 21));
    }

    /**
     * Mainnet SegWit addresses use Bech32 for v0 and Bech32m for v1–16 (BIP 173/350).
     */
    private function validWitnessAddress(string $address): bool
    {
        if (strlen($address) < 14 || (strtolower($address) !== $address && strtoupper($address) !== $address)) {
            return false;
        }

        $words = [];
        foreach (str_split(substr(strtolower($address), 3)) as $char) {
            $word = strpos('qpzry9x8gf2tvdw0s3jn54khce6mua7l', $char);
            if ($word === false) {
                return false;
            }
            $words[] = $word;
        }

        $version = $words[0];
        $program = array_slice($words, 1, -6);
        $length = intdiv(count($program) * 5, 8);
        $padding = count($program) * 5 % 8;
        if ($version > 16 || $length < 2 || $length > 40 || $padding > 4
            || (end($program) & ((1 << $padding) - 1)) !== 0
            || ($version === 0 && ! in_array($length, [20, 32], true))) {
            return false;
        }

        // Expand the human-readable prefix "bc" into high bits, separator and low bits.
        $checksum = 1;
        $generators = [0x3B6A57B2, 0x26508E6D, 0x1EA119FA, 0x3D4233DD, 0x2A1462B3];
        foreach ([3, 3, 0, 2, 3, ...$words] as $word) {
            $high = $checksum >> 25;
            $checksum = (($checksum & 0x1FFFFFF) << 5) ^ $word;
            foreach ($generators as $bit => $generator) {
                if ($high & (1 << $bit)) {
                    $checksum ^= $generator;
                }
            }
        }

        return $checksum === ($version === 0 ? 1 : 0x2BC830A3);
    }

    /**
     * Get the validation error message.
     */
    public function message(): string
    {
        return __('validate.bitcoin-address');
    }
}
