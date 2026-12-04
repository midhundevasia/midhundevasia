<?php // min: 8.3
require __DIR__ . '/_h.php';
$r = new Random\Randomizer();
$s = $r->getBytesFromString('abc', 20);
ok(strlen($s) === 20 && strspn($s, 'abc') === 20, 'getBytesFromString draws only from the given alphabet');
