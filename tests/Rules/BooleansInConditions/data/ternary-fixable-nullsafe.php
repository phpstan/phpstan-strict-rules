<?php // lint >= 8.0

declare(strict_types = 1);

namespace TernaryFixableNullsafe;

use TernaryFixable\Foo;

function ternaries(?Foo $object): void
{
	$object?->next ? 1 : 2;
	$object?->getNext() ? 1 : 2;
}
