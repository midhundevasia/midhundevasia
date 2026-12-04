<?php // min: 8.0
require __DIR__ . '/_h.php';
class P { public function __construct(public int $x = 0, protected ?string $n = null, private array $a = []) {} 
  public function n() { return $this->n; } }
$p = new P(3, 'hi');
same($p->x, 3, 'promoted public property is set');
same($p->n(), 'hi', 'promoted protected property is set');
same((new ReflectionProperty(P::class, 'x'))->isPromoted(), true, 'reflection knows it is promoted');
