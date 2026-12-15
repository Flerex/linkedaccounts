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
	'LINKED_ACCOUNTS'                           => '連結帳號',
	'ADM_LINKED_ACCOUNTS'                       => '連結帳號',

	// UCP Management Module
	'LINKED_ACCOUNTS_MANAGEMENT'                => '帳號管理',
	'LINKED_ACCOUNTS_DESCRIPTION'               => '您可以將其他帳號連結到目前登入的帳號。連結後，切換帳號時不必每次都輸入密碼。',
	'LINK_ACCOUNT'                              => '連結帳號',
	'ACCOUNT'                                   => '帳號',
	'LINKED_ON'                                 => '連結日期',
	'NO_LINKED_ACCOUNTS'                        => '目前沒有連結的帳號。',
	'UNLINK_ACCOUNT'                            => '解除帳號連結',
	'SUCCESSFUL_UNLINKING'                      => '已解除帳號連結。',

	// UCP Linking Module
	'LINKING_ACCOUNT'                           => '連結帳號',
	'ACCOUNT_LINKING_EXPLAIN'                   => '請輸入要連結的帳號的登入資料。',
	'FIND_ACCOUNT'                              => '尋找帳號',
	'CURRENT_PASSWORD_EXPLAIN_LINKACCOUNTS'     => '請輸入目前帳號的密碼以確認連結。',
	'EMPTY_FIELDS'                              => '使用者名稱和密碼不得留空。',
	'INCORRECT_LINKED_ACCOUNT_CREDENTIALS'      => '輸入的登入資料與任何帳號都不相符。',
	'SAME_ACCOUNT'                              => '無法將帳號連結到本身。',
	'INACTIVE_ACCOUNT'                          => '您要連結的帳號似乎尚未啟用。',
	'BANNED_ACCOUNT'                            => '您要連結的帳號似乎已遭停權。',
	'ALREADY_LINKED'                            => '這個帳號已經和您的帳號連結。',
	'MAX_LINKS_EXCEEDED'                        => '已達允許的連結數量上限。',

	// Switching process
	'ACCOUNTS_SWITCHED'                         => '已成功切換帳號。',
	'INVALID_LINKED_ACCOUNT'                    => '您無法切換到這個帳號。',

	// ACP Overview Module
	'ADM_LINKED_ACCOUNTS_OVERVIEW'              => '總覽',
	'ADM_LINKED_ACCOUNTS_OVERVIEW_EXPLAIN'      => '此處顯示使用統計，以及有連結其他帳號的使用者清單。',
	'LINKED_ACCOUNTS_COUNT'                     => '擁有連結帳號的使用者',
	'LINKED_ACCOUNTS_COUNT_EXPLAIN'             => '至少有一個連結的帳號數。',
	'LINK_COUNT'                                => '帳號連結',
	'LINK_COUNT_EXPLAIN'                        => '已建立的連結總數。',
	'NO_ACCOUNTS_LINKED'                        => '目前沒有任何帳號設有連結。',

	// ACP Management Module
	'ADM_LINKED_ACCOUNTS_MANAGEMENT'            => '管理使用者',
	'SELECT_USER'                               => '選取使用者',
	'MANAGING_USER'                             => '使用者管理 :: %s',
	'ACCOUNT_LINKS'                             => '連結帳號',
	'LINK_ACCOUNTS'                             => '連結帳號',
	'LINK_ACCOUNTS_EXPLAIN'                     => '您可以在此為這位使用者建立帳號連結。',
	'SUCCESSFUL_MULTI_LINK_CREATION'            => '已成功建立帳號連結。',

	// ACP Settings Module
	'ADM_LINKED_ACCOUNTS_SETTINGS'              => '設定',
	'ADM_LINKED_ACCOUNTS_SETTINGS_EXPLAIN'      => '您可以在此調整擴充功能的部分設定。',
	'CONF_AJAX'                                 => '切換帳號時使用 AJAX',
	'CONF_AJAX_EXPLAIN'                         => '啟用後，系統會自動重新導向，無須經過「資訊」頁面。不支援 AJAX 的使用者仍會經過該頁面。',
	'CONF_RETURN_TO_INDEX'                      => '切換帳號時返回討論區首頁',
	'CONF_RETURN_TO_INDEX_EXPLAIN'              => '停用此選項後，切換帳號會返回原本的頁面。',
	'CONF_PRIVATE_LINKS'                        => '隱藏帳號連結',
	'CONF_PRIVATE_LINKS_EXPLAIN'                => '選擇「是」後，使用者即使有連結帳號，只要沒有切換帳號的權限，就不會看到切換選單。此設定可能造成安全風險，建議維持停用。',
	'CONF_PRESERVE_ADMIN_SESSION'               => '保留管理工作階段',
	'CONF_PRESERVE_ADMIN_SESSION_EXPLAIN'       => '啟用後，已重新輸入密碼的管理員在切換帳號時不必再次輸入密碼。建議維持停用。',
	'CONF_PRESERVE_VIEW_ONLINE_SESSION'         => '保留線上狀態的可見性',
	'CONF_PRESERVE_VIEW_ONLINE_SESSION_EXPLAIN' => '啟用後，從隱藏線上狀態的帳號切換到連結帳號時，不論目標帳號的設定為何，線上狀態都會保持隱藏。',
	'CONF_MAX_LINKS'                            => '連結數量上限',
	'CONF_MAX_LINKS_EXPLAIN'                    => '每個帳號允許的連結數量上限。降低此上限不會刪除現有連結。輸入 0 表示不限制連結數量（預設值）。',

	// Posting as
	'POSTING_AS'                                => '發文使用的帳號',

));
