<?php
namespace Up\Tasks\Model;

use Bitrix\Main\Localization\Loc;
use Bitrix\Main\ORM\Data\DataManager;
use Bitrix\Main\ORM\Fields\DatetimeField;
use Bitrix\Main\ORM\Fields\IntegerField;
use Bitrix\Main\ORM\Fields\StringField;
use Bitrix\Main\ORM\Fields\TextField;
use Bitrix\Main\ORM\Fields\Validators\LengthValidator;

/**
 * Class TaskTable
 *
 * Fields:
 * <ul>
 * <li> ID int mandatory
 * <li> NAME string(255) mandatory
 * <li> DESCRIPTION text optional
 * <li> STATUS string(10) optional default 'new'
 * <li> DATE_CREATION datetime mandatory
 * <li> DATE_UPDATE datetime optional
 * </ul>
 *
 * @package Bitrix\Tasks
 **/

class TaskTable extends DataManager
{
	/**
	 * Returns DB table name for entity.
	 *
	 * @return string
	 */
	public static function getTableName()
	{
		return 'up_tasks_task';
	}

	/**
	 * Returns entity map definition.
	 *
	 * @return array
	 */
	public static function getMap()
	{
		return [
			new IntegerField(
				'ID',
				[
					'primary' => true,
					'autocomplete' => true,
					'title' => Loc::getMessage('TASK_ENTITY_ID_FIELD'),
				]
			),
			new StringField(
				'NAME',
				[
					'required' => true,
					'validation' => function()
					{
						return[
							new LengthValidator(null, 255),
						];
					},
					'title' => Loc::getMessage('TASK_ENTITY_NAME_FIELD'),
				]
			),
			new TextField(
				'DESCRIPTION',
				[
					'title' => Loc::getMessage('TASK_ENTITY_DESCRIPTION_FIELD'),
				]
			),
			new StringField(
				'STATUS',
				[
					'default' => 'new',
					'validation' => function()
					{
						return[
							new LengthValidator(null, 10),
						];
					},
					'title' => Loc::getMessage('TASK_ENTITY_STATUS_FIELD'),
				]
			),
			new DatetimeField(
				'DATE_CREATION',
				[
					'required' => true,
					'title' => Loc::getMessage('TASK_ENTITY_DATE_CREATION_FIELD'),
				]
			),
			new DatetimeField(
				'DATE_UPDATE',
				[
					'title' => Loc::getMessage('TASK_ENTITY_DATE_UPDATE_FIELD'),
				]
			),
		];
	}
}
