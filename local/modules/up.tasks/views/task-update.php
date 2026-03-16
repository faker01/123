<?php
require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php");
$APPLICATION->SetTitle("Редактирование задачи");
$taskId = (int)$_REQUEST['id'];
$APPLICATION->IncludeComponent('up:task.update', '', [
	'TASK_ID' => $taskId,
	'DATE_FORMAT' => 'd.m.Y H:i:s'
]);

require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php");