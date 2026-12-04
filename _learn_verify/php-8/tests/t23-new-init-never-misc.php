<?php // min: 8.1
require __DIR__ . '/_h.php';
interface Logger {} class NullLogger implements Logger {}
class Svc { public function __construct(private Logger $l = new NullLogger()) {} public function l() { return $this->l; } }
ok((new Svc)->l() instanceof NullLogger, 'new in initializers (default parameter)');
function boom(): never { throw new Exception('x'); }
try { boom(); } catch (Exception) { ok(true, 'never-returning function'); }
function bad(): never { }
try { bad(); ok(false, 'x'); } catch (TypeError $e) { same($e->getMessage(), 'bad(): never-returning function must not implicitly return', 'never that returns -> TypeError'); }
interface A1 {} interface B1 {} class AB implements A1, B1 {} class OnlyA implements A1 {}
function inter(A1&B1 $x) { return get_class($x); }
same(inter(new AB), 'AB', 'intersection type accepts an object implementing both');
try { inter(new OnlyA); ok(false, 'x'); } catch (TypeError $e) { ok(str_contains($e->getMessage(), 'must be of type A1&B1'), 'rejects one that implements only one'); }
same(array_is_list([1, 2]), true, 'array_is_list true');
same(array_is_list([1 => 1]), false, 'array_is_list false for gaps');
same([...['a' => 1], ...['b' => 2, 'a' => 3]], ['a' => 3, 'b' => 2], 'array unpacking with string keys, later wins');
same(0o17, 15, '0o octal literal');
class FC { final public const X = 1; }
[$c, $out] = sub('class P { final public const X = 1; } class C extends P { public const X = 2; }');
ok($c !== 0 && str_contains($out, 'cannot override final constant'), 'final constants cannot be overridden: ' . trim(strtok($out, "\n")));
$w = capture(function () { strlen(null); });
same($w, ['strlen(): Passing null to parameter #1 ($string) of type string is deprecated'], 'passing null to a non-nullable internal parameter is deprecated');
$w = capture(function () { $a = []; $a[1.5] = 'x'; });
same($w, ['Implicit conversion from float 1.5 to int loses precision'], 'fractional float array key is deprecated');
