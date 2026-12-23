## ValidNanoAddress

If you want to validate a Nano (XNO) address, you can use the `ValidNanoAddress` rule:

```php
use Milwad\LaravelValidate\Rules\ValidNanoAddress;

return [
    'wallet' => ['required', new ValidNanoAddress()], // wallet => nano_3t6k35gi95xu6tergt6p69ck76ogmitsa8mnijtpxm9fkcm736xtoncuohr3
];
```

The address must start with `nano_` (or the legacy `xrb_`) followed by 60 characters of Nano's base32 alphabet (`13456789abcdefghijkmnopqrstuwxyz`).

The last 8 characters are a checksum: a Blake2b hash of the public key encoded in the first 52 characters. It is checked, so a typo in an address is caught.
