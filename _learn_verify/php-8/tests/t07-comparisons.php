<?php // min: 8.0
require __DIR__ . '/_h.php';
same(0 == "abc", false, '0 == "abc" is false in PHP 8');
same(0 == "", false, '0 == "" is false in PHP 8');
same("1" == "01", true, 'numeric strings compare as numbers');
same("10" == "1e1", true, '"10" == "1e1"');
same(100 == "1e2", true, '100 == "1e2"');
same("abc" == 0, false, 'symmetric');
same(null == false, true, 'null == false');
same("0" == false, true, '"0" == false');
same("" == null, true, '"" == null');
same(0 == "0", true, '0 == "0"');
same(1 == "1 ", true, 'trailing whitespace allowed in numeric strings');
same(1 == " 1", true, 'leading whitespace allowed');
same("abc" <=> "abd", -1, 'string comparison');
same(42 == "42abc", false, 'leading-numeric string is not numeric: compared as strings');
