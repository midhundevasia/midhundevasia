<?php
// Tiny assertion helper. Prints a line per check; exits 1 on the first failure.
function ok(bool $cond, string $msg): void {
    if (!$cond) { fwrite(STDERR, "FAIL: $msg\n"); exit(1); }
    echo "ok  $msg\n";
}
function same(mixed $actual, mixed $expected, string $msg): void {
    if ($actual !== $expected) {
        fwrite(STDERR, "FAIL: $msg\n  expected " . var_export($expected, true) . "\n  actual   " . var_export($actual, true) . "\n");
        exit(1);
    }
    echo "ok  $msg\n";
}
// Capture diagnostics (warnings, deprecations) raised while running $fn.
function capture(callable $fn): array {
    $got = [];
    set_error_handler(function ($no, $str) use (&$got) { $got[] = $str; return true; });
    try { $fn(); } finally { restore_error_handler(); }
    return $got;
}
// Run code in a fresh PHP process (for compile-time fatals). Returns [exit code, output].
function sub(string $code): array {
    $f = tempnam(sys_get_temp_dir(), 'ph') . '.php';
    file_put_contents($f, "<?php\n" . $code);
    exec(escapeshellarg(PHP_BINARY) . ' -d display_errors=1 -d error_reporting=-1 ' . escapeshellarg($f) . ' 2>&1', $out, $code);
    unlink($f);
    return [$code, implode("\n", $out)];
}
