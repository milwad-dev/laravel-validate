<?php

namespace Milwad\LaravelValidate\Utils;

class Blake2b
{
    /**
     * Initialization vector (big-endian hex), RFC 7693.
     */
    private const IV = [
        '6a09e667f3bcc908', 'bb67ae8584caa73b', '3c6ef372fe94f82b', 'a54ff53a5f1d36f1',
        '510e527fade682d1', '9b05688c2b3e6c1f', '1f83d9abfb41bd6b', '5be0cd19137e2179',
    ];

    /**
     * Message word schedule for the 12 rounds.
     */
    private const SIGMA = [
        [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15],
        [14, 10, 4, 8, 9, 15, 13, 6, 1, 12, 0, 2, 11, 7, 5, 3],
        [11, 8, 12, 0, 5, 2, 15, 13, 10, 14, 3, 6, 7, 1, 9, 4],
        [7, 9, 3, 1, 13, 12, 11, 14, 2, 6, 5, 10, 4, 0, 15, 8],
        [9, 0, 5, 7, 2, 4, 10, 15, 14, 1, 11, 12, 6, 8, 3, 13],
        [2, 12, 6, 10, 0, 11, 8, 3, 4, 13, 7, 5, 15, 14, 1, 9],
        [12, 5, 1, 15, 14, 13, 4, 10, 0, 7, 6, 3, 9, 2, 8, 11],
        [13, 11, 7, 14, 12, 1, 3, 9, 5, 0, 15, 4, 8, 6, 2, 10],
        [6, 15, 14, 9, 11, 3, 0, 8, 12, 2, 13, 7, 1, 4, 10, 5],
        [10, 2, 8, 4, 7, 6, 1, 5, 15, 11, 9, 14, 3, 12, 13, 0],
        [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15],
        [14, 10, 4, 8, 9, 15, 13, 6, 1, 12, 0, 2, 11, 7, 5, 3],
    ];

    private const BLOCK = 128;

    private static ?array $iv = null;

    /**
     * Get the unkeyed BLAKE2b hash of the given string as raw bytes.
     * The output length (1 to 64 bytes) is part of the hash parameters,
     * so a 5-byte hash is not the first 5 bytes of a longer one.
     */
    public static function hash(string $input, int $length = 64): string
    {
        self::$iv ??= array_map(
            fn (string $hex) => unpack('J', hex2bin($hex))[1],
            self::IV,
        );

        $h = self::$iv;
        $h[0] ^= 0x01010000 ^ $length;

        $blocks = $input === '' ? [''] : str_split($input, self::BLOCK);
        $last = count($blocks) - 1;
        $counter = 0;

        foreach ($blocks as $index => $block) {
            $counter += strlen($block);
            $words = array_values(unpack('P16', str_pad($block, self::BLOCK, "\x00")));
            self::compress($h, $words, $counter, $index === $last);
        }

        return substr(pack('P8', ...$h), 0, $length);
    }

    /**
     * The compression function F.
     */
    private static function compress(array &$h, array $m, int $counter, bool $final): void
    {
        $v = array_merge($h, self::$iv);
        $v[12] ^= $counter;
        if ($final) {
            $v[14] = ~$v[14];
        }

        foreach (self::SIGMA as $s) {
            self::mix($v, 0, 4, 8, 12, $m[$s[0]], $m[$s[1]]);
            self::mix($v, 1, 5, 9, 13, $m[$s[2]], $m[$s[3]]);
            self::mix($v, 2, 6, 10, 14, $m[$s[4]], $m[$s[5]]);
            self::mix($v, 3, 7, 11, 15, $m[$s[6]], $m[$s[7]]);
            self::mix($v, 0, 5, 10, 15, $m[$s[8]], $m[$s[9]]);
            self::mix($v, 1, 6, 11, 12, $m[$s[10]], $m[$s[11]]);
            self::mix($v, 2, 7, 8, 13, $m[$s[12]], $m[$s[13]]);
            self::mix($v, 3, 4, 9, 14, $m[$s[14]], $m[$s[15]]);
        }

        for ($i = 0; $i < 8; $i++) {
            $h[$i] ^= $v[$i] ^ $v[$i + 8];
        }
    }

    /**
     * The mixing function G.
     */
    private static function mix(array &$v, int $a, int $b, int $c, int $d, int $x, int $y): void
    {
        $v[$a] = self::add(self::add($v[$a], $v[$b]), $x);
        $v[$d] = self::rotr($v[$d] ^ $v[$a], 32);
        $v[$c] = self::add($v[$c], $v[$d]);
        $v[$b] = self::rotr($v[$b] ^ $v[$c], 24);
        $v[$a] = self::add(self::add($v[$a], $v[$b]), $y);
        $v[$d] = self::rotr($v[$d] ^ $v[$a], 16);
        $v[$c] = self::add($v[$c], $v[$d]);
        $v[$b] = self::rotr($v[$b] ^ $v[$c], 63);
    }

    /**
     * Addition modulo 2^64 without overflowing to float.
     */
    private static function add(int $a, int $b): int
    {
        $low = ($a & 0xFFFFFFFF) + ($b & 0xFFFFFFFF);
        $high = (($a >> 32) & 0xFFFFFFFF) + (($b >> 32) & 0xFFFFFFFF) + ($low >> 32);

        return (($high & 0xFFFFFFFF) << 32) | ($low & 0xFFFFFFFF);
    }

    /**
     * Rotate a 64-bit word right by $n bits (0 < $n < 64).
     */
    private static function rotr(int $x, int $n): int
    {
        return (($x >> $n) & (PHP_INT_MAX >> ($n - 1))) | ($x << (64 - $n));
    }
}
