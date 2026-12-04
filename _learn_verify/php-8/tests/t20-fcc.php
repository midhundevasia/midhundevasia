<?php // min: 8.1
require __DIR__ . '/_h.php';
class K { public function m(int $x) { return $x * 2; } public static function s(int $x) { return $x + 1; } public function __call($n, $a) { return "magic:$n"; } }
$f = strlen(...);
ok($f instanceof Closure, 'strlen(...) is a Closure');
same($f('abcd'), 4, 'it calls the function');
$k = new K;
same(($k->m(...))(4), 8, '$obj->method(...)');
same((K::s(...))(4), 5, 'Class::static(...)');
same(($k->undefinedThing(...))(), 'magic:undefinedThing', '__call is honoured');
same((new ReflectionFunction($f))->getName(), 'strlen', 'reflection sees the original function');
