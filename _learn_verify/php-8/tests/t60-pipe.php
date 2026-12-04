<?php // min: 8.5
require __DIR__ . '/_h.php';
$slug = ' PHP 8.5 Released '
    |> trim(...)
    |> (fn($s) => str_replace(' ', '-', $s))
    |> (fn($s) => str_replace('.', '', $s))
    |> strtolower(...);
same($slug, 'php-85-released', 'matches the example on php.net/releases/8.5');
same(5 |> (fn($x) => $x + 1) |> (fn($x) => $x * 2), 12, 'left to right');
[$c, $out] = sub('$r = 1 |> fn($x) => $x + 1;');
ok($c !== 0 && str_contains($out, 'Arrow functions on the right hand side of |> must be parenthesized'), 'arrow function on the right needs parentheses: ' . trim(strtok($out, "\n")));
function two($a, $b) { return $a + $b; }
try { 1 |> two(...); ok(false, 'x'); } catch (ArgumentCountError $e) { ok(true, 'the callable gets exactly one argument: ' . $e->getMessage()); }
