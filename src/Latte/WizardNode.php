<?php declare(strict_types = 1);

namespace Contributte\FormWizard\Latte;

use Contributte\FormWizard\Facade;
use Contributte\FormWizard\IWizard;
use Generator;
use Latte\Compiler\Nodes\AreaNode;
use Latte\Compiler\Nodes\Php\ExpressionNode;
use Latte\Compiler\Nodes\StatementNode;
use Latte\Compiler\PrintContext;
use Latte\Compiler\Tag;
use Latte\RuntimeException;
use Nette\ComponentModel\IComponent;

final class WizardNode extends StatementNode
{

	public ExpressionNode $name;

	public AreaNode $content;

	/**
	 * @return Generator<int, ?mixed[], array{AreaNode, ?Tag}, self>
	 */
	public static function create(Tag $tag): Generator
	{
		$tag->outputMode = $tag::OutputRemoveIndentation;
		$tag->expectArguments();

		$node = new static();
		$node->name = $tag->parser->parseUnquotedStringOrExpression();

		[$node->content] = yield;

		return $node;
	}

	/**
	 * @throws RuntimeException
	 */
	public static function createFacade(IComponent $component): Facade
	{
		if (!$component instanceof IWizard) {
			throw new RuntimeException('Wizard must be instance of ' . IWizard::class);
		}

		return new Facade($component);
	}

	public function print(PrintContext $context): string
	{
		return $context->format(
			'$wizardArgument = %node;'
			. "\n"
			. '$wizard = %raw::createFacade(is_object($wizardArgument) ? $wizardArgument : $this->global->uiControl->getComponent($wizardArgument));'
			. "\n"
			. ' %line %node ' // content
			. "\n\n",
			$this->name,
			self::class,
			$this->position,
			$this->content
		);
	}

	public function &getIterator(): \Generator
	{
		yield $this->name;
		yield $this->content;
	}

}
