<?php // min: 8.1
require __DIR__ . '/_h.php';
interface HasLabel { public function label(): string; }
enum Suit { case Hearts; case Spades; }
enum Status: string implements HasLabel {
    case Draft = 'draft'; case Live = 'live';
    const Default = self::Draft;
    public function label(): string { return ucfirst($this->value); }
    public static function fromLabel(string $l): self { return self::from(strtolower($l)); }
}
same(Suit::Hearts->name, 'Hearts', 'pure enum has ->name');
ok(!property_exists(Suit::Hearts, 'value') && !isset(Suit::Hearts->value), 'pure enum has no ->value');
same(Status::Live->value, 'live', 'backed enum has ->value');
same(Status::from('draft'), Status::Draft, 'from() returns the case');
same(Status::tryFrom('nope'), null, 'tryFrom() returns null');
try { Status::from('nope'); ok(false, 'x'); } catch (ValueError $e) { ok(str_contains($e->getMessage(), '"nope" is not a valid backing value for enum'), 'from() throws ValueError: ' . $e->getMessage()); }
same(array_map(fn($c) => $c->name, Status::cases()), ['Draft', 'Live'], 'cases()');
same(Status::Default, Status::Draft, 'constants can reference cases');
same(Status::Live->label(), 'Live', 'methods and interfaces');
ok(Status::Live instanceof HasLabel && Status::Live instanceof UnitEnum && Status::Live instanceof BackedEnum, 'interfaces implemented');
ok(Suit::Hearts instanceof UnitEnum && !(Suit::Hearts instanceof BackedEnum), 'pure enums are UnitEnum only');
ok(Status::Draft === Status::from('draft'), 'cases are singletons, === works');
try { new Suit; ok(false, 'x'); } catch (Error $e) { same($e->getMessage(), 'Cannot instantiate enum Suit', 'cannot instantiate'); }
try { clone Suit::Hearts; ok(false, 'x'); } catch (Error $e) { same($e->getMessage(), 'Trying to clone an uncloneable object of class Suit', 'cannot clone'); }
same(match (Suit::Spades) { Suit::Hearts => 'h', Suit::Spades => 's' }, 's', 'match on enum');
same(serialize(Status::Live), 'E:11:"Status:Live";', 'serialize format');
same(json_encode(['s' => Status::Live]), '{"s":"live"}', 'backed enums json_encode to their value');
try { json_encode(Suit::Hearts, JSON_THROW_ON_ERROR); ok(false, 'x'); } catch (JsonException $e) { ok(true, 'pure enum cannot be json_encoded: ' . $e->getMessage()); }
same(Status::fromLabel('LIVE'), Status::Live, 'static methods');
