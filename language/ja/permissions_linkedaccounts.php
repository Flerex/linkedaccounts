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

	'ACL_U_SWITCH_ACCOUNTS'                  => 'アカウントを切り替えられる',
	'ACL_U_LINK_ACCOUNTS'                    => 'アカウントを連携できる',
	'ACL_A_LINK_ACCOUNTS'                    => 'アカウントの連携を管理できる',
	'ACL_U_POST_AS_ACCOUNT'                  => '自分の連携済みアカウントで投稿できる',
	'ACL_U_VIEW_OTHER_USERS_LINKED_ACCOUNTS' => '他のユーザーの連携済みアカウントを閲覧できる',

));
