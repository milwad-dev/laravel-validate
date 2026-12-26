<?php

namespace Milwad\LaravelValidate\Rules;

use Illuminate\Contracts\Validation\Rule;

class ValidHtmlTag implements Rule
{
    /**
     * Check html tag is valid.
     */
    public function passes($attribute, $value): bool
    {
        if (! is_string($value) || ! preg_match('/^<[a-z]/i', $value)) {
            return false;
        }

        // Match one root element. Quoted attribute values may contain angle brackets.
        $tag = <<<'REGEX'
~\G(?:</([a-z][a-z0-9:-]*)\s*>|<([a-z][a-z0-9:-]*)(?:\s+[^\s"'<>=/]+(?:\s*=\s*(?:"[^"]*"|'[^']*'|[^\s"'<>=`]+))?)*\s*(/?)>)~i
REGEX;
        $void = ['area', 'base', 'br', 'col', 'embed', 'hr', 'img', 'input', 'link', 'meta', 'param', 'source', 'track', 'wbr'];
        $stack = [];
        $offset = 0;
        do {
            if (! preg_match($tag, $value, $match, 0, $offset)) {
                return false;
            }

            $offset += strlen($match[0]);
            if ($match[1] !== '') {
                if (array_pop($stack) !== strtolower($match[1])) {
                    return false;
                }
            } elseif ($match[3] === '' && ! in_array(strtolower($match[2]), $void, true)) {
                $stack[] = strtolower($match[2]);
            }

            if (empty($stack)) {
                return $offset === strlen($value);
            }

            $offset = strpos($value, '<', $offset);
        } while ($offset !== false);

        return false;
    }

    /**
     * Get the validation error message.
     */
    public function message(): string
    {
        return __('validate.html-tag');
    }
}
