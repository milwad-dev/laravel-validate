## ValidCreditCard

Checks 12–19 digits using the Luhn checksum. Single spaces or hyphens may separate digits. This check cannot establish whether a card has been issued.

```php
use Milwad\LaravelValidate\Rules\ValidCreditCard;

return [
    'credit_card' => ['required', new ValidCreditCard()], // credit_card => 4111111111111111
];
```
