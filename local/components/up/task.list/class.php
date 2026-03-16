<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/local/modules/up.tasks/lib/Controller/TasksController.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/local/modules/up.tasks/lib/Repository/TasksRepository.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/local/modules/up.tasks/lib/Model/TaskTable.php';

use Up\Tasks\Controller\TasksController;




class TaskListComponent extends CBitrixComponent
{
	private TasksController $tasksController;

	public function executeComponent()
	{
		$this->prepareTemplateParams();
		$this->fetchTaskList();
		$this->includeComponentTemplate();
	}

	public function onPrepareComponentParams($arParams)
	{
		$this->arParams['DATE_FORMAT'] = $arParams['DATE_FORMAT'] ?? 'd.m.Y';
		$this->arParams['PAGE'] = $arParams['PAGE'] ?? 1;
		return $arParams;
	}

	protected function prepareTemplateParams()
	{
		$this->arResult['DATE_FORMAT'] = $this->arParams['DATE_FORMAT'];
	}

	protected function fetchTaskList()
	{
		$this->tasksController = new TasksController();

		$page = $this->arParams['PAGE'];

		$tasks = $this->tasksController->readPageAction($page);
		if ($tasks === null)
		{
			$tasks = [];
		}

		$totalPages = $this->tasksController->getNumOfPages();

		$this->arResult['TASKS'] = $tasks;
		$this->arResult['NUM_OF_PAGES'] = $totalPages ?: 1;
		$this->arResult['CURRENT_PAGE'] = $page;
	}
}