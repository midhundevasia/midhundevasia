<?php // min: 8.2
require __DIR__ . '/_h.php';
use Random\Randomizer; use Random\Engine\Mt19937; use Random\Engine\Xoshiro256StarStar;
$a = new Randomizer(new Mt19937(42)); $b = new Randomizer(new Mt19937(42));
same([$a->getInt(1, 100), $a->getInt(1, 100)], [$b->getInt(1, 100), $b->getInt(1, 100)], 'same seed gives the same sequence');
$x = new Randomizer(new Xoshiro256StarStar(hash('sha256', 'seed', true)));
$y = new Randomizer(new Xoshiro256StarStar(hash('sha256', 'seed', true)));
same($x->shuffleArray([1, 2, 3, 4, 5]), $y->shuffleArray([1, 2, 3, 4, 5]), 'seeded shuffle is reproducible');
$r = new Randomizer; $n = $r->getInt(5, 9);
ok($n >= 5 && $n <= 9, 'default Randomizer works and stays in range');
