<?php // min: 8.1
require __DIR__ . '/_h.php';
$log = [];
$fiber = new Fiber(function (string $first) use (&$log): string {
    $log[] = "fiber: started with $first";
    $got = Fiber::suspend('s1');
    $log[] = "fiber: resumed with $got";
    $got2 = Fiber::suspend('s2');
    $log[] = "fiber: resumed with $got2";
    return 'done';
});
$log[] = 'main: before start';
$v = $fiber->start('A');
$log[] = "main: start() returned $v";
$v = $fiber->resume('B');
$log[] = "main: resume() returned $v";
same($fiber->isSuspended(), true, 'suspended after the second suspend');
$v = $fiber->resume('C');
same($v, null, 'resume() returns null when the fiber finishes');
$log[] = 'main: fiber finished';
same($fiber->isTerminated(), true, 'terminated');
same($fiber->getReturn(), 'done', 'getReturn() after termination');
same($log, [
    'main: before start',
    'fiber: started with A',
    'main: start() returned s1',
    'fiber: resumed with B',
    'main: resume() returned s2',
    'fiber: resumed with C',
    'main: fiber finished',
], 'exact interleaving order (this is the order the page animation shows)');
echo implode("\n", $log), "\n";

// exceptions cross the boundary in both directions
$f = new Fiber(function () { try { Fiber::suspend(1); } catch (Exception $e) { return 'caught: ' . $e->getMessage(); } });
$f->start();
$f->throw(new Exception('injected'));
same($f->getReturn(), 'caught: injected', 'throw() raises inside the fiber at the suspend point');
$f = new Fiber(function () { throw new LogicException('inside'); });
try { $f->start(); ok(false, 'x'); } catch (LogicException $e) { same($e->getMessage(), 'inside', 'uncaught exception propagates to the resumer'); }

// misuse
try { Fiber::suspend(); ok(false, 'x'); } catch (FiberError $e) { ok(str_starts_with($e->getMessage(), 'Cannot suspend outside of'), 'suspend outside a fiber: ' . $e->getMessage()); }
$f = new Fiber(fn() => 1); $f->start();
try { $f->resume(); ok(false, 'x'); } catch (FiberError $e) { same($e->getMessage(), 'Cannot resume a fiber that is not suspended', 'resume a finished fiber'); }
try { $f->start(); ok(false, 'x'); } catch (FiberError $e) { same($e->getMessage(), 'Cannot start a fiber that has already been started', 'start twice'); }
same(Fiber::getCurrent(), null, 'getCurrent() is null in the main context');

// suspend from deep inside nested calls (stackful)
function deep(int $n) { if ($n === 0) { return Fiber::suspend('from-deep'); } return deep($n - 1); }
$f = new Fiber(fn() => deep(50));
same($f->start(), 'from-deep', 'a fiber can suspend from any call depth (full call stack is preserved)');

// a tiny round-robin scheduler
$out = [];
$mk = function (string $n) use (&$out) { return new Fiber(function () use ($n, &$out) { for ($i = 1; $i <= 2; $i++) { $out[] = "$n$i"; Fiber::suspend(); } }); };
$fs = [$mk('a'), $mk('b')];
foreach ($fs as $f) $f->start();
while ($fs) { foreach ($fs as $k => $f) { if ($f->isTerminated()) { unset($fs[$k]); } else { $f->resume(); } } }
same($out, ['a1', 'b1', 'a2', 'b2'], 'cooperative round-robin');
