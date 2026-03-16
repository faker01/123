<?php

namespace Up\Tasks\Repository;

use DateTime;
use Error;
use Up\Tasks\Model\TaskTable;


class TasksRepository
{
	private const TASKS_ON_PAGE = 20;

	public function getNumOfPages(): int
	{
		/*$numOfTasks = TaskTable::getList([
			'select' => ['ID'],
			'runtime' => [new ORM\Fields\ExpressionField('ID', 'COUNT(*)')]
		])->fetch();

		return (int) ceil($numOfTasks / 20);*/
		return 1;
	}

	public function getTasksPage(int $pageNumber): array
	{
		$ormGetTasksPage = TaskTable::getList(
			[
				'select' => ['*'],
				'order' => ['DATE_CREATION' => 'DESC'],
				'limit' => self::TASKS_ON_PAGE,
				'offset' => ($pageNumber - 1) * self::TASKS_ON_PAGE,
			]
		);
		return $ormGetTasksPage->fetchAll();
	}

	public function getTaskById($id): array
	{
		$ormGetTask = TaskTable::getById($id);

		return $ormGetTask->fetch();
	}

	public function createTask(string $name, string $description, string $status='new'): bool
	{
		$ormAddTask = TaskTable::add(
			[
				'NAME' => $name,
				'DESCRIPTION' => $description,
				'STATUS' => $status,
				'DATE_CREATION' => new DateTime(),
			]
		);

		return $ormAddTask->isSuccess();
	}

	public function updateTask($id, string $column, string $value): bool
	{
		if (!$this->getTaskById($id))
		{
			throw new \Exception("task {$id} not found", 'taskId_invalid');
		}

		$ormUpdateTask = TaskTable::update($id,
			[
				$column => $value,
				'DATE_UPDATE' => new DateTime(),
			]
		);

		return $ormUpdateTask->isSuccess();
	}

	public function deleteTask($id): bool
	{
		$ormDeleteTask = TaskTable::delete($id);

		return $ormDeleteTask->isSuccess();
	}
}