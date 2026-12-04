<?php // min: 8.3
require __DIR__ . '/_h.php';
same(json_validate('{"a":1}'), true, 'json_validate true');
same(json_validate('{"a":'), false, 'json_validate false');
ok(str_starts_with(json_last_error_msg(), 'Syntax error'), 'json_last_error_msg set: ' . json_last_error_msg());
// readonly deep clone
class Inner { public function __construct(public int $n = 0) {} }
class Outer { public function __construct(public readonly Inner $i) {} public function __clone() { $this->i = clone $this->i; } }
$o = new Outer(new Inner(1)); $c = clone $o; $c->i->n = 9;
same([$o->i->n, $c->i->n], [1, 9], 'readonly property re-assigned inside __clone gives a true deep copy');
