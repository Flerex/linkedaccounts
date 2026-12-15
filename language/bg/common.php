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

if (empty($lang) || !is_array($lang))
{
	$lang = array();
}

$lang = array_merge($lang, array(

	// General translations
	'LINKED_ACCOUNTS'                           => 'Свързани акаунти',
	'ADM_LINKED_ACCOUNTS'                       => 'Свързани акаунти',

	// UCP Management Module
	'LINKED_ACCOUNTS_MANAGEMENT'                => 'Управление на акаунти',
	'LINKED_ACCOUNTS_DESCRIPTION'               => 'Тук можете да свържете други акаунти с акаунта, в който сте влезли. След това можете да превключвате между тях, без да въвеждате паролата си всеки път.',
	'LINK_ACCOUNT'                              => 'Свързване на акаунт',
	'ACCOUNT'                                   => 'Акаунт',
	'LINKED_ON'                                 => 'Дата на свързване',
	'NO_LINKED_ACCOUNTS'                        => 'Няма свързани акаунти.',
	'UNLINK_ACCOUNT'                            => 'Премахване на връзката с акаунта',
	'SUCCESSFUL_UNLINKING'                      => 'Връзката между акаунтите е премахната.',

	// UCP Linking Module
	'LINKING_ACCOUNT'                           => 'Свързване на акаунти',
	'ACCOUNT_LINKING_EXPLAIN'                   => 'Въведете данните за вход на акаунта, който искате да свържете.',
	'FIND_ACCOUNT'                              => 'Намиране на акаунт',
	'CURRENT_PASSWORD_EXPLAIN_LINKACCOUNTS'     => 'Въведете текущата си парола, за да потвърдите свързването.',
	'EMPTY_FIELDS'                              => 'Потребителското име и паролата са задължителни.',
	'INCORRECT_LINKED_ACCOUNT_CREDENTIALS'      => 'Въведените данни за вход не съответстват на никой акаунт.',
	'SAME_ACCOUNT'                              => 'Не можете да свържете акаунт със самия него.',
	'INACTIVE_ACCOUNT'                          => 'Акаунтът, който искате да свържете, изглежда неактивен.',
	'BANNED_ACCOUNT'                            => 'Акаунтът, който искате да свържете, изглежда блокиран.',
	'ALREADY_LINKED'                            => 'Този акаунт вече е свързан с вашия.',
	'MAX_LINKS_EXCEEDED'                        => 'Достигнахте максималния брой разрешени връзки.',

	// Switching process
	'ACCOUNTS_SWITCHED'                         => 'Акаунтът е сменен успешно.',
	'INVALID_LINKED_ACCOUNT'                    => 'Не можете да превключите към този акаунт.',

	// ACP Overview Module
	'ADM_LINKED_ACCOUNTS_OVERVIEW'              => 'Общ преглед',
	'ADM_LINKED_ACCOUNTS_OVERVIEW_EXPLAIN'      => 'Тук ще намерите статистика за употребата и списък с потребителите, които имат свързани акаунти.',
	'LINKED_ACCOUNTS_COUNT'                     => 'Потребители със свързани акаунти',
	'LINKED_ACCOUNTS_COUNT_EXPLAIN'             => 'Брой акаунти с поне една връзка.',
	'LINK_COUNT'                                => 'Връзки',
	'LINK_COUNT_EXPLAIN'                        => 'Общ брой създадени връзки.',
	'NO_ACCOUNTS_LINKED'                        => 'Няма акаунти с връзки.',

	// ACP Management Module
	'ADM_LINKED_ACCOUNTS_MANAGEMENT'            => 'Управление на потребители',
	'SELECT_USER'                               => 'Избор на потребител',
	'MANAGING_USER'                             => 'Управление на потребителя :: %s',
	'ACCOUNT_LINKS'                             => 'Свързани акаунти',
	'LINK_ACCOUNTS'                             => 'Свързване на акаунти',
	'LINK_ACCOUNTS_EXPLAIN'                     => 'Тук можете да създадете връзки за този потребител.',
	'SUCCESSFUL_MULTI_LINK_CREATION'            => 'Връзките са създадени успешно.',

	// ACP Settings Module
	'ADM_LINKED_ACCOUNTS_SETTINGS'              => 'Настройки',
	'ADM_LINKED_ACCOUNTS_SETTINGS_EXPLAIN'      => 'Тук можете да настройвате някои функции на разширението.',
	'CONF_AJAX'                                 => 'Използване на AJAX при смяна на акаунт',
	'CONF_AJAX_EXPLAIN'                         => 'Когато опцията е включена, ще бъдете пренасочени автоматично, без да минавате през страницата „Информация“. Потребителите без поддръжка на AJAX ще продължат да виждат тази страница.',
	'CONF_RETURN_TO_INDEX'                      => 'Връщане към началната страница при смяна на акаунт',
	'CONF_RETURN_TO_INDEX_EXPLAIN'              => 'Когато опцията е изключена, след смяна на акаунта се връщате на същата страница.',
	'CONF_PRIVATE_LINKS'                        => 'Скрити връзки',
	'CONF_PRIVATE_LINKS_EXPLAIN'                => 'Ако изберете „Да“, менюто за смяна на акаунта се скрива за потребителите без право да сменят акаунти, дори да имат свързани акаунти. Това може да създаде риск за сигурността. Препоръчва се опцията да остане изключена.',
	'CONF_PRESERVE_ADMIN_SESSION'               => 'Запазване на административната сесия',
	'CONF_PRESERVE_ADMIN_SESSION_EXPLAIN'       => 'Ако опцията е включена, администратор, който вече е въвел повторно паролата си, няма да трябва да я въвежда отново при смяна на акаунта. Препоръчва се опцията да остане изключена.',
	'CONF_PRESERVE_VIEW_ONLINE_SESSION'         => 'Запазване на видимостта на онлайн състоянието',
	'CONF_PRESERVE_VIEW_ONLINE_SESSION_EXPLAIN' => 'Когато опцията е включена, ако преминете от акаунт със скрито онлайн състояние към свързан акаунт, ще останете скрити независимо от настройките на новия акаунт.',
	'CONF_MAX_LINKS'                            => 'Максимален брой връзки',
	'CONF_MAX_LINKS_EXPLAIN'                    => 'Максимален брой разрешени връзки за един акаунт. Намаляването на броя не премахва съществуващите връзки. Въведете 0 за неограничен брой връзки (по подразбиране).',

	// Posting as
	'POSTING_AS'                                => 'Публикуване от името на',

));
