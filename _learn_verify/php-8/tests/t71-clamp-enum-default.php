<?php // min: 8.6
require __DIR__ . '/_h.php';
same(clamp(-10, 0, 100), 0, 'below min'); same(clamp(50, 0, 100), 50, 'inside'); same(clamp(110, 0, 100), 100, 'above max');
same(clamp(5.5, 1, 5), 5, 'mixed int/float returns the bound as given');
try { clamp(1, 10, 0); ok(false, 'x'); } catch (ValueError $e) { ok(true, 'min > max is a ValueError: ' . $e->getMessage()); }
same(array_map(fn($c) => $c->name, SortDirection::cases()), ['Ascending', 'Descending'], 'SortDirection cases');
class RP { public readonly int $fixed = 5; public function __construct() {} }
same((new RP)->fixed, 5, 'readonly property with a default value');
$d = \Time\Duration::fromSeconds(90);
same($d->seconds, 90, 'Duration seconds');
same(clamp($d, min: \Time\Duration::fromMinutes(2), max: \Time\Duration::fromMinutes(10))->seconds, 120, 'clamp works with comparable objects (php.net example)');
