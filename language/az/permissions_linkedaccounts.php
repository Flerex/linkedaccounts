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

	'ACL_U_SWITCH_ACCOUNTS'                  => 'Hesablar arasında keçid edə bilər',
	'ACL_U_LINK_ACCOUNTS'                    => 'Hesabları əlaqələndirə bilər',
	'ACL_A_LINK_ACCOUNTS'                    => 'Hesab əlaqələrini idarə edə bilər',
	'ACL_U_POST_AS_ACCOUNT'                  => 'Əlaqələndirdiyi hesablardan biri ilə yazı göndərə bilər',
	'ACL_U_VIEW_OTHER_USERS_LINKED_ACCOUNTS' => 'Digər istifadəçilərin əlaqələndirilmiş hesablarını görə bilər',

));
