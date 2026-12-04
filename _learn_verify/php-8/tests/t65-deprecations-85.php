<?php // min: 8.5
require __DIR__ . '/_h.php';
foreach (['(boolean)', '(integer)', '(double)', '(binary)'] as $cast) {
    $w = capture(function () use ($cast) { eval('$x = ' . $cast . ' 1;'); });
    ok(count($w) === 1 && str_contains($w[0], 'Non-canonical cast ' . $cast . ' is deprecated'), "non-canonical $cast cast is deprecated: " . ($w[0] ?? ''));
}
$w = capture(function () { eval('$x = (bool) 1; $y = (int) 1; $z = (float) 1; $s = (string) 1;'); });
same($w, [], 'canonical casts are fine');
