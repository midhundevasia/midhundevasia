<?php // min: 8.0
require __DIR__ . '/_h.php';
$map = new WeakMap; $o = new stdClass; $map[$o] = 'meta';
same(count($map), 1, 'entry exists while the key lives');
unset($o);
same(count($map), 0, 'entry disappears when the key object is destroyed');
