<?php // min: 8.6
require __DIR__ . '/_h.php';
$w = capture(function () { eval('function ff() { try { return 1; } finally { return 2; } }'); });
ok(count($w) === 1 && str_contains($w[0], 'finally'), 'return inside finally is deprecated: ' . ($w[0] ?? ''));
class D { public function m(
    /** the limit */
    int $limit = 10
) {} }
same((new ReflectionParameter([D::class, 'm'], 'limit'))->getDocComment(), '/** the limit */', 'parameter DocComments are readable via reflection');
ok(class_exists('Io\Poll\Context'), 'Polling API class exists');
ok(enum_exists('SortDirection'), 'SortDirection is an enum');
