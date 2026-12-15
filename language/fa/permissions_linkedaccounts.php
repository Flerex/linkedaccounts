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

	'ACL_U_SWITCH_ACCOUNTS'                  => 'می‌تواند بین حساب‌ها جابه‌جا شود',
	'ACL_U_LINK_ACCOUNTS'                    => 'می‌تواند حساب‌ها را به هم پیوند دهد',
	'ACL_A_LINK_ACCOUNTS'                    => 'می‌تواند پیوندهای بین حساب‌ها را مدیریت کند',
	'ACL_U_POST_AS_ACCOUNT'                  => 'می‌تواند با یکی از حساب‌های پیوندشدهٔ خود مطلب بفرستد',
	'ACL_U_VIEW_OTHER_USERS_LINKED_ACCOUNTS' => 'می‌تواند حساب‌های پیوندشدهٔ کاربران دیگر را ببیند',

));
