<?php // min: 8.0
require __DIR__ . '/_h.php';
class A { public ?A $next = null; public int $v = 1; public function inc() { global $calls; $calls++; return $this; } }
$calls = 0;
$a = new A; $a->next = null;
same($a->next?->inc()->inc()->v, null, 'null short-circuits the whole chain');
same($calls, 0, 'methods after ?-> are not called');
$a->next = new A;
same($a->next?->v, 1, 'non-null continues');
$n = null;
same($n?->foo(bar()), null, 'arguments are not evaluated when short-circuited');
function bar() { throw new Exception('evaluated'); }
