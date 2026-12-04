<?php // min: 8.4
require __DIR__ . '/_h.php';
#[\Deprecated(message: 'use b()', since: '2.0')] function a() { return 1; }
$w = capture(function () { a(); });
same($w, ['Function a() is deprecated since 2.0, use b()'], 'call emits E_USER_DEPRECATED: ' . ($w[0] ?? ''));
$errs = [];
set_error_handler(function ($no) use (&$errs) { $errs[] = $no; return true; });
a(); restore_error_handler();
same($errs, [E_USER_DEPRECATED], 'severity is E_USER_DEPRECATED');
class K { #[\Deprecated('old')] public function m() {} }
$w = capture(function () { (new K)->m(); });
ok(count($w) === 1 && str_contains($w[0], 'K::m() is deprecated'), 'methods too: ' . ($w[0] ?? ''));
