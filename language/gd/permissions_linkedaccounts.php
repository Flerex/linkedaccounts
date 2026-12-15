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

	'ACL_U_SWITCH_ACCOUNTS'                  => 'Faodaidh iad leum eadar cunntasan',
	'ACL_U_LINK_ACCOUNTS'                    => 'Faodaidh iad cunntasan a cheangal ri chèile',
	'ACL_A_LINK_ACCOUNTS'                    => 'Faodaidh iad ceanglaichean eadar cunntasan a stiùireadh',
	'ACL_U_POST_AS_ACCOUNT'                  => 'Faodaidh iad postadh mar aon dhe na cunntasan ceangailte aca',
	'ACL_U_VIEW_OTHER_USERS_LINKED_ACCOUNTS' => 'Faodaidh iad cunntasan ceangailte aig cleachdaichean eile fhaicinn',

));
