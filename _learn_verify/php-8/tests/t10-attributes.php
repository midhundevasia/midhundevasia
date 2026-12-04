<?php // min: 8.0
require __DIR__ . '/_h.php';
#[Attribute(Attribute::TARGET_METHOD)]
class Route { public function __construct(public string $path, public array $methods = ['GET']) {} }
#[Attribute(Attribute::TARGET_CLASS | Attribute::IS_REPEATABLE)]
class Tag { public function __construct(public string $name) {} }
#[Tag('a'), Tag('b')]
class C { #[Route('/x', methods: ['POST'])] public function m() {} #[Route('/y')] public function n() {} }
$rm = new ReflectionMethod(C::class, 'm');
$attrs = $rm->getAttributes();
same(count($attrs), 1, 'one attribute on m()');
same($attrs[0]->getName(), 'Route', 'attribute name');
same($attrs[0]->getArguments(), ['/x', 'methods' => ['POST']], 'raw arguments, nothing instantiated yet');
$inst = $attrs[0]->newInstance();
same([$inst->path, $inst->methods], ['/x', ['POST']], 'newInstance() runs the constructor');
same(count((new ReflectionClass(C::class))->getAttributes(Tag::class)), 2, 'repeatable attribute');
same(count((new ReflectionMethod(C::class, 'n'))->getAttributes(Route::class)), 1, 'filter by class name');
// validation happens at newInstance(), not at compile time
#[Route('/bad')] class Wrong {}
try { (new ReflectionClass(Wrong::class))->getAttributes()[0]->newInstance(); ok(false, 'x'); }
catch (Error $e) { same($e->getMessage(), 'Attribute "Route" cannot target class (allowed targets: method)', 'target is validated at newInstance(): ' . $e->getMessage()); }
#[Attribute(Attribute::TARGET_FUNCTION)] class Once {}
#[Once] #[Once] function dup() {}
try { (new ReflectionFunction('dup'))->getAttributes()[0]->newInstance(); ok(false, 'x'); }
catch (Error $e) { ok(str_contains($e->getMessage(), 'must not be repeated'), 'non-repeatable repeated: ' . $e->getMessage()); }
#[NoSuchAttribute] function undefinedAttr() {}
same(count((new ReflectionFunction('undefinedAttr'))->getAttributes()), 1, 'unknown attribute classes are not an error until instantiated');
