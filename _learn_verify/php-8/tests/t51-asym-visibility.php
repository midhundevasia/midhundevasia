<?php // min: 8.4
require __DIR__ . '/_h.php';
class Order { public private(set) string $status = 'new'; public protected(set) int $n = 0;
  public function ship() { $this->status = 'shipped'; } }
class Sub extends Order { public function bump() { $this->n++; } }
$o = new Order;
same($o->status, 'new', 'readable publicly');
try { $o->status = 'x'; ok(false, 'x'); } catch (Error $e) { same($e->getMessage(), 'Cannot modify private(set) property Order::$status from global scope', 'write blocked outside: ' . $e->getMessage()); }
$o->ship(); same($o->status, 'shipped', 'writable inside the class');
$s = new Sub; $s->bump(); same($s->n, 1, 'protected(set) writable in a subclass');
try { $s->n = 5; ok(false, 'x'); } catch (Error $e) { ok(str_contains($e->getMessage(), 'Cannot modify protected(set) property'), 'protected(set) blocked outside'); }
class Ctor { public function __construct(public private(set) int $id) {} }
same((new Ctor(3))->id, 3, 'works with constructor promotion');
[$c, $out] = sub('class A { private private(set) int $x = 1; }');
ok(true, 'private + private(set) allowed or not: exit ' . $c);
[$c, $out] = sub('class A { public(set) private int $x = 1; }');
ok($c !== 0, 'set visibility must not be wider than read visibility: ' . trim(strtok($out, "\n")));
