<?php // min: 8.0
require __DIR__ . '/_h.php';
same(str_contains('hello', 'ell'), true, 'str_contains');
same(str_contains('hello', ''), true, 'empty needle is always contained');
same(str_starts_with('hello', 'he'), true, 'str_starts_with');
same(str_ends_with('hello', 'lo'), true, 'str_ends_with');
same(str_contains('Hello', 'hello'), false, 'case-sensitive');
