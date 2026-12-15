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

	'ACL_U_SWITCH_ACCOUNTS'                  => 'Може да превключва между акаунти',
	'ACL_U_LINK_ACCOUNTS'                    => 'Може да свързва акаунти',
	'ACL_A_LINK_ACCOUNTS'                    => 'Може да управлява връзките между акаунти',
	'ACL_U_POST_AS_ACCOUNT'                  => 'Може да публикува от името на свой свързан акаунт',
	'ACL_U_VIEW_OTHER_USERS_LINKED_ACCOUNTS' => 'Може да вижда свързаните акаунти на други потребители',

));
