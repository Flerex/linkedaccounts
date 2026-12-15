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

	// General translations
	'LINKED_ACCOUNTS'                           => '关联账号',
	'ADM_LINKED_ACCOUNTS'                       => '关联账号',

	// UCP Management Module
	'LINKED_ACCOUNTS_MANAGEMENT'                => '账号管理',
	'LINKED_ACCOUNTS_DESCRIPTION'               => '您可以将其他账号与当前登录的账号关联。关联后，切换账号时无需每次都输入密码。',
	'LINK_ACCOUNT'                              => '关联账号',
	'ACCOUNT'                                   => '账号',
	'LINKED_ON'                                 => '关联时间',
	'NO_LINKED_ACCOUNTS'                        => '没有关联的账号。',
	'UNLINK_ACCOUNT'                            => '解除账号关联',
	'SUCCESSFUL_UNLINKING'                      => '已解除账号关联。',

	// UCP Linking Module
	'LINKING_ACCOUNT'                           => '关联账号',
	'ACCOUNT_LINKING_EXPLAIN'                   => '请输入要关联的账号的登录信息。',
	'FIND_ACCOUNT'                              => '查找账号',
	'CURRENT_PASSWORD_EXPLAIN_LINKACCOUNTS'     => '请输入当前账号的密码以确认关联。',
	'EMPTY_FIELDS'                              => '用户名和密码不能为空。',
	'INCORRECT_LINKED_ACCOUNT_CREDENTIALS'      => '输入的登录信息与任何账号都不匹配。',
	'SAME_ACCOUNT'                              => '不能将账号与其自身关联。',
	'INACTIVE_ACCOUNT'                          => '您要关联的账号似乎尚未激活。',
	'BANNED_ACCOUNT'                            => '您要关联的账号似乎已被封禁。',
	'ALREADY_LINKED'                            => '此账号已与您的账号关联。',
	'MAX_LINKS_EXCEEDED'                        => '已达到允许的关联数量上限。',

	// Switching process
	'ACCOUNTS_SWITCHED'                         => '已成功切换账号。',
	'INVALID_LINKED_ACCOUNT'                    => '您无法切换到此账号。',

	// ACP Overview Module
	'ADM_LINKED_ACCOUNTS_OVERVIEW'              => '概览',
	'ADM_LINKED_ACCOUNTS_OVERVIEW_EXPLAIN'      => '这里显示使用统计，以及拥有其他关联账号的用户列表。',
	'LINKED_ACCOUNTS_COUNT'                     => '拥有关联账号的用户',
	'LINKED_ACCOUNTS_COUNT_EXPLAIN'             => '至少拥有一个关联的账号数。',
	'LINK_COUNT'                                => '账号关联',
	'LINK_COUNT_EXPLAIN'                        => '已创建的关联总数。',
	'NO_ACCOUNTS_LINKED'                        => '没有任何账号存在关联。',

	// ACP Management Module
	'ADM_LINKED_ACCOUNTS_MANAGEMENT'            => '管理用户',
	'SELECT_USER'                               => '选择用户',
	'MANAGING_USER'                             => '用户管理 :: %s',
	'ACCOUNT_LINKS'                             => '关联账号',
	'LINK_ACCOUNTS'                             => '关联账号',
	'LINK_ACCOUNTS_EXPLAIN'                     => '您可以在此为该用户创建账号关联。',
	'SUCCESSFUL_MULTI_LINK_CREATION'            => '已成功创建账号关联。',

	// ACP Settings Module
	'ADM_LINKED_ACCOUNTS_SETTINGS'              => '设置',
	'ADM_LINKED_ACCOUNTS_SETTINGS_EXPLAIN'      => '您可以在此调整扩展的部分功能。',
	'CONF_AJAX'                                 => '切换账号时使用 AJAX',
	'CONF_AJAX_EXPLAIN'                         => '启用后，系统将自动跳转，无需经过“信息”页面。不支持 AJAX 的用户仍会经过该页面。',
	'CONF_RETURN_TO_INDEX'                      => '切换账号时返回论坛首页',
	'CONF_RETURN_TO_INDEX_EXPLAIN'              => '关闭此选项后，切换账号会返回原页面。',
	'CONF_PRIVATE_LINKS'                        => '隐藏账号关联',
	'CONF_PRIVATE_LINKS_EXPLAIN'                => '选择“是”时，即使用户拥有已关联的账号，只要没有切换账号的权限，就不会显示切换菜单。此设置可能带来安全风险，建议保持关闭。',
	'CONF_PRESERVE_ADMIN_SESSION'               => '保留管理会话',
	'CONF_PRESERVE_ADMIN_SESSION_EXPLAIN'       => '启用后，已经重新输入密码的管理员在切换账号时无需再次输入密码。建议保持关闭。',
	'CONF_PRESERVE_VIEW_ONLINE_SESSION'         => '保留在线状态的可见性',
	'CONF_PRESERVE_VIEW_ONLINE_SESSION_EXPLAIN' => '启用后，从隐藏在线状态的账号切换到关联账号时，无论目标账号的设置如何，在线状态仍会保持隐藏。',
	'CONF_MAX_LINKS'                            => '关联数量上限',
	'CONF_MAX_LINKS_EXPLAIN'                    => '每个账号允许的最大关联数。调低上限不会删除已有的关联。输入 0 表示不限数量（默认值）。',

	// Posting as
	'POSTING_AS'                                => '发帖账号',

));
