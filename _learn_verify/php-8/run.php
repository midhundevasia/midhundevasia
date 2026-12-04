<?php
// Runs every tests/tNN-*.php in a subprocess on THIS PHP version.
// Each test declares `// min: 8.x`. A test must pass on >= min and fail on < min.
// Usage (inside the php:X-cli container): php /v/run.php
$cur = PHP_MAJOR_VERSION . '.' . PHP_MINOR_VERSION;
$bad = 0; $n = 0;
foreach (glob(__DIR__ . '/tests/t*.php') as $f) {
    $src = file_get_contents($f);
    preg_match('#// min: (\d+\.\d+)#', $src, $m);
    $min = $m[1] ?? '8.0';
    $expectPass = version_compare($cur, $min, '>=');
    $cmd = escapeshellarg(PHP_BINARY) . ' -d display_errors=1 -d error_reporting=-1 ' . escapeshellarg($f) . ' 2>&1';
    exec($cmd, $out, $code);
    $pass = $code === 0;
    $n++;
    $ok = $pass === $expectPass;
    if (!$ok) {
        $bad++;
        echo "MISMATCH ", basename($f), " on $cur: ", $pass ? 'passed' : 'failed', " but min=$min\n";
        echo '    ', str_replace("\n", "\n    ", trim(implode("\n", array_slice($out, 0, 8)))), "\n";
    }
    if (getenv('SAVE')) {
        @mkdir(__DIR__ . "/out/$cur", 0777, true);
        file_put_contents(__DIR__ . "/out/$cur/" . basename($f, '.php') . '.txt', implode("\n", $out) . "\nexit=$code\n");
    }
    $out = [];
}
echo "PHP $cur: $n tests, $bad mismatches\n";
exit($bad ? 1 : 0);
