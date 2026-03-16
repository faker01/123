<?php

namespace Up\Tasks\Controller;

use Bitrix\Main\Engine\JsonController;
use Up\Tasks\Repository\TasksRepository;
use Bitrix\Main\UI\PageNavigation;


class TasksController extends JsonController
{
	private TasksRepository $tasksRepository;
	private int $numOfPages;

	function __construct()
	{
		$this->tasksRepository = new TasksRepository();

		$this->numOfPages = $this->tasksRepository->getNumOfPages();
	}

	public function readPageAction(int $page): ?array
	{
		if ( $page < 0 || $page > $this->numOfPages)
		{
			$this->addError(new Error('page number invalid', 'invalid_page_number'));

			return null;
		}

		try
		{
			return $this->tasksRepository->getTasksPage($page);
		}
		catch (\Exception $e)
		{
			$this->addError(new Error($e->getMessage(), $e->getCode()));

			return null;
		}

	}

	public function readTaskAction(int $taskId): ?array
	{
		try
		{
			return $this->tasksRepository->getTaskById($taskId);
		}
		catch (\Exception $e)
		{
			$this->addError(new Error($e->getMessage(), $e->getCode()));

			return null;
		}

	}

	public function getNumOfPages(): int
	{
		return $this->numOfPages;
	}

	public function createAction(string $name, string $description, string $status='new'): ?array
	{
		try
		{
			$createResult = $this->tasksRepository->createTask($name, $description, $status);
		}
		catch (\Exception $e)
		{
			$this->addError(new Error($e->getMessage(), $e->getCode()));

			return null;
		}

		if ($createResult)
		{
			$this->numOfPages = $this->tasksRepository->getNumOfPages();

			return [
				'status' => 'ok',
			];
		}

		$this->addError(new Error('failed to create task', 'create_failed'));

		return null;
	}

	public function updateAction(int $taskId, string $column, string $value): ?array
	{
		try
		{
			$updateResult = $this->tasksRepository->updateTask($taskId, $column, $value);
		}
		catch (\Exception $e)
		{
			$this->addError(new Error($e->getMessage(), $e->getCode()));

			return null;
		}


		if ($updateResult)
		{
			return [
				'status' => 'ok',
			];
		}

		$this->addError(new Error('failed to update task', 'update_failed'));

		return null;
	}

	public function deleteAction(int $taskId): ?array
	{
		try
		{
			$deleteResult = $this->tasksRepository->deleteTask($taskId);
		}
		catch (\Exception $e)
		{
			$this->addError(new Error($e->getMessage(), $e->getCode()));

			return null;
		}


		if ($deleteResult)
		{
			return [
				'status' => 'ok',
			];
		}

		$this->addError(new Error('failed to delete task', 'delete_failed'));

		return null;
	}
}
