<?php // min: 8.5
require __DIR__ . '/_h.php';
readonly class Color { public function __construct(public int $r, public int $g, public int $b, public int $a = 255) {
    } public function withAlpha(int $a): static { return clone($this, ['a' => $a]); } }
$c = new Color(1, 2, 3);
$d = $c->withAlpha(10);
same([$d->r, $d->a, $c->a], [1, 10, 255], 'clone with changes only the given property; original untouched');
try { clone($c, ['r' => 9]); ok(false, 'x'); } catch (Error $e) { ok(str_contains($e->getMessage(), 'Cannot modify protected(set) readonly property Color::$r from global scope'), 'readonly properties are protected(set): clone-with only works where you could write them: ' . $e->getMessage()); }
class Mut { public function __construct(public int $a = 1, public int $b = 2) {} }
$m = clone(new Mut, ['a' => 9, 'b' => 8]);
same([$m->a, $m->b], [9, 8], 'on non-readonly public properties it works from anywhere, several at once');
$w = capture(function () { clone(new Mut, ['nope' => 1]); });
same($w, ['Creation of dynamic property Mut::$nope is deprecated'], 'an unknown name is not an error: it creates a dynamic property (deprecated since 8.2)');
