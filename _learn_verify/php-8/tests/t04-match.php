<?php // min: 8.0
require __DIR__ . '/_h.php';
same(match (true) { 5 >= 10 => 'a', 5 >= 3 => 'b', default => 'c' }, 'b', 'match(true) picks first true arm');
same(match (1) { '1' => 'string', 1 => 'int' }, 'int', 'match compares strictly');
same(match (2) { 1, 2 => 'one-or-two', 3 => 'three' }, 'one-or-two', 'multiple conditions per arm');
try { match (5) { 1 => 'x' }; ok(false, 'no arm'); } catch (\UnhandledMatchError $e) { same($e->getMessage(), version_compare(PHP_VERSION, '8.1', '>=') ? 'Unhandled match case 5' : 'Unhandled match value of type int', 'UnhandledMatchError message: ' . $e->getMessage()); }
$r = (function () { $hit = []; match (1) { 1 => $hit[] = 'only-one' }; return $hit; })();
same($r, ['only-one'], 'no fall-through');
