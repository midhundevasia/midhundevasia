<?php // min: 8.1
require __DIR__ . '/_h.php';
class R { public function __construct(public readonly array $a, public readonly ?object $o = null) {}
  public function set() { $this->a = []; } }
$r = new R([1], new stdClass);
try { $r->a = [2]; ok(false, 'x'); } catch (Error $e) { same($e->getMessage(), 'Cannot modify readonly property R::$a', 'outside write blocked'); }
try { $r->set(); ok(false, 'x'); } catch (Error $e) { same($e->getMessage(), 'Cannot modify readonly property R::$a', 'second write inside the class blocked too'); }
$r->o->x = 1;
same($r->o->x, 1, 'readonly is shallow: the object it points to is still mutable');
try { $r->a[] = 5; ok(false, 'x'); } catch (Error $e) { ok(in_array($e->getMessage(), ['Cannot modify readonly property R::$a', 'Cannot indirectly modify readonly property R::$a'], true), 'array append is a modification: ' . $e->getMessage()); }
class L { public readonly int $v; }
$l = new L;
try { $l->v = 1; ok(false, 'x'); } catch (Error $e) { ok(in_array($e->getMessage(), ['Cannot initialize readonly property L::$v from global scope', 'Cannot modify protected(set) readonly property L::$v from global scope'], true), 'init from outside the class scope fails: ' . $e->getMessage()); }
try { echo $l->v; ok(false, 'x'); } catch (Error $e) { same($e->getMessage(), 'Typed property L::$v must not be accessed before initialization', 'uninitialized read'); }
[$c, $out] = sub('class Q { public readonly $x; }');
ok($c !== 0 && str_contains($out, 'Readonly property Q::$x must have type'), 'readonly requires a type: ' . trim(strtok($out, "\n")));
[$c, $out] = sub('class Q { public readonly static int $x; }');
ok($c !== 0 && str_contains($out, 'Static property Q::$x cannot be readonly'), 'static cannot be readonly');
$cl = clone $r;
same($cl->a, [1], 'clone copies readonly values');
