<?php
require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php");
$APPLICATION->SetTitle("Создание задачи");
$APPLICATION->IncludeComponent('up:task.create', '', [
	'DATE_FORMAT' => 'd.m.Y H:i:s'
]);
require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php");