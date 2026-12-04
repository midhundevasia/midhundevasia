<?php // min: 8.2
require __DIR__ . '/_h.php';
function login(string $user, #[SensitiveParameter] string $password) { throw new Exception('x'); }
try { login('bob', 'hunter2'); } catch (Exception $e) { $trace = $e->getTraceAsString(); $args = $e->getTrace()[0]['args']; }
ok(!str_contains($trace, 'hunter2'), 'password not in the string trace: ' . $trace);
ok($args[1] instanceof SensitiveParameterValue, 'trace holds a SensitiveParameterValue instead');
same($args[1]->getValue(), 'hunter2', 'getValue() still returns it to code that holds the object');
