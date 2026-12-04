<?php // min: 8.5
require __DIR__ . '/_h.php';
const TWICE = static function (int $x): int { return $x * 2; };
same((TWICE)(4), 8, 'static closure in a global constant');
const STRLEN_FN = strlen(...);
same((STRLEN_FN)('abc'), 3, 'first-class callable in a constant');
class K { const F = static function () { return 'cc'; }; public $p = strlen(...); }
same((K::F)(), 'cc', 'static closure in a class constant');
same(((new K)->p)('abcd'), 4, 'first-class callable as a property default');
#[Attribute] class Cb { public function __construct(public Closure $fn) {} }
#[Cb(static function () { return 'in-attr'; })] class Z {}
$a = (new ReflectionClass(Z::class))->getAttributes()[0]->newInstance();
same(($a->fn)(), 'in-attr', 'closure as an attribute argument');
[$c, $out] = sub('const X = function () {};');
ok($c !== 0 && str_contains($out, 'Closures in constant expressions must be static'), 'non-static closures rejected: ' . trim(strtok($out, "\n")));
[$c, $out] = sub('const X = static fn() => 1;');
ok($c !== 0 && str_contains($out, 'Constant expression contains invalid operations'), 'arrow functions are not accepted: ' . trim(strtok($out, "\n")));
same((int) 0.3 === 0, true, 'casts in constant expressions are new too (8.5)');
const C1 = (int) 0.3;
same(C1, 0, 'const with a cast');
