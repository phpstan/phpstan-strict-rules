<?php declare(strict_types = 1);

namespace PHPStan\Rules\BooleansInConditions;

use PhpParser\Node;
use PhpParser\Node\Expr;
use PhpParser\Node\Expr\ArrayDimFetch;
use PhpParser\Node\Expr\Assign;
use PhpParser\Node\Expr\BinaryOp\NotIdentical;
use PhpParser\Node\Expr\CallLike;
use PhpParser\Node\Expr\ConstFetch;
use PhpParser\Node\Expr\NullsafePropertyFetch;
use PhpParser\Node\Expr\PropertyFetch;
use PhpParser\Node\Expr\StaticPropertyFetch;
use PhpParser\Node\Expr\Ternary;
use PhpParser\Node\Expr\Variable;
use PhpParser\Node\Name;
use PHPStan\Analyser\Scope;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;
use PHPStan\Type\Type;
use PHPStan\Type\TypeCombinator;
use PHPStan\Type\VerbosityLevel;
use function sprintf;

/**
 * @implements Rule<Ternary>
 */
class BooleanInTernaryOperatorRule implements Rule
{

	private BooleanRuleHelper $helper;

	public function __construct(BooleanRuleHelper $helper)
	{
		$this->helper = $helper;
	}

	public function getNodeType(): string
	{
		return Ternary::class;
	}

	public function processNode(Node $node, Scope $scope): array
	{
		if ($node->if === null) {
			return []; // elvis ?:
		}

		if ($this->helper->passesAsBoolean($scope, $node->cond)) {
			return [];
		}

		$conditionExpressionType = $scope->getType($node->cond);

		$ruleErrorBuilder = RuleErrorBuilder::message(sprintf(
			'Only booleans are allowed in a ternary operator condition, %s given.',
			$conditionExpressionType->describe(VerbosityLevel::typeOnly()),
		))->identifier('ternary.condNotBoolean');

		if (
			$this->isFixableExpression($node->cond)
			&& $this->isNullOrTruthyObject($scope->getNativeType($node->cond))
			&& $this->isNullOrTruthyObject($conditionExpressionType)
		) {
			$ruleErrorBuilder->fixNode($node, static function (Ternary $node): Ternary {
				$cond = $node->cond;
				if ($cond instanceof Assign) {
					// the printer adds the necessary parentheses only around new nodes
					$cond = new Assign($cond->var, $cond->expr);
				}

				$node->cond = new NotIdentical($cond, new ConstFetch(new Name('null')));

				return $node;
			});
		}

		return [
			$ruleErrorBuilder->build(),
		];
	}

	private function isFixableExpression(Expr $expr): bool
	{
		return $expr instanceof Variable
			|| $expr instanceof ArrayDimFetch
			|| $expr instanceof PropertyFetch
			|| $expr instanceof NullsafePropertyFetch
			|| $expr instanceof StaticPropertyFetch
			|| $expr instanceof CallLike
			|| $expr instanceof Assign;
	}

	private function isNullOrTruthyObject(Type $type): bool
	{
		if (!$type->isNull()->maybe()) {
			return false;
		}

		$typeWithoutNull = TypeCombinator::removeNull($type);

		return $typeWithoutNull->isObject()->yes()
			&& $typeWithoutNull->toBoolean()->isTrue()->yes();
	}

}
