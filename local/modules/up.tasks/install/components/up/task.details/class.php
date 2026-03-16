<?php


use Up\Tasks\Controller\TasksController;

class ProjectDetailsComponent extends CBitrixComponent
{

	private TasksController $tasksController;

	public function __construct()
	{
		$this->tasksController = new TasksController();
	}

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
		$this->arResult['TASK'] = $this->tasksController->readTask($this->arParams['ID']);
	}
}