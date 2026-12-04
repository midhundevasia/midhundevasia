<?php // min: 8.0
require __DIR__ . '/_h.php';
class S { public function __toString(): string { return 'x'; } }
ok(new S instanceof Stringable, 'classes with __toString implement Stringable automatically');
function takes(string|Stringable $s) { return (string) $s; }
same(takes(new S), 'x', 'union with Stringable');
