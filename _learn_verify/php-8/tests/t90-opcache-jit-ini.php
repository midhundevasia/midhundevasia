<?php // min: 8.0
require __DIR__ . '/_h.php';
// default ini values, ignoring any php.ini
exec(escapeshellarg(PHP_BINARY) . ' -n -d zend_extension=opcache -r ' . escapeshellarg('foreach (["opcache.enable","opcache.enable_cli","opcache.jit","opcache.jit_buffer_size","opcache.validate_timestamps"] as $k) echo $k,"=",var_export(ini_get($k),true),"\n";') . ' 2>&1', $o, $code);
echo implode("\n", $o), "\n";
ok($code === 0, 'opcache loads');
