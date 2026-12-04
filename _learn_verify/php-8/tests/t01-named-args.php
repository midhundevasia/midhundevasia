<?php // min: 8.0
require __DIR__ . '/_h.php';
function f(int $a, int $b = 2, int $c = 3): array { return [$a, $b, $c]; }
same(f(1, c: 9), [1, 2, 9], 'named argument skips the optional $b');
same(f(c: 9, a: 1), [1, 2, 9], 'order does not matter');
try { f(1, x: 5); ok(false, 'unknown name'); } catch (Error $e) { same($e->getMessage(), 'Unknown named parameter $x', 'unknown name throws Error'); }
try { f(1, a: 5); ok(false, 'overwrite'); } catch (Error $e) { same($e->getMessage(), 'Named parameter $a overwrites previous argument', 'cannot overwrite positional'); }
same(htmlspecialchars('a &amp; b', double_encode: false), 'a &amp; b', 'internal functions accept named args');
function g(int ...$nums) { return $nums; }
same(g(1, 2, x: 3), [0 => 1, 1 => 2, 'x' => 3], 'variadics collect unknown names with string keys');
