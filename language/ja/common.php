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
	'LINKED_ACCOUNTS'                           => '連携済みアカウント',
	'ADM_LINKED_ACCOUNTS'                       => '連携済みアカウント',

	// UCP Management Module
	'LINKED_ACCOUNTS_MANAGEMENT'                => 'アカウント管理',
	'LINKED_ACCOUNTS_DESCRIPTION'               => '現在ログインしているアカウントに、別のアカウントを連携できます。連携すると、毎回パスワードを入力せずにアカウントを切り替えられます。',
	'LINK_ACCOUNT'                              => 'アカウントを連携',
	'ACCOUNT'                                   => 'アカウント',
	'LINKED_ON'                                 => '連携日',
	'NO_LINKED_ACCOUNTS'                        => '連携済みのアカウントはありません。',
	'UNLINK_ACCOUNT'                            => 'アカウントの連携を解除',
	'SUCCESSFUL_UNLINKING'                      => 'アカウントの連携を解除しました。',

	// UCP Linking Module
	'LINKING_ACCOUNT'                           => 'アカウントの連携',
	'ACCOUNT_LINKING_EXPLAIN'                   => '連携するアカウントのログイン情報を入力してください。',
	'FIND_ACCOUNT'                              => 'アカウントを検索',
	'CURRENT_PASSWORD_EXPLAIN_LINKACCOUNTS'     => '連携を確認するため、現在のパスワードを入力してください。',
	'EMPTY_FIELDS'                              => 'ユーザー名とパスワードを入力してください。',
	'INCORRECT_LINKED_ACCOUNT_CREDENTIALS'      => '入力されたログイン情報に一致するアカウントはありません。',
	'SAME_ACCOUNT'                              => '同じアカウントを自分自身に連携することはできません。',
	'INACTIVE_ACCOUNT'                          => '連携しようとしているアカウントは無効になっているようです。',
	'BANNED_ACCOUNT'                            => '連携しようとしているアカウントはアクセス禁止になっているようです。',
	'ALREADY_LINKED'                            => 'このアカウントはすでに連携されています。',
	'MAX_LINKS_EXCEEDED'                        => '連携できるアカウント数の上限に達しました。',

	// Switching process
	'ACCOUNTS_SWITCHED'                         => 'アカウントを切り替えました。',
	'INVALID_LINKED_ACCOUNT'                    => 'このアカウントには切り替えられません。',

	// ACP Overview Module
	'ADM_LINKED_ACCOUNTS_OVERVIEW'              => '概要',
	'ADM_LINKED_ACCOUNTS_OVERVIEW_EXPLAIN'      => '利用状況の統計と、他のアカウントを連携しているユーザーの一覧を表示します。',
	'LINKED_ACCOUNTS_COUNT'                     => 'アカウントを連携しているユーザー',
	'LINKED_ACCOUNTS_COUNT_EXPLAIN'             => '少なくとも1件の連携があるアカウントの数。',
	'LINK_COUNT'                                => '連携',
	'LINK_COUNT_EXPLAIN'                        => '作成済みの連携の総数。',
	'NO_ACCOUNTS_LINKED'                        => '連携のあるアカウントはありません。',

	// ACP Management Module
	'ADM_LINKED_ACCOUNTS_MANAGEMENT'            => 'ユーザーを管理',
	'SELECT_USER'                               => 'ユーザーを選択',
	'MANAGING_USER'                             => 'ユーザー管理 :: %s',
	'ACCOUNT_LINKS'                             => '連携済みアカウント',
	'LINK_ACCOUNTS'                             => 'アカウントを連携',
	'LINK_ACCOUNTS_EXPLAIN'                     => 'このユーザーのアカウントを連携できます。',
	'SUCCESSFUL_MULTI_LINK_CREATION'            => 'アカウントを連携しました。',

	// ACP Settings Module
	'ADM_LINKED_ACCOUNTS_SETTINGS'              => '設定',
	'ADM_LINKED_ACCOUNTS_SETTINGS_EXPLAIN'      => '拡張機能の一部の動作を設定できます。',
	'CONF_AJAX'                                 => 'アカウントの切り替えに AJAX を使用',
	'CONF_AJAX_EXPLAIN'                         => '有効にすると、「情報」ページを表示せずに自動で移動します。AJAX に対応していない環境では、引き続き「情報」ページが表示されます。',
	'CONF_RETURN_TO_INDEX'                      => 'アカウントの切り替え後にフォーラムのトップへ戻る',
	'CONF_RETURN_TO_INDEX_EXPLAIN'              => '無効にすると、アカウントの切り替え後に元のページに戻ります。',
	'CONF_PRIVATE_LINKS'                        => 'アカウントの連携を非公開にする',
	'CONF_PRIVATE_LINKS_EXPLAIN'                => '「はい」を選択すると、連携済みのアカウントがあっても、切り替え権限のないユーザーには切り替えメニューが表示されません。セキュリティ上のリスクが生じる可能性があるため、無効のままにすることを推奨します。',
	'CONF_PRESERVE_ADMIN_SESSION'               => '管理者セッションを維持する',
	'CONF_PRESERVE_ADMIN_SESSION_EXPLAIN'       => '有効にすると、パスワードを再入力済みの管理者は、アカウントを切り替える際にパスワードを再入力する必要がなくなります。無効のままにすることを推奨します。',
	'CONF_PRESERVE_VIEW_ONLINE_SESSION'         => 'オンライン状態の表示設定を維持する',
	'CONF_PRESERVE_VIEW_ONLINE_SESSION_EXPLAIN' => '有効にすると、オンライン状態を非表示にしているアカウントから連携済みアカウントに切り替えても、切り替え先の設定にかかわらず非表示のままになります。',
	'CONF_MAX_LINKS'                            => '連携数の上限',
	'CONF_MAX_LINKS_EXPLAIN'                    => 'アカウントごとに許可する連携数の上限です。上限を下げても既存の連携は解除されません。0 は無制限を意味します（既定値）。',

	// Posting as
	'POSTING_AS'                                => '投稿に使用するアカウント',

));
