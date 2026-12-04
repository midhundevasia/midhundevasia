<?php // min: 8.2
require __DIR__ . '/_h.php';
trait T { public const X = 1; }
class C { use T; }
same(C::X, 1, 'constant reachable through the using class');
[$c, $out] = sub('trait T { public const X = 1; } echo T::X;');
ok($c !== 0 && str_contains($out, 'Cannot access trait constant T::X directly'), 'not through the trait itself: ' . trim(strtok($out, "\n")));
