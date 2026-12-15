<?php

namespace ClosureUsesThis;

class Foo
{

	public function doFoo()
	{
		$f = function () { // ok

		};

		$that = $this;
		$f = function () use (
			$that
		) { // report

		};

		$f = static function () use ($that) { // ok

		};

		$f = \Closure::bind(function () use ($that) { // ok

		}, null, Foo::class);

		$this->runOn(new self(), function () use ($that) { // ok
			return $that;
		});

		$f = static function () use ($that) {
			return function () use ($that) { // ok, no $this in scope
				return $that;
			};
		};
	}

	/** @param-closure-this object $callback */
	private function runOn(object $target, \Closure $callback): void
	{
		$callback->call($target);
	}
}
