---
title: "limitWords"
parent: Methods
nav_order:
---

# limitWords

Keeps up to 100 words by default. Whitespace separates words, and punctuation stays attached.
Inputs within the limit keep their original spacing and ending. When truncating, the method
preserves spacing between retained words and appends `'...'`. A limit below one returns only the ending.

## Usage

```php
$string = 'The quick brown fox';
echo SM::limitWords($string, 3);
// The quick brown...

// or fluent
echo SM::make($string)->limitWords(3);
// The quick brown...
```

## More examples

```php
// set ending string
echo SM::limitWords($string, 3, '[...]');
// The quick brown[...]
```
