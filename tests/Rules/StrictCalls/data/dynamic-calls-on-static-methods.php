<?php

namespace StrictCalls;

class ClassWithStaticMethod
{
	public static function foo()
	{

	}

	public function bar()
	{
		$this->foo();
		$this->bar();
	}
}

function () {
	$classWithStaticMethod = new ClassWithStaticMethod();
	$classWithStaticMethod->foo();
	$classWithStaticMethod->bar();
};

trait TraitWithStaticMethod
{
	public static function foo()
	{

	}

	public function bar()
	{
		$this->foo();
		$this->bar();
	}
}

class ClassUsingTrait
{
	use TraitWithStaticMethod;
}

function () {
	$classUsingTrait = new ClassUsingTrait();
	$classUsingTrait->foo();
	$classUsingTrait->bar();
};

class FooTest extends \PHPStan\Testing\TypeInferenceTestCase
{

	public function doFoo(): void
	{
		self::gatherAssertTypes(__FILE__);
		$this->gatherAssertTypes(__FILE__);
		self::getContainer();
		$this->getContainer();
	}

}

/** @mixin ClassWithStaticMethod */
class StaticProxy
{

	public static function __callStatic(string $name, array $arguments)
	{
	}

}

class Proxy extends StaticProxy
{

	public function __call(string $name, array $arguments)
	{
	}

}

function (Proxy $proxy, StaticProxy $staticProxy) {
	$proxy->bar();
	$proxy->foo();
	$staticProxy->bar();
};
