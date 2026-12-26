## ValidJwt

Checks the compact three-part JWT format, Base64URL encoding, JSON header and claims objects, and a nonempty signature segment. The header must name an algorithm other than `none`. Use a JWT library to authenticate the signature and verify claims such as expiry, issuer and audience.

```php
use Milwad\LaravelValidate\Rules\ValidJwt;

return [
    'jwt' => ['required', new ValidJwt()], // jwt => eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJPbmxpbmUgSldUIEJ1aWxkZXIiLCJpYXQiOjE2ODk0MTc2MDEsImV4cCI6MTcyMDk1MzYwMSwiYXVkIjoid3d3LmV4YW1wbGUuY29tIiwic3ViIjoianJvY2tldEBleGFtcGxlLmNvbSIsIkdpdmVuTmFtZSI6IkpvaG5ueSIsIlN1cm5hbWUiOiJSb2NrZXQiLCJFbWFpbCI6Impyb2NrZXRAZXhhbXBsZS5jb20iLCJSb2xlIjpbIk1hbmFnZXIiLCJQcm9qZWN0IEFkbWluaXN0cmF0b3IiXX0.CkbMklirbZiqG4ebCfd53tNgtXBFyYaRIwCCWdakios
];
```
