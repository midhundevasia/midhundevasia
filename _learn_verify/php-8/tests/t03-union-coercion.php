<?php // min: 8.0
require __DIR__ . '/_h.php';
function t(int|float $v) { return $v; }
function s(int|string $v) { return $v; }
function b(float|bool $v) { return $v; }
same(t("1"), 1, 'int|float given "1" becomes int');
same(t("1.5"), 1.5, 'int|float given "1.5" becomes float');
same(t("1e2"), 100.0, 'int|float given "1e2" becomes float');
$w = capture(function () use (&$r) { $r = s(1.5); });
same($r, 1, 'int|string given float 1.5 becomes int 1 (fraction dropped, as the manual shows: 42.1 --> 42)');
same($w, version_compare(PHP_VERSION, '8.1', '>=') ? ['Implicit conversion from float 1.5 to int loses precision'] : [], 'from 8.1 that lossy conversion raises a deprecation');
same(s(1e100), '1.0E+100', 'float too large for int falls back to string');
same(s(true), 1, 'int|string given true becomes int 1');
same(b("abc"), true, 'float|bool given non-numeric string becomes bool');
try { t("abc"); ok(false, 'x'); } catch (TypeError $e) { ok(str_contains($e->getMessage(), 'must be of type int|float, string given'), 'non-numeric string rejected: ' . $e->getMessage()); }
function exact(int|string $v) { return $v; }
same(exact("5"), "5", 'exact type match is kept as is');
