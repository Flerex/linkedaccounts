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

	'ACL_U_SWITCH_ACCOUNTS'                  => 'Può passare da un account all’altro',
	'ACL_U_LINK_ACCOUNTS'                    => 'Può collegare gli account',
	'ACL_A_LINK_ACCOUNTS'                    => 'Può gestire i collegamenti tra account',
	'ACL_U_POST_AS_ACCOUNT'                  => 'Può pubblicare come uno dei propri account collegati',
	'ACL_U_VIEW_OTHER_USERS_LINKED_ACCOUNTS' => 'Può vedere gli account collegati degli altri utenti',

));
