<?php // min: 8.5
require __DIR__ . '/_h.php';
same(array_first([3, 4, 5]), 3, 'array_first'); same(array_last([3, 4, 5]), 5, 'array_last');
same(array_first([]), null, 'array_first of empty is null'); 
same(array_last(['a' => 1, 'b' => 2]), 2, 'works with string keys');
$u = new Uri\Rfc3986\Uri('https://php.net/releases/8.5/en.php?x=1#top');
same($u->getHost(), 'php.net', 'RFC 3986 parser: host');
same($u->getPath(), '/releases/8.5/en.php', 'path');
same($u->getQuery(), 'x=1', 'query');
same($u->getFragment(), 'top', 'fragment');
$w = new Uri\WhatWg\Url('https://EXAMPLE.com/a/../b');
same($w->getAsciiHost(), 'example.com', 'WHATWG parser lowercases the host');
same($w->getPath(), '/b', 'and normalises dot segments');
$u2 = $u->withHost('example.org');
same([$u->getHost(), $u2->getHost()], ['php.net', 'example.org'], 'URI objects are immutable: withHost returns a new object');
