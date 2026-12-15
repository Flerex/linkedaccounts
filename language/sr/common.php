<?php
/**
 *
 * Linked Accounts extension for phpBB 3.2
 *
 * @copyright (c) 2018 Flerex
 * @author        Flerex <flerex@icloud.com>
 * @license       GNU General Public License, version 2 (GPL-2.0)
 *
 */

if (!defined('IN_PHPBB'))
{
	exit;
}

if (!isset($linkedaccounts_serbian_cyrillic) && (require __DIR__ . '/../serbian_locale.php') === 'sr-latin')
{
	require __DIR__ . '/../sr-latin/common.php';
	return;
}

if (empty($lang) || !is_array($lang))
{
	$lang = array();
}

$lang = array_merge($lang, array(

	// General translations
	'LINKED_ACCOUNTS'                           => 'Повезани налози',
	'ADM_LINKED_ACCOUNTS'                       => 'Повезани налози',

	// UCP Management Module
	'LINKED_ACCOUNTS_MANAGEMENT'                => 'Управљање налозима',
	'LINKED_ACCOUNTS_DESCRIPTION'               => 'Овде можете да повежете друге налоге са налогом на који сте пријављени. Тако можете да прелазите с једног налога на други без поновног уноса лозинке сваки пут.',
	'LINK_ACCOUNT'                              => 'Повежи налог',
	'ACCOUNT'                                   => 'Налог',
	'LINKED_ON'                                 => 'Датум повезивања',
	'NO_LINKED_ACCOUNTS'                        => 'Нема повезаних налога.',
	'UNLINK_ACCOUNT'                            => 'Раскини везу са налогом',
	'SUCCESSFUL_UNLINKING'                      => 'Веза између налога је уклоњена.',

	// UCP Linking Module
	'LINKING_ACCOUNT'                           => 'Повезивање налога',
	'ACCOUNT_LINKING_EXPLAIN'                   => 'Унесите податке за пријаву на налог који желите да повежете.',
	'FIND_ACCOUNT'                              => 'Пронађи налог',
	'CURRENT_PASSWORD_EXPLAIN_LINKACCOUNTS'     => 'Унесите тренутну лозинку да бисте потврдили повезивање.',
	'EMPTY_FIELDS'                              => 'Корисничко име и лозинка су обавезни.',
	'INCORRECT_LINKED_ACCOUNT_CREDENTIALS'      => 'Унети подаци за пријаву не одговарају ниједном налогу.',
	'SAME_ACCOUNT'                              => 'Налог не можете повезати са самим собом.',
	'INACTIVE_ACCOUNT'                          => 'Изгледа да је налог који желите да повежете неактиван.',
	'BANNED_ACCOUNT'                            => 'Изгледа да је налог који желите да повежете блокиран.',
	'ALREADY_LINKED'                            => 'Овај налог је већ повезан са вашим налогом.',
	'MAX_LINKS_EXCEEDED'                        => 'Достигли сте највећи дозвољени број веза.',

	// Switching process
	'ACCOUNTS_SWITCHED'                         => 'Прелазак на други налог је успео.',
	'INVALID_LINKED_ACCOUNT'                    => 'Не можете да пређете на овај налог.',

	// ACP Overview Module
	'ADM_LINKED_ACCOUNTS_OVERVIEW'              => 'Преглед',
	'ADM_LINKED_ACCOUNTS_OVERVIEW_EXPLAIN'      => 'Овде ћете пронаћи статистику коришћења и списак корисника са повезаним налозима.',
	'LINKED_ACCOUNTS_COUNT'                     => 'Корисници са повезаним налозима',
	'LINKED_ACCOUNTS_COUNT_EXPLAIN'             => 'Број налога са најмање једном везом.',
	'LINK_COUNT'                                => 'Везе',
	'LINK_COUNT_EXPLAIN'                        => 'Укупан број направљених веза.',
	'NO_ACCOUNTS_LINKED'                        => 'Нема налога са везама.',

	// ACP Management Module
	'ADM_LINKED_ACCOUNTS_MANAGEMENT'            => 'Управљање корисницима',
	'SELECT_USER'                               => 'Изаберите корисника',
	'MANAGING_USER'                             => 'Управљање корисником :: %s',
	'ACCOUNT_LINKS'                             => 'Повезани налози',
	'LINK_ACCOUNTS'                             => 'Повежи налоге',
	'LINK_ACCOUNTS_EXPLAIN'                     => 'Овде можете да направите везе за овог корисника.',
	'SUCCESSFUL_MULTI_LINK_CREATION'            => 'Везе су направљене.',

	// ACP Settings Module
	'ADM_LINKED_ACCOUNTS_SETTINGS'              => 'Подешавања',
	'ADM_LINKED_ACCOUNTS_SETTINGS_EXPLAIN'      => 'Овде можете да прилагодите неке функције додатка.',
	'CONF_AJAX'                                 => 'Користи AJAX при преласку на други налог',
	'CONF_AJAX_EXPLAIN'                         => 'Ако укључите ову опцију, преусмеравање се врши аутоматски без приказивања странице „Информације”. Корисници чији прегледачи не подржавају AJAX и даље ће видети ту страницу.',
	'CONF_RETURN_TO_INDEX'                      => 'Врати се на почетну страницу при преласку на други налог',
	'CONF_RETURN_TO_INDEX_EXPLAIN'              => 'Када је ова опција искључена, после преласка на други налог враћате се на исту страницу.',
	'CONF_PRIVATE_LINKS'                        => 'Приватне везе',
	'CONF_PRIVATE_LINKS_EXPLAIN'                => 'Ако изаберете „Да”, мени за прелазак на други налог биће сакривен од корисника који немају дозволу за прелазак, чак и ако имају повезане налоге. То може да представља безбедносни ризик. Препоручује се да опција остане искључена.',
	'CONF_PRESERVE_ADMIN_SESSION'               => 'Задржи администраторску сесију',
	'CONF_PRESERVE_ADMIN_SESSION_EXPLAIN'       => 'Када је ова опција укључена, администратор који је већ поново унео лозинку неће морати да је унесе још једном при преласку на други налог. Препоручује се да опција остане искључена.',
	'CONF_PRESERVE_VIEW_ONLINE_SESSION'         => 'Задржи видљивост статуса присутности',
	'CONF_PRESERVE_VIEW_ONLINE_SESSION_EXPLAIN' => 'Када је ова опција укључена, ако пређете са скривеног налога на повезани налог, статус присутности остаће скривен без обзира на подешавање тог налога.',
	'CONF_MAX_LINKS'                            => 'Највећи број веза',
	'CONF_MAX_LINKS_EXPLAIN'                    => 'Највећи дозвољени број веза по налогу. Смањивање тог броја не уклања постојеће везе. Унесите 0 за неограничен број веза (подразумевано).',

	// Posting as
	'POSTING_AS'                                => 'Објави као',

));
