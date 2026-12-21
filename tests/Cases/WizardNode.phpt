<?php declare(strict_types = 1);

namespace Tests\Cases;

use Contributte\FormWizard\Latte\WizardExtension;
use Contributte\Tester\Toolkit;
use Latte\Loaders\StringLoader;
use Nette\Application\UI\Control;
use Nette\Http\Request;
use Nette\Http\Response;
use Nette\Http\Session;
use Nette\Http\UrlScript;
use Tester\Assert;
use Tests\Fixtures\DummyLatteFactory;
use Tests\Fixtures\DummyWizard;

require_once __DIR__ . '/../bootstrap.php';

Toolkit::test(function (): void {
	$control = new class extends Control {

	};
	$wizard = new DummyWizard(new Session(new Request(new UrlScript()), new Response()));
	$control->addComponent($wizard, 'wizard');

	$latte = (new DummyLatteFactory())->create($control);
	$latte->addExtension(new WizardExtension());
	$latte->setLoader(new StringLoader());

	Assert::same('ok', $latte->renderToString('{wizard wizard}ok{/wizard}'));
	Assert::same('ok', $latte->renderToString('{wizard $name}ok{/wizard}', ['name' => 'wizard']));
	Assert::same('ok', $latte->renderToString('{wizard $component}ok{/wizard}', ['component' => $wizard]));
});
