<?php
use Up\Tasks\Controller\TasksController;

class TaskDeleteComponent extends CBitrixComponent
{
	private TasksController $controller;

	public function __construct($component = null)
	{
		parent::__construct($component);
		$this->controller = new TasksController();
	}

	public function onPrepareComponentParams($arParams)
	{
		$arParams['TASK_ID'] = (int)($arParams['TASK_ID'] ?? 0);
		return $arParams;
	}

	public function executeComponent()
	{
		$taskId = $this->arParams['TASK_ID'];
		if ($taskId > 0 && check_bitrix_sessid()) {
			$this->controller->deleteAction($taskId);
		}
		LocalRedirect('/tasks/');
	}
}}