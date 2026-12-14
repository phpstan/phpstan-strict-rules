<?php // lint >= 8.1

namespace StrictCallsCallables;

class ClassWithStaticMethod
{
	public static function foo()
	{

	}

	public function bar()
	{
		$this->foo(...);
		$this->bar(...);
	}
}

function () {
	$classWithStaticMethod = new ClassWithStaticMethod();
	$classWithStaticMethod->foo(...);
	$classWithStaticMethod->bar(...);
};

trait TraitWithStaticMethod
{
	public static function foo()
	{

	}

	public function bar()
	{
		$this->foo(...);
		$this->bar(...);
	}
}

class ClassUsingTrait
{
	use TraitWithStaticMethod;
}

function () {
	$classUsingTrait = new ClassUsingTrait();
	$classUsingTrait->foo(...);
	$classUsingTrait->bar(...);
};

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
	$proxy->bar(...);
	$proxy->foo(...);
	$staticProxy->bar(...);
};
