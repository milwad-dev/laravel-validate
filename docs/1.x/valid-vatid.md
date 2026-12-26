## ValidVatId

Checks two letters followed by 1–12 digits. Single spaces, periods and hyphens may separate digits or follow the prefix. This format check does not verify national VAT rules or registration.

```php
use Milwad\LaravelValidate\Rules\ValidVatId;

return [
    'vatid' => ['required', new ValidVatId()], // vatid => EL123456789
];
```
