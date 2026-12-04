<?php // min: 8.4
require __DIR__ . '/_h.php';
$doc = Dom\HTMLDocument::createFromString('<!doctype html><main><article class="featured">Hi</article><p>x</p></main>', LIBXML_NOERROR);
$el = $doc->querySelector('main > article.featured');
same($el->textContent, 'Hi', 'CSS selector querySelector on the new DOM');
same($doc->querySelectorAll('p')->length, 1, 'querySelectorAll');
