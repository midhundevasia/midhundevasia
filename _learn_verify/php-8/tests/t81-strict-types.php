<?php // min: 8.0
require __DIR__ . '/_h.php';
function i(int $x) { return $x; } function s(string $x) { return $x; } function r(): int { return "5"; }
same(i("5"), 5, 'weak mode: "5" is coerced to int');
same(s(5), '5', 'weak mode: int to string');
same(i(true), 1, 'weak mode: bool to int');
same(r(), 5, 'weak mode applies to return values too');
try { i("abc"); ok(false, 'x'); } catch (TypeError) { ok(true, 'non-numeric string always rejected'); }
try { i(null); ok(false, 'x'); } catch (TypeError) { ok(true, 'null never coerced for user functions'); }
[$c, $out] = sub('declare(strict_types=1); function i(int $x){return $x;} try { i("5"); } catch (TypeError $e) { echo "TypeError: ", $e->getMessage(); }');
ok(str_contains($out, 'TypeError: i(): Argument #1 ($x) must be of type int, string given'), 'strict_types=1: no coercion: ' . trim($out));
[$c, $out] = sub('declare(strict_types=1); function f(float $x){return $x;} var_dump(f(5));');
ok(str_contains($out, 'float(5)'), 'strict_types allows the one widening: int to float');
// strict_types is decided by the CALLING file
file_put_contents($lib = sys_get_temp_dir() . '/lib_nostrict.php', '<?php function takesInt(int $x) { return $x; }');
file_put_contents($main = sys_get_temp_dir() . '/main_strict.php', '<?php declare(strict_types=1); require ' . var_export($lib, true) . '; try { var_dump(takesInt("5")); } catch (TypeError $e) { echo "TypeError"; }');
exec(escapeshellarg(PHP_BINARY) . ' ' . escapeshellarg($main) . ' 2>&1', $o);
same(implode('', $o), 'TypeError', 'strict mode is applied by the caller file, even if the function is defined in a non-strict file');
// return types: strictness of the file that DEFINES the function applies
file_put_contents($lib2 = sys_get_temp_dir() . '/lib_strict_ret.php', '<?php declare(strict_types=1); function retInt(): int { return "5"; }');
file_put_contents($main2 = sys_get_temp_dir() . '/main_weak_ret.php', '<?php require ' . var_export($lib2, true) . '; try { var_dump(retInt()); } catch (TypeError $e) { echo "TypeError"; }');
$o = []; exec(escapeshellarg(PHP_BINARY) . ' ' . escapeshellarg($main2) . ' 2>&1', $o);
same(implode('', $o), 'TypeError', 'return value is checked with the strictness of the file that defines the function');
