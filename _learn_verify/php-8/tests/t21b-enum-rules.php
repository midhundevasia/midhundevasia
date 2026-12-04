<?php // min: 8.1
require __DIR__ . '/_h.php';
[$c, $out] = sub('enum E { case A; public $x; }');
ok($c !== 0 && str_contains($out, 'properties'), 'enums cannot have properties: ' . trim(strtok($out, "\n")));
[$c, $out] = sub('enum E: float { case A = 1.5; }');
ok($c !== 0 && str_contains($out, 'Enum backing type must be int or string, float given'), 'only int or string backing: ' . trim(strtok($out, "\n")));
[$c, $out] = sub('enum E { case A; } class X extends E {}');
ok($c !== 0, 'enums are final, they cannot be extended: ' . trim(strtok($out, "\n")));
enum Level: int { case Low = 1; case High = 3; }
same(Level::from('3'), Level::High, 'from() coerces "3" to int in weak mode');
same((function () { return [Level::Low < Level::High]; })(), [false], 'enum cases are not orderable with < (objects of the same enum are incomparable)');
