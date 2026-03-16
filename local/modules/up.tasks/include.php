<?php

use Bitrix\Main\Application;
use Bitrix\Main\DB\Connection;
use Bitrix\Main\Request;
use Bitrix\Main\Loader;

function request(): Request
{
	return Application::getInstance()->getContext()->getRequest();
}

function db(): Connection
{
	return Application::getConnection();
}

if (file_exists(__DIR__ . '/module_updater.php'))
{
	include(__DIR__ . '/module_updater.php');
}

Loader::registerAutoLoadClasses(
	'up.tasks',
	[
		'Up\\Tasks\\Controller\\TasksController' => 'lib/Controller/TasksController.php',
		'Up\\Tasks\\Repository\\TasksRepository' => 'lib/Repository/TasksRepository.php',
	]
);
