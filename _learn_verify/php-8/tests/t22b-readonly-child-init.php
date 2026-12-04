<?php // min: 8.4
require __DIR__ . '/_h.php';
class A { public readonly int $x; }
class B extends A { public function init() { $this->x = 5; } }
$b = new B; $b->init();
same($b->x, 5, 'a subclass can initialize a parent readonly property (8.4+; before that: "Cannot initialize readonly property A::$x from scope B")');
try { $b->init(); ok(false, 'x'); } catch (Error $e) { same($e->getMessage(), 'Cannot modify readonly property A::$x', 'but only once'); }
