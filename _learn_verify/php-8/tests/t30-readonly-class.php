<?php // min: 8.2
require __DIR__ . '/_h.php';
readonly class P { public function __construct(public int $x, public array $tags = []) {} }
$p = new P(1);
try { $p->x = 2; ok(false, 'x'); } catch (Error $e) { same($e->getMessage(), 'Cannot modify readonly property P::$x', 'all properties readonly'); }
[$c, $out] = sub('readonly class Q { public $x; }');
ok($c !== 0 && str_contains($out, 'Readonly property Q::$x must have type'), 'untyped property rejected in readonly class');
[$c, $out] = sub('readonly class Q { public static int $x; }');
ok($c !== 0, 'static properties are rejected: ' . trim(strtok($out, "\n")));
$w = capture(function () use ($p) { try { $p->dyn = 1; } catch (Error $e) { echo $e->getMessage(), "\n"; } });
try { $p->dyn = 1; ok(false, 'x'); } catch (Error $e) { same($e->getMessage(), 'Cannot create dynamic property P::$dyn', 'no dynamic properties'); }
