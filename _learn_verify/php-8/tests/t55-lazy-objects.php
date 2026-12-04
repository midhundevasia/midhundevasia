<?php // min: 8.4
require __DIR__ . '/_h.php';
class Heavy { public function __construct(public int $id = 0, public string $data = '') { global $built; $built++; } }
$built = 0;
$rc = new ReflectionClass(Heavy::class);
$calls = 0;
$g = $rc->newLazyGhost(function (Heavy $o) use (&$calls) { $calls++; $o->__construct(7, 'loaded'); });
same($rc->isUninitializedLazyObject($g), true, 'lazy ghost starts uninitialized');
same($built, 0, 'constructor not run yet');
same($g->id, 7, 'first property access triggers the initializer');
same([$calls, $built], [1, 1], 'initializer ran exactly once');
same($g->data, 'loaded', 'later reads do not re-run it');
same($calls, 1, 'still one call');
$p = $rc->newLazyProxy(fn() => new Heavy(9, 'real'));
same($p->id, 9, 'lazy proxy forwards to the real instance');
