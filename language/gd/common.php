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
	'LINKED_ACCOUNTS'                           => 'Cunntasan ceangailte',
	'ADM_LINKED_ACCOUNTS'                       => 'Cunntasan ceangailte',

	// UCP Management Module
	'LINKED_ACCOUNTS_MANAGEMENT'                => 'Stiùireadh nan cunntasan',
	'LINKED_ACCOUNTS_DESCRIPTION'               => 'An seo faodaidh tu cunntasan eile a cheangal ris a’ chunntas far a bheil thu air logadh a-steach. An dèidh sin, faodaidh tu leum eadar na cunntasan gun am facal-faire agad a chur a-steach gach turas.',
	'LINK_ACCOUNT'                              => 'Ceangail cunntas',
	'ACCOUNT'                                   => 'Cunntas',
	'LINKED_ON'                                 => 'Ceangailte air',
	'NO_LINKED_ACCOUNTS'                        => 'Chan eil cunntas ceangailte ann.',
	'UNLINK_ACCOUNT'                            => 'Thoir air falbh ceangal a’ chunntais',
	'SUCCESSFUL_UNLINKING'                      => 'Chaidh an ceangal eadar na cunntasan a thoirt air falbh.',

	// UCP Linking Module
	'LINKING_ACCOUNT'                           => 'Ceangal chunntasan',
	'ACCOUNT_LINKING_EXPLAIN'                   => 'Cuir a-steach fiosrachadh logaidh a-steach a’ chunntais a tha thu airson ceangal ris.',
	'FIND_ACCOUNT'                              => 'Lorg cunntas',
	'CURRENT_PASSWORD_EXPLAIN_LINKACCOUNTS'     => 'Cuir a-steach am facal-faire làithreach agad gus an ceangal a dhearbhadh.',
	'EMPTY_FIELDS'                              => 'Feumaidh tu ainm-cleachdaiche is facal-faire a chur a-steach.',
	'INCORRECT_LINKED_ACCOUNT_CREDENTIALS'      => 'Chan eil am fiosrachadh logaidh a-steach a’ freagairt ri cunntas sam bith.',
	'SAME_ACCOUNT'                              => 'Chan urrainn dhut cunntas a cheangal ris fhèin.',
	'INACTIVE_ACCOUNT'                          => 'Tha coltas nach eil an cunntas a tha thu airson ceangal ris gnìomhach.',
	'BANNED_ACCOUNT'                            => 'Tha coltas gun deach an cunntas a tha thu airson ceangal ris a thoirmeasg.',
	'ALREADY_LINKED'                            => 'Tha an cunntas seo ceangailte ris a’ chunntas agad mu thràth.',
	'MAX_LINKS_EXCEEDED'                        => 'Ràinig thu an àireamh as motha de cheanglaichean a tha ceadaichte.',

	// Switching process
	'ACCOUNTS_SWITCHED'                         => 'Chaidh an cunntas atharrachadh.',
	'INVALID_LINKED_ACCOUNT'                    => 'Chan urrainn dhut leum dhan chunntas seo.',

	// ACP Overview Module
	'ADM_LINKED_ACCOUNTS_OVERVIEW'              => 'Sealladh farsaing',
	'ADM_LINKED_ACCOUNTS_OVERVIEW_EXPLAIN'      => 'An seo chì thu staitistig cleachdaidh is liosta nan cleachdaichean aig a bheil cunntasan ceangailte.',
	'LINKED_ACCOUNTS_COUNT'                     => 'Cleachdaichean le cunntasan ceangailte',
	'LINKED_ACCOUNTS_COUNT_EXPLAIN'             => 'An àireamh de chunntasan aig a bheil co-dhiù aon cheangal.',
	'LINK_COUNT'                                => 'Ceanglaichean',
	'LINK_COUNT_EXPLAIN'                        => 'Àireamh iomlan nan ceanglaichean a chaidh a chruthachadh.',
	'NO_ACCOUNTS_LINKED'                        => 'Chan eil cunntas le ceangal ann.',

	// ACP Management Module
	'ADM_LINKED_ACCOUNTS_MANAGEMENT'            => 'Stiùirich cleachdaichean',
	'SELECT_USER'                               => 'Tagh cleachdaiche',
	'MANAGING_USER'                             => 'Stiùireadh a’ chleachdaiche :: %s',
	'ACCOUNT_LINKS'                             => 'Cunntasan ceangailte',
	'LINK_ACCOUNTS'                             => 'Ceangail cunntasan',
	'LINK_ACCOUNTS_EXPLAIN'                     => 'An seo faodaidh tu ceanglaichean a chruthachadh airson a’ chleachdaiche seo.',
	'SUCCESSFUL_MULTI_LINK_CREATION'            => 'Chaidh na ceanglaichean a chruthachadh.',

	// ACP Settings Module
	'ADM_LINKED_ACCOUNTS_SETTINGS'              => 'Roghainnean',
	'ADM_LINKED_ACCOUNTS_SETTINGS_EXPLAIN'      => 'An seo faodaidh tu cuid de dh’fheartan an leudachain a chur air dòigh.',
	'CONF_AJAX'                                 => 'Cleachd AJAX nuair a leumas tu eadar cunntasan',
	'CONF_AJAX_EXPLAIN'                         => 'Ma chuireas tu seo an comas, thèid do chur air adhart gu fèin-obrachail gun an duilleag «Fiosrachadh» fhaicinn. Chì cleachdaichean aig nach eil taic ri AJAX an duilleag sin fhathast.',
	'CONF_RETURN_TO_INDEX'                      => 'Till gu duilleag-dachaigh a’ bhùird nuair a leumas tu eadar cunntasan',
	'CONF_RETURN_TO_INDEX_EXPLAIN'              => 'Ma tha an roghainn seo à comas, tillidh tu dhan aon duilleag an dèidh dhut leum gu cunntas eile.',
	'CONF_PRIVATE_LINKS'                        => 'Ceanglaichean prìobhaideach',
	'CONF_PRIVATE_LINKS_EXPLAIN'                => 'Ma thaghas tu «Tha», thèid clàr-taice leum eadar cunntasan fhalach air cleachdaichean aig nach eil cead leum eadar cunntasan, fiù ’s ma tha cunntasan ceangailte aca. Dh’fhaodadh seo cunnart tèarainteachd adhbharachadh. Thathar a’ moladh an roghainn fhàgail à comas.',
	'CONF_PRESERVE_ADMIN_SESSION'               => 'Glèidh seisean an rianaire',
	'CONF_PRESERVE_ADMIN_SESSION_EXPLAIN'       => 'Ma tha an roghainn seo an comas, cha bhi aig rianaire a chuir a-steach am facal-faire a-rithist mar-thà ri chur a-steach turas eile nuair a leumas iad gu cunntas eile. Thathar a’ moladh an roghainn fhàgail à comas.',
	'CONF_PRESERVE_VIEW_ONLINE_SESSION'         => 'Glèidh faicsinneachd na staid air loidhne',
	'CONF_PRESERVE_VIEW_ONLINE_SESSION_EXPLAIN' => 'Ma tha an roghainn seo an comas, bidh thu fhathast falaichte nuair a leumas tu bho chunntas falaichte gu cunntas ceangailte, ge bith dè an roghainn faicsinneachd aig a’ chunntas sin.',
	'CONF_MAX_LINKS'                            => 'An àireamh as motha de cheanglaichean',
	'CONF_MAX_LINKS_EXPLAIN'                    => 'An àireamh as motha de cheanglaichean a tha ceadaichte airson gach cunntas. Cha tèid ceangal a tha ann mu thràth a thoirt air falbh ma lùghdaicheas tu an àireamh seo. Cleachd 0 airson ceanglaichean gun chrìoch (an roghainn bhunaiteach).',

	// Posting as
	'POSTING_AS'                                => 'Post mar',

));
