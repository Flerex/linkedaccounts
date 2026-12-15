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

	'ACL_U_SWITCH_ACCOUNTS'                  => '可以切换账号',
	'ACL_U_LINK_ACCOUNTS'                    => '可以关联账号',
	'ACL_A_LINK_ACCOUNTS'                    => '可以管理账号关联',
	'ACL_U_POST_AS_ACCOUNT'                  => '可以使用自己的关联账号发帖',
	'ACL_U_VIEW_OTHER_USERS_LINKED_ACCOUNTS' => '可以查看其他用户的关联账号',

));
