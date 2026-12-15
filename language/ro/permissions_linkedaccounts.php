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

	'ACL_U_SWITCH_ACCOUNTS'                  => 'Poate comuta între conturi',
	'ACL_U_LINK_ACCOUNTS'                    => 'Poate asocia conturi',
	'ACL_A_LINK_ACCOUNTS'                    => 'Poate gestiona asocierile dintre conturi',
	'ACL_U_POST_AS_ACCOUNT'                  => 'Poate publica de pe unul dintre conturile sale asociate',
	'ACL_U_VIEW_OTHER_USERS_LINKED_ACCOUNTS' => 'Poate vedea conturile asociate ale altor utilizatori',

));
