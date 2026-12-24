<?php declare(strict_types = 1);

namespace TernaryFixable;

use SimpleXMLElement;

class Foo
{

	public ?Foo $next = null;

	public static ?Foo $first = null;

	/** @var Foo|null */
	public $phpDocNext;

	public static function getFirst(): ?Foo
	{
		return self::$first;
	}

	public function getNext(): ?Foo
	{
		return $this->next;
	}

	/** @return Foo|null */
	public function getPhpDocNext()
	{
		return $this->phpDocNext;
	}

}

/**
 * @param Foo|null $phpDocObject
 * @param SimpleXMLElement|null $phpDocXml
 * @param int|string|null $phpDocScalars
 * @param mixed $mixed
 */
function ternaries(
	Foo $foo,
	?Foo $object,
	?object $anyObject,
	?SimpleXMLElement $xml,
	?string $string,
	?int $integer,
	array $array,
	bool $boolean,
	$phpDocObject,
	?object $phpDocXml,
	$phpDocScalars,
	$mixed,
	$implicitMixed
): void
{
	$object ? 1 : 2;
	$anyObject ? 1 : 2;
	$foo->next ? 1 : 2;
	$foo->getNext() ? 1 : 2;
	Foo::$first ? 1 : 2;
	Foo::getFirst() ? 1 : 2;
	nullableFoo() ? 1 : 2;
	($object) ? 1 : 2;
	$object /* comment */ ? $object->next : null;
	($assigned = $foo->getNext()) ? $assigned : $foo;

	($boolean ? $foo : null) ? 1 : 2;
	$object ?? $foo->next ? 1 : 2;
	!$object ? 1 : 2;
	$object ?: $foo;

	$foo ? 1 : 2;
	$xml ? 1 : 2;
	$string ? 1 : 2;
	$integer ? 1 : 2;
	$array ? 1 : 2;
	$mixed ? 1 : 2;
	$implicitMixed ? 1 : 2;
	null ? 1 : 2;

	$phpDocObject ? 1 : 2;
	$phpDocXml ? 1 : 2;
	$phpDocScalars ? 1 : 2;
	$foo->phpDocNext ? 1 : 2;
	$foo->getPhpDocNext() ? 1 : 2;

	$integerOrString = $boolean ? $integer : $string;
	$integerOrString ? 1 : 2;

	$objects = [$boolean ? $foo : null];
	$objects[0] ? 1 : 2;

	$objectOrArray = $boolean ? $object : [1];
	$objectOrArray ? 1 : 2;
}

function nullableFoo(): ?Foo
{
	return null;
}
