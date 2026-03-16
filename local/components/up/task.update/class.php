<?php
use Up\Tasks\Controller\TasksController;

class TaskUpdateComponent extends CBitrixComponent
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
		$arParams['DATE_FORMAT'] = $arParams['DATE_FORMAT'] ?? 'd.m.Y';
		return $arParams;
	}

	public function executeComponent()
	{
		$this->arResult['DATE_FORMAT'] = $this->arParams['DATE_FORMAT'];
		$taskId = $this->arParams['TASK_ID'];

		if ($taskId <= 0) {
			$this->arResult['ERROR'] = 'Не указан ID задачи';
			$this->includeComponentTemplate();
			return;
		}

		$task = $this->controller->readTaskAction($taskId);
		if (empty($task)) {
			$this->arResult['ERROR'] = 'Задача не найдена';
			$this->includeComponentTemplate();
			return;
		}
		$this->arResult['TASK'] = $task;

		if ($_SERVER['REQUEST_METHOD'] === 'POST' && check_bitrix_sessid()) {
			$name = trim($_POST['NAME']);
			$description = trim($_POST['DESCRIPTION']);
			$status = trim($_POST['STATUS']);

			if (empty($name)) {
				$this->arResult['ERROR'] = 'Название задачи не может быть пустым';
			} else {
				$updateResult = true;
				if ($name !== $task['NAME']) {
					$updateResult = $updateResult && $this->controller->updateAction($taskId, 'NAME', $name);
				}
				if ($description !== $task['DESCRIPTION']) {
					$updateResult = $updateResult && $this->controller->updateAction($taskId, 'DESCRIPTION', $description);
				}
				if ($status !== $task['STATUS']) {
					$updateResult = $updateResult && $this->controller->updateAction($taskId, 'STATUS', $status);
				}

				if ($updateResult) {
					LocalRedirect('/tasks/');
				} else {
					$this->arResult['ERROR'] = 'Ошибка при обновлении задачи';
				}
			}
		}

		$this->includeComponentTemplate();
	}
}