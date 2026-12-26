## ValidBitcoinAddress

Checks Bitcoin mainnet Base58Check addresses and SegWit addresses, including their checksums. Witness version 0 uses [Bech32](https://bips.dev/173/) and versions 1 through 16 use [Bech32m](https://bips.dev/350/).

```php
use Milwad\LaravelValidate\Rules\ValidBitcoinAddress;

return [
    'bitcoin-address' => ['required', new ValidBitcoinAddress()], // bitcoin-address => 1KFHE7w8BhaENAswwryaoccDb6qcT6DbYY
];
```
