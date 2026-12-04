<?php // min: 8.4
require __DIR__ . '/_h.php';
$w = capture(function () { eval('function im(int $x = null) {}'); });
same($w, ['im(): Implicitly marking parameter $x as nullable is deprecated, the explicit nullable type must be used instead'], 'implicit nullable is deprecated in 8.4: ' . ($w[0] ?? ''));
$w = capture(function () { eval('function ex(?int $x = null, int|null $y = null) {}'); });
same($w, [], 'explicit nullable is fine');
