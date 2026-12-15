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

	'ACL_U_SWITCH_ACCOUNTS'                  => 'Μπορεί να αλλάζει λογαριασμό',
	'ACL_U_LINK_ACCOUNTS'                    => 'Μπορεί να συνδέει λογαριασμούς',
	'ACL_A_LINK_ACCOUNTS'                    => 'Μπορεί να διαχειρίζεται τις συνδέσεις λογαριασμών',
	'ACL_U_POST_AS_ACCOUNT'                  => 'Μπορεί να δημοσιεύει με έναν από τους συνδεδεμένους λογαριασμούς του',
	'ACL_U_VIEW_OTHER_USERS_LINKED_ACCOUNTS' => 'Μπορεί να βλέπει τους συνδεδεμένους λογαριασμούς άλλων χρηστών',

));
