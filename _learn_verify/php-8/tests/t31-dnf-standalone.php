<?php // min: 8.2
require __DIR__ . '/_h.php';
interface A {} interface B {} class AB implements A, B {} class OnlyA implements A {}
function f((A&B)|null $x) { return $x === null ? 'null' : 'obj'; }
same(f(null), 'null', 'DNF allows null');
same(f(new AB), 'obj', 'DNF accepts A&B');
try { f(new OnlyA); ok(false, 'x'); } catch (TypeError $e) { ok(true, 'rejects only A: ' . $e->getMessage()); }
function t(): true { return true; } function fa(): false { return false; } function n(): null { return null; }
same([t(), fa(), n()], [true, false, null], 'null, false and true as standalone types');
[$c, $out] = sub('function bad(): true|false {}');
ok($c !== 0, 'true|false together is rejected, use bool');
