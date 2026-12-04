<?php // min: 8.4
require __DIR__ . '/_h.php';
class User {
    public string $fullName { get => $this->first . ' ' . $this->last; }          // virtual: no storage
    public string $email {
        set (string $value) {
            if (!str_contains($value, '@')) throw new ValueError('invalid email');
            $this->email = strtolower($value);                                    // writes the backing value
        }
    }
    public int $age { get { return $this->age + 0; } set => max(0, $value); }       // short set: returns the value to store
    public function __construct(public string $first, public string $last, string $email) { $this->email = $email; $this->age = -5; }
}
$u = new User('Ada', 'Lovelace', 'ADA@Example.COM');
same($u->fullName, 'Ada Lovelace', 'virtual property computed on read');
same($u->email, 'ada@example.com', 'set hook normalises through the backing value');
same($u->age, 0, 'short-form set hook: -5 stored as 0');
try { $u->email = 'nope'; ok(false, 'x'); } catch (ValueError $e) { same($e->getMessage(), 'invalid email', 'set hook can validate and throw'); }
try { $u->fullName = 'x'; ok(false, 'x'); } catch (Error $e) { ok(in_array($e->getMessage(), ['Property User::$fullName is read-only', 'Cannot write to get-only virtual property User::$fullName'], true), 'virtual property with only get cannot be written: ' . $e->getMessage()); }
// interfaces can require a property
interface HasName { public string $name { get; } }
class Named implements HasName { public function __construct(public string $name) {} }
class Computed implements HasName { public string $name { get => 'computed'; } }
same((new Computed)->name, 'computed', 'a hooked virtual property can satisfy an interface property');
same((new Named('n'))->name, 'n', 'a plain property can satisfy it too');
[$c, $out] = sub('class X { public readonly string $p { get => "x"; } }');
ok($c !== 0, 'readonly properties cannot have hooks: ' . trim(strtok($out, "\n")));
// get hook runs on every read
class Counter { public int $reads = 0; public int $v { get { $this->reads++; return 7; } } }
$c = new Counter; $c->v; $c->v;
same($c->reads, 2, 'get hook executes on every read');
