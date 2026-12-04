<?php // min: 8.5
require __DIR__ . '/_h.php';
#[\NoDiscard('check the result')] function save(): bool { return true; }
$w = capture(function () { save(); });
same(count($w), 1, 'ignoring the return value warns once');
echo $w[0], "\n";
ok(str_contains($w[0], 'save()') && str_contains($w[0], 'check the result'), 'message names the function and carries the custom text');
$w = capture(function () { $ok = save(); });
same($w, [], 'using the value is silent');
$w = capture(function () { (void) save(); });
same($w, [], '(void) cast marks the discard as intentional');
