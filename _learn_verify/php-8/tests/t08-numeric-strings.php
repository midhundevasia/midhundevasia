<?php // min: 8.0
require __DIR__ . '/_h.php';
same("5" + "5", 10, 'numeric strings are fine');
same(" 5" + 1, 6, 'leading whitespace is numeric');
same("5 " + 1, 6, 'trailing whitespace is numeric from PHP 8.0');
$w = capture(function () use (&$r) { $r = "5 apples" + 1; });
same($r, 6, 'leading-numeric string still computes');
same($w, ['A non-numeric value encountered'], 'but raises a warning: ' . ($w[0] ?? ''));
try { $x = "apples" + 1; ok(false, 'throws'); } catch (TypeError $e) { same($e->getMessage(), 'Unsupported operand types: string + int', 'non-numeric string throws TypeError: ' . $e->getMessage()); }
try { $x = [] + 1; ok(false, 'array'); } catch (TypeError $e) { same($e->getMessage(), 'Unsupported operand types: array + int', 'array arithmetic throws TypeError'); }
same(is_numeric("5 "), true, 'is_numeric allows trailing whitespace in 8.0+');
same(is_numeric("5abc"), false, 'is_numeric rejects trailing garbage');
