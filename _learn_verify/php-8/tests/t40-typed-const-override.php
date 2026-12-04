<?php // min: 8.3
require __DIR__ . '/_h.php';
class C { public const string NAME = 'x'; }
same(C::NAME, 'x', 'typed class constant');
[$c, $out] = sub('class C { public const string NAME = 5; }');
ok($c !== 0 && str_contains($out, 'Cannot use int as value for class constant C::NAME of type string'), 'value type is checked: ' . trim(strtok($out, "\n")));
// dynamic class constant fetch
$name = 'NAME';
same(C::{$name}, 'x', 'dynamic class constant fetch');
enum E { case One; } $case = 'One';
same(E::{$case}, E::One, 'works for enum cases');
// #[Override]
class Base { public function run() {} } class Good extends Base { #[\Override] public function run() {} }
ok(true, 'Override on a real override is fine');
[$c, $out] = sub('class Base {} class Bad extends Base { #[\Override] public function run() {} }');
ok($c !== 0 && str_contains($out, 'Bad::run() has #[\Override] attribute, but no matching parent method exists'), '#[Override] without a parent method is a compile-time fatal: ' . trim(strtok($out, "\n")));
