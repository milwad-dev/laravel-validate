<?php

namespace Milwad\LaravelValidate\Tests;

use Milwad\LaravelValidate\LaravelValidateServiceProvider;
use Milwad\LaravelValidate\Rules\ValidPattern;
use PHPUnit\Framework\Attributes\DataProvider;

class RuleInputTest extends TestCase
{
    public static function rules(): iterable
    {
        foreach (glob(__DIR__.'/../src/Rules/Valid*.php') as $path) {
            $name = basename($path, '.php');
            yield $name => ['Milwad\\LaravelValidate\\Rules\\'.$name];
        }
    }

    #[DataProvider('rules')]
    public function test_rule_rejects_arrays_and_booleans(string $class): void
    {
        $rule = $class === ValidPattern::class ? new ValidPattern(2) : new $class;
        foreach ([['abc'], true, false] as $input) {
            $validator = $this->app['validator']->make(['field' => $input], ['field' => [$rule]]);
            $this->assertFalse($validator->passes(), $class.' accepted '.json_encode($input));
        }
    }

    public static function stringRules(): iterable
    {
        yield 'default phone' => ['ValidPhoneNumber', '09366000000', '123'];
        yield 'country phone' => ['ValidPhoneNumber:IR', '09125555555', '02155555555'];
        yield 'default landline' => ['ValidLandlineNumber', '+98212223343', '+12'];
        yield 'country landline' => ['ValidLandlineNumber:IR', '02155555555', '09125555555'];
        yield 'country by name' => ['ValidCountry', 'Iran', 'IR'];
        yield 'country by key' => ['ValidCountry:key', 'IR', 'Iran'];
        yield 'date' => ['ValidJalaliDate', '1403/12/30', '1402/12/30'];
        yield 'custom date separator' => ['ValidJalaliDate:-', '1403-12-30', '1403/12/30'];
        yield 'html' => ['ValidNoHtml', '&lt;b&gt;', '<b>'];
        yield 'strict html' => ['ValidNoHtml:strict', 'hello', '&lt;b&gt;'];
        yield 'pattern' => ['ValidPattern:2', 'ab-cd', 'ab-c'];
        yield 'pattern separator' => ['ValidPattern:2,/', 'ab/cd', 'ab-cd'];
        yield 'singular' => ['ValidSingular:en', 'camera', 'cameras'];
        yield 'plural' => ['ValidPlural:en', 'cameras', 'camera'];
        yield 'iban list' => ['ValidIban:DE,GB', 'GB82WEST12345698765432', 'IR062960000000100324200001'];
    }

    #[DataProvider('stringRules')]
    public function test_string_rule_options(string $rule, string $valid, string $invalid): void
    {
        config(['laravel-validate.using_container' => true]);
        (new LaravelValidateServiceProvider($this->app))->boot();

        $rules = ['field' => 'required|'.$rule];
        $this->assertTrue($this->app['validator']->make(['field' => $valid], $rules)->passes());
        $this->assertFalse($this->app['validator']->make(['field' => $invalid], $rules)->passes());
    }

    public function test_all_locales_have_the_rule_messages(): void
    {
        $keys = array_keys(require __DIR__.'/../lang/en/validate.php');
        foreach (glob(__DIR__.'/../lang/*/validate.php') as $path) {
            $messages = require $path;
            foreach (array_unique([...$keys, 'landline-number', 'latitude', 'longitude', 'vat-id']) as $key) {
                $this->assertNotEmpty($messages[$key] ?? null, "$path missing $key");
            }
        }
    }
}
