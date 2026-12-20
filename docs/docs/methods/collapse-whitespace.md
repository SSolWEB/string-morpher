---
title: "collapseWhitespace"
parent: Methods
nav_order:
---

# collapseWhitespace

This method collapses consecutive runs of whitespace characters (including spaces, tabs, newlines, carriage returns, vertical tabs, form feeds, and Unicode whitespace such as non-breaking spaces) into a single ASCII space, and trims leading and trailing whitespace.

## Usage

```php
$string = "  a \n  b\tc  ";
$string = SM::collapseWhitespace($string);
// or
$string = SM::make($string)
    ->collapseWhitespace();

echo $string; // a b c
```

## More examples

```php
echo SM::collapseWhitespace("   hello   ");
// hello

echo SM::collapseWhitespace("\u{00A0}Olá\t\tmundo\n café\u{3000}");
// Olá mundo café

echo SM::collapseWhitespace("   \t\n  ");
// '' (empty string)

// Chaining in a pipeline
$cleaned = SM::make("  Hello \n\t World  ")
    ->collapseWhitespace()
    ->toLower();

echo $cleaned; // hello world
```
