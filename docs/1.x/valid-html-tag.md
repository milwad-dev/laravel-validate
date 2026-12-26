## ValidHtmlTag

Checks one element with balanced nested tags, including void elements and self-closing tags. This is a structural check for simple fragments. It does not sanitize HTML or parse the full HTML language.

```php
use Milwad\LaravelValidate\Rules\ValidHtmlTag;

return [
    'html-tag' => ['required', new ValidHtmlTag()], // html-tag => <h1></h1>
];
```
