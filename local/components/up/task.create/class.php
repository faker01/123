<?php
use Up\Tasks\Controller\TasksController;

class TaskCreateComponent extends CBitrixComponent
{
	private TasksController $controller;

	public function __construct($component = null)
	{
		parent::__construct($component);
		$this->controller = new TasksController();
	}

	public function onPrepareComponentParams($arParams)
	{
		$arParams['DATE_FORMAT'] = $arParams['DATE_FORMAT'] ?? 'd.m.Y';
		return $arParams;
	}

	public function executeComponent()
	{
		$this->arResult['DATE_FORMAT'] = $this->arParams['DATE_FORMAT'];

		if ($_SERVER['REQUEST_METHOD'] === 'POST' && check_bitrix_sessid()) {
			$name = trim($_POST['NAME']);
			$description = trim($_POST['DESCRIPTION']);
			$status = trim($_POST['STATUS']) ?: 'new';

			if (empty($name)) {
				$this->arResult['ERROR'] = 'Название задачи не может быть пустым';
			} else {
				$result = $this->controller->createAction($name, $description, $status);
				if ($result && isset($result['status']) && $result['status'] === 'ok') {
					LocalRedirect('/tasks/');
				} else {
					$this->arResult['ERROR'] = 'Ошибка при создании задачи';
				}
			}
		}

		$this->includeComponentTemplate();
	}
}