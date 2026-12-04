<?php // min: 8.2
require __DIR__ . '/_h.php';
class Plain {}
#[AllowDynamicProperties] class Allowed {}
class WithMagic { public function __set($n, $v) {} }
$w = capture(function () { $o = new Plain; $o->x = 1; });
same($w, ['Creation of dynamic property Plain::$x is deprecated'], 'dynamic property on a normal class is deprecated');
$w = capture(function () { $o = new Allowed; $o->x = 1; });
same($w, [], '#[AllowDynamicProperties] opts in');
$w = capture(function () { $o = new stdClass; $o->x = 1; });
same($w, [], 'stdClass always allows them');
$w = capture(function () { $o = new WithMagic; $o->x = 1; });
same($w, [], '__set() is not affected');
$w = capture(function () { $o = new Plain; $o->y; });
ok(count($w) === 1 && str_contains($w[0], 'Undefined property'), 'reading is still just an undefined-property warning');
class Child extends Allowed {}
$w = capture(function () { $o = new Child; $o->x = 1; });
same($w, [], 'the attribute is inherited by subclasses');
