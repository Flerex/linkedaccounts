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

	'ACL_U_SWITCH_ACCOUNTS'                  => 'Može da prelazi sa jednog naloga na drugi',
	'ACL_U_LINK_ACCOUNTS'                    => 'Može da povezuje naloge',
	'ACL_A_LINK_ACCOUNTS'                    => 'Može da upravlja vezama između naloga',
	'ACL_U_POST_AS_ACCOUNT'                  => 'Može da objavljuje sa jednog od svojih povezanih naloga',
	'ACL_U_VIEW_OTHER_USERS_LINKED_ACCOUNTS' => 'Može da vidi povezane naloge drugih korisnika',

));
