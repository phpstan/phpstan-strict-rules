<?php declare(strict_types = 1);

namespace PHPStan\Rules\StrictCalls;

use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleLevelHelper;
use PHPStan\Testing\RuleTestCase;

/**
 * @extends RuleTestCase<DynamicCallOnStaticMethodsRule>
 */
class DynamicCallOnStaticMethodsRuleTest extends RuleTestCase
{

	protected function getRule(): Rule
	{
		return new DynamicCallOnStaticMethodsRule(self::getContainer()->getByType(RuleLevelHelper::class));
	}

	public function testRule(): void
	{
		$this->analyse([__DIR__ . '/data/dynamic-calls-on-static-methods.php'], [
			[
				'Dynamic call to static method StrictCalls\ClassWithStaticMethod::foo().',
				14,
			],
			[
				'Dynamic call to static method StrictCalls\ClassWithStaticMethod::foo().',
				21,
			],
			[
				'Dynamic call to static method StrictCalls\ClassUsingTrait::foo().',
				34,
			],
			[
				'Dynamic call to static method StrictCalls\ClassUsingTrait::foo().',
				46,
			],
			[
				'Dynamic call to static method StrictCalls\ClassWithStaticMethod::foo().',
				84,
			],
			[
				'Dynamic call to static method StrictCalls\ClassWithStaticMethod::bar().',
				85,
			],
		]);
	}

}
