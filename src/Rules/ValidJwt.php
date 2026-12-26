<?php

namespace Milwad\LaravelValidate\Rules;

use Illuminate\Contracts\Validation\Rule;

class ValidJwt implements Rule
{
    /**
     * Check jwt is valid.
     */
    public function passes($attribute, $value): bool
    {
        if (! is_string($value) || ! preg_match('/^[A-Za-z0-9_-]+(?:\.[A-Za-z0-9_-]+){2}$/D', $value)) {
            return false;
        }

        [$header, $payload, $signature] = explode('.', $value);
        $header = json_decode($this->decodeSegment($header));
        $claims = json_decode($this->decodeSegment($payload));

        return is_object($header) && is_string($header->alg ?? null)
            && $header->alg !== '' && strtolower($header->alg) !== 'none'
            && is_object($claims) && $this->decodeSegment($signature) !== '';
    }

    private function decodeSegment(string $segment): string
    {
        $decoded = base64_decode(strtr($segment, '-_', '+/'), true);
        if ($decoded === false || rtrim(strtr(base64_encode($decoded), '+/', '-_'), '=') !== $segment) {
            return '';
        }

        return $decoded;
    }

    /**
     * Get the validation error message.
     */
    public function message(): string
    {
        return __('validate.jwt');
    }
}
