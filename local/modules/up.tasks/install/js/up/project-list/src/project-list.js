import {Type, Tag, Loc} from 'main.core';
import './task-list.css';

export class TaskList
{
	constructor(options = {})
	{
		if (Type.isStringFilled(options.rootNodeId))
		{
			this.rootNodeId = options.rootNodeId;
		}
		else
		{
			throw new Error('TasktList: options.rootNodeId required');
		}

		this.rootNode = document.getElementById(this.rootNodeId);
		if (!this.rootNode)
		{
			throw new Error(`TaskList: element with id "${this.rootNodeId}" not found`);
		}

		this.taskList = [];
		this.reload();
	}

	reload()
	{
		this.loadList()
			.then(taskList => {
				this.taskList = taskList;

				this.render();
			});
	}

	loadList()
	{
		return new Promise((resolve, reject) => {
			BX.ajax.runAction(
				'up:tasks.task.getList',
				{
					data: {
						apiKey: 'very_secret_key',
					}
				})
				.then((responce) => {
					const taskList = responce.data.taskList;

					resolve(taskList);
				})
				.catch((error) => {
					console.error(error);
				})
			;
		});
	}

	render()
	{
		this.rootNode.innerHTML = '';

		const moviesContainerNode = Tag.render`<div class="columns"></div>`;

		this.taskList.forEach(taskData => {
			const taskNode = Tag.render`
				<div class="column">
					<div class="card task-card">
						<header class="card-header">
							<a class="card-header-title card-header-title-from-database" href="/tasks/${taskData.ID}/">
								${taskData.NAME}
							</a>
							<button class="card-header-icon" aria-label="more options">
								<span class="icon disabled">
								*
								</span>
							</button>
						</header>
					<div class="card-content">
						<div class="content">
							Lorem ipsum dolor sit amet, consectetur adipisicing elit. Autem blanditiis commodi cum dicta ex excepturi in ipsa, iusto maxime molestiae nobis non officia officiis porro sunt, tempore vel vero, voluptates!\t\t\t\t</div>
						</div>
						<footer class="card-footer">
							<span class="card-footer-item is-size-7">
								<strong>${Loc.getMessage('UP_TASKS_TASK_LIST_TASKS_OPENED')}</strong>: 10
							</span>
							<span class="card-footer-item is-size-7">
								<strong>${Loc.getMessage('UP_TASKS_TASK_LIST_LAST_ACTIVITY')}</strong>: 20.Mar 14:49
							</span>
						</footer>
					</div>
				</div>
			`;

			moviesContainerNode.appendChild(taskNode);
		});

		this.rootNode.appendChild(moviesContainerNode);
	}
}