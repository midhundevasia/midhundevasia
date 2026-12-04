<?php // min: 8.0
require __DIR__ . '/_h.php';
function f(?int $v) { return $v ?? throw new InvalidArgumentException('null!'); }
same(f(3), 3, 'value returned');
try { f(null); ok(false, 'x'); } catch (InvalidArgumentException $e) { same($e->getMessage(), 'null!', 'throw as an expression'); }
$g = fn($x) => $x ?: throw new RuntimeException('falsy');
try { $g(0); ok(false, 'x'); } catch (RuntimeException) { ok(true, 'catch without a variable, throw in arrow function'); }
