<?php

namespace PhpstanExt\Ext;

use PhpParser\Node;
use PHPStan\Analyser\Scope;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;

/**
 * @implements Rule<Node\Expr\New_>
 */
class MyRule implements Rule
{

    public function getNodeType(): string
    {
        return Node\Expr\New_::class;
    }

    public function processNode(Node $node, Scope $scope): array
    {
        if (!$node->class instanceof Node\Name) {
            return [];
        }

        if ($node->class->toString() !== Person::class) {
            return [];
        }

        if (
            $scope->isInClass()
            && $scope->getClassReflection()->getName() === 'PhpstanExt\Ext\PersonFactory'
        ) {
            return [];
        }

        return [
            RuleErrorBuilder::message('New Person instance can be created only in PersonFactory.')
                ->identifier('myCustomRules.newPerson')
                ->build(),
        ];
    }

}
