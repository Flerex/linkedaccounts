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

	'ACL_U_SWITCH_ACCOUNTS'                  => 'Lahko preklaplja med računi',
	'ACL_U_LINK_ACCOUNTS'                    => 'Lahko povezuje račune',
	'ACL_A_LINK_ACCOUNTS'                    => 'Lahko upravlja povezave med računi',
	'ACL_U_POST_AS_ACCOUNT'                  => 'Lahko objavlja z enim od svojih povezanih računov',
	'ACL_U_VIEW_OTHER_USERS_LINKED_ACCOUNTS' => 'Lahko vidi povezane račune drugih uporabnikov',

));
