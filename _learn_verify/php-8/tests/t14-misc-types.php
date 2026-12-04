<?php // min: 8.0
require __DIR__ . '/_h.php';
class A { public function make(): static { return new static; } public function id(mixed $x): mixed { return $x; } }
class B extends A {}
same(get_class((new B)->make()), 'B', 'static return type follows late static binding');
same((new A)->id(null), null, 'mixed accepts null');
$o = new B;
same($o::class, 'B', '$object::class');
same([get_debug_type(1), get_debug_type('s'), get_debug_type(1.5), get_debug_type([]), get_debug_type(null), get_debug_type($o)], ['int', 'string', 'float', 'array', 'null', 'B'], 'get_debug_type gives type names that match declarations');
function trailing(int $a, int $b,) { return $a + $b; }
same(trailing(1, 2,), 3, 'trailing comma allowed in parameter lists');
