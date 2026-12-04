<?php // min: 8.0
require __DIR__ . '/_h.php';
try { strlen([]); ok(false, 'x'); } catch (TypeError $e) { ok(str_starts_with($e->getMessage(), 'strlen(): Argument #1 (') && str_ends_with($e->getMessage(), ') must be of type string, array given'), 'internal functions throw TypeError: ' . $e->getMessage()); }
try { array_chunk([1], 0); ok(false, 'x'); } catch (ValueError $e) { same($e->getMessage(), 'array_chunk(): Argument #2 ($length) must be greater than 0', 'ValueError for bad values'); }
try { 1 % 0; ok(false, 'x'); } catch (DivisionByZeroError $e) { same($e->getMessage(), 'Modulo by zero', 'modulo by zero throws'); }
try { 1 / 0; ok(false, 'x'); } catch (DivisionByZeroError $e) { same($e->getMessage(), 'Division by zero', '/ by zero throws'); }
same(fdiv(1, 0), INF, 'fdiv still returns INF');
$w = capture(function () { $a = []; $a['k']; });
same($w, ['Undefined array key "k"'], 'undefined key is a warning with a clear message');
$w = capture(function () { echo $undef; });
same($w, ['Undefined variable $undef'], 'undefined variable is a warning');
