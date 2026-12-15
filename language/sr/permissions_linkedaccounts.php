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
	require __DIR__ . '/../sr-latin/permissions_linkedaccounts.php';
	return;
}

if (empty($lang) || !is_array($lang))
{
	$lang = array();
}

$lang = array_merge($lang, array(

	'ACL_U_SWITCH_ACCOUNTS'                  => 'Може да прелази са једног налога на други',
	'ACL_U_LINK_ACCOUNTS'                    => 'Може да повезује налоге',
	'ACL_A_LINK_ACCOUNTS'                    => 'Може да управља везама између налога',
	'ACL_U_POST_AS_ACCOUNT'                  => 'Може да објављује са једног од својих повезаних налога',
	'ACL_U_VIEW_OTHER_USERS_LINKED_ACCOUNTS' => 'Може да види повезане налоге других корисника',

));
