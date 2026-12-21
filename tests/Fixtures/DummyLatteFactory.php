<?php declare(strict_types = 1);

namespace Tests\Fixtures;

use Latte\Engine;
use Nette\Application\UI\Control;
use Nette\Bridges\ApplicationLatte\LatteFactory;
use Nette\Bridges\ApplicationLatte\UIExtension;

class DummyLatteFactory implements LatteFactory
{

	public function create(?Control $control = null): Engine
	{
		$engine = new Engine();
		$engine->addExtension(new UIExtension($control));

		return $engine;
	}

}
