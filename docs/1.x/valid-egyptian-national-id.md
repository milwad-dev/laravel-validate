## ValidEgyptianNationalId

If you want to validate an Egyptian national ID, you can use the `ValidEgyptianNationalId` rule:

```php
use Milwad\LaravelValidate\Rules\ValidEgyptianNationalId;

return [
    'national-id' => ['required', new ValidEgyptianNationalId()], // national-id => 30001010112345
];
```

The Egyptian national ID is 14 digits:

| Position | Meaning |
|----------|---------|
| 1 | Century: `2` for the 1900s, `3` for the 2000s |
| 2-7 | Birth date as `YYMMDD` |
| 8-9 | Governorate code (`88` for Egyptians born abroad) |
| 10-13 | Serial number |
| 14 | Check digit |

This rule performs structural validation only: it checks the length, the
century digit, that the birth date is a real date and not in the future, and
that the governorate code is one of the 27 governorates or `88`. The final
check digit is not verified, as its algorithm is not publicly documented, so a
structurally valid value is not guaranteed to be an issued national ID.

Arabic-Indic digits are accepted and normalized before validation, so
`٣٠٠٠١٠١٠١١٢٣٤٥` is treated the same as `30001010112345`.
