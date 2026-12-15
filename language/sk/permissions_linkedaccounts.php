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

	'ACL_U_SWITCH_ACCOUNTS'                  => 'Môže prepínať medzi účtami',
	'ACL_U_LINK_ACCOUNTS'                    => 'Môže prepájať účty',
	'ACL_A_LINK_ACCOUNTS'                    => 'Môže spravovať prepojenia medzi účtami',
	'ACL_U_POST_AS_ACCOUNT'                  => 'Môže prispievať pod jedným zo svojich prepojených účtov',
	'ACL_U_VIEW_OTHER_USERS_LINKED_ACCOUNTS' => 'Môže zobraziť prepojené účty iných používateľov',

));
