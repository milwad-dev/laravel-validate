## ValidDuplicate

Checks that each Unicode code point occurs at most once. Integers are checked as decimal strings.

```php
use Milwad\LaravelValidate\Rules\ValidDuplicate;

return [
    'duplicate' => ['required', new ValidDuplicate()], // duplicate => 123456
];
```
