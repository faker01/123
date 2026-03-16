<?php
require_once($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_before.php");
$taskId = (int)$_REQUEST['ID'];
if ($taskId > 0) {
	$APPLICATION->IncludeComponent('up:task.delete', '', ['TASK_ID' => $taskId]);
} else {
	LocalRedirect('/tasks/');
}