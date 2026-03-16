<?php

use Bitrix\Main\Routing\Controllers\PublicPageController;
use Bitrix\Main\Routing\RoutingConfigurator;

return function (RoutingConfigurator $routes) {

	$routes->get('/', new PublicPageController('/local/modules/up.tasks/views/task-list.php'));
	$routes->get('/tasks/', new PublicPageController('/local/modules/up.tasks/views/task-list.php'));

	$routes->get('/tasks/create/', new PublicPageController('/local/modules/up.tasks/views/task-create.php'));
	$routes->get('/tasks/{id}/edit/', new PublicPageController('/local/modules/up.tasks/views/task-update.php'));
	$routes->get('/tasks/{id}/', new PublicPageController('/local/modules/up.tasks/views/task-detail.php'));

	$routes->post('/tasks/', new PublicPageController('/local/modules/up.tasks/views/task-create.php'));
	$routes->post('/tasks/{id}/', new PublicPageController('/local/modules/up.tasks/views/task-update.php'));
	$routes->post('/tasks/{id}/delete/', new PublicPageController('/local/modules/up.tasks/views/task-delete.php'));


	/*$routes->post('/projects/{id}/issue/', function () {
		// create new issue
	});

	$routes->get('/issues/{id}/edit/', new PublicPageController('/local/modules/up.tasks/views/task-create.php'));
	$routes->get('/issues/{id}/', new PublicPageController('/local/modules/up.tasks/views/task-details.php'));

	$routes->post('/issues/{id}/', function () {
		// update existing task
	});
	$routes->post('/issues/{id}/delete/', function () {
		// delete task
	});
	$routes->post('/issues/{id}/comment/', function () {
		// handle adding comment
		var_dump($_REQUEST);die;
	});*/
};