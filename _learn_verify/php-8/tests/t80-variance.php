<?php // min: 8.0
require __DIR__ . '/_h.php';
class Animal {} class Dog extends Animal {}
interface Shelter { public function adopt(): Animal; public function accept(Dog $d): void; }
class DogShelter implements Shelter {
    public function adopt(): Dog { return new Dog; }                    // covariant return: narrower is fine
    public function accept(Animal $a): void {}                          // contravariant parameter: wider is fine
}
ok((new DogShelter)->adopt() instanceof Dog, 'covariant return type and contravariant parameter type are accepted');
[$c, $out] = sub('class Animal {} class Dog extends Animal {} class A { public function f(): Dog {} } class B extends A { public function f(): Animal {} }');
ok($c !== 0 && str_contains($out, 'Declaration of B::f(): Animal must be compatible with A::f(): Dog'), 'widening a return type is rejected: ' . trim(strtok($out, "\n")));
[$c, $out] = sub('class Animal {} class Dog extends Animal {} class A { public function f(Animal $a) {} } class B extends A { public function f(Dog $a) {} }');
ok($c !== 0 && str_contains($out, 'Declaration of B::f(Dog $a) must be compatible with A::f(Animal $a)'), 'narrowing a parameter type is rejected');
[$c, $out] = sub('class Animal {} class Dog extends Animal {} class A { public Animal $p; } class B extends A { public Dog $p; }');
ok($c !== 0 && str_contains($out, 'Type of B::$p must be Animal (as in class A)'), 'property types are invariant: ' . trim(strtok($out, "\n")));
