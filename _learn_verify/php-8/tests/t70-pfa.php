<?php // min: 8.6
require __DIR__ . '/_h.php';
$ge = version_compare(?, '8.6', '>=');
ok($ge instanceof Closure, 'f(?) returns a Closure');
same($ge('8.7'), true, 'remaining argument supplied later');
same(array_values(array_filter(['8.4', '8.6', '9.0'], version_compare(?, '8.6', '>='))), ['8.6', '9.0'], 'example from php.net/releases/8.6');
function add3(int $a, int $b, int $c) { return "$a-$b-$c"; }
same(add3(1, ?, 3)(2), '1-2-3', 'placeholder in the middle');
same(add3(1, ...)(2, 3), '1-2-3', '... leaves all remaining arguments open');
same(add3(c: 3, a: ?, b: 2)(1), '1-2-3', 'named placeholder');
