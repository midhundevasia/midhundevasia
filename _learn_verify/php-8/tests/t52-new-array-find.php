<?php // min: 8.4
require __DIR__ . '/_h.php';
class U { public function __construct(public string $n = 'u') {} public function name() { return $this->n; } }
same(new U('a')->name(), 'a', 'new without wrapping parentheses');
same(array_find([1, 2, 3, 4], fn($v) => $v > 2), 3, 'array_find returns first match');
same(array_find([1, 2], fn($v) => $v > 5), null, 'array_find null when none');
same(array_find_key(['a' => 1, 'b' => 2], fn($v, $k) => $v === 2), 'b', 'array_find_key');
same(array_any([1, 2, 3], fn($v) => $v > 2), true, 'array_any');
same(array_all([1, 2, 3], fn($v) => $v > 0), true, 'array_all');
same(array_all([], fn($v) => false), true, 'array_all of empty is true');
same(array_any([], fn($v) => true), false, 'array_any of empty is false');
