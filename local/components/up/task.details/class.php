<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/local/modules/up.tasks/lib/Controller/TasksController.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/local/modules/up.tasks/lib/Repository/TasksRepository.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/local/modules/up.tasks/lib/Model/TaskTable.php';

use Up\Tasks\Controller\TasksController;

class TaskDetailsComponent extends CBitrixComponent
{

	private TasksController $tasksController;

	public function executeComponent()
	{
		$this->fetchProjectData();
		$this->includeComponentTemplate();
	}

	public function onPrepareComponentParams($arParams)
	{
		$arParams['ID'] = (int)$arParams['ID'];
		if ($arParams['ID'] <= 0)
		{
			throw new Exception('Invalid project ID');
		}

		return $arParams;
	}

	protected function fetchProjectData()
	{
		$this->tasksController = new TasksController();

		$this->arResult['TASK'] = $this->tasksController->readTaskAction($this->arParams['ID']);
	}
}