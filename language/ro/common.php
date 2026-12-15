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
	'LINKED_ACCOUNTS'                           => 'Conturi asociate',
	'ADM_LINKED_ACCOUNTS'                       => 'Conturi asociate',

	// UCP Management Module
	'LINKED_ACCOUNTS_MANAGEMENT'                => 'Gestionarea conturilor',
	'LINKED_ACCOUNTS_DESCRIPTION'               => 'Aici poți asocia alte conturi cu cel în care ești autentificat. Astfel, poți comuta între conturi fără să introduci parola de fiecare dată.',
	'LINK_ACCOUNT'                              => 'Asociază un cont',
	'ACCOUNT'                                   => 'Cont',
	'LINKED_ON'                                 => 'Data asocierii',
	'NO_LINKED_ACCOUNTS'                        => 'Nu există conturi asociate.',
	'UNLINK_ACCOUNT'                            => 'Dezasociază contul',
	'SUCCESSFUL_UNLINKING'                      => 'Conturile au fost dezasociate.',

	// UCP Linking Module
	'LINKING_ACCOUNT'                           => 'Asocierea conturilor',
	'ACCOUNT_LINKING_EXPLAIN'                   => 'Introdu datele de autentificare pentru contul pe care vrei să îl asociezi.',
	'FIND_ACCOUNT'                              => 'Caută un cont',
	'CURRENT_PASSWORD_EXPLAIN_LINKACCOUNTS'     => 'Introdu parola curentă pentru a confirma asocierea.',
	'EMPTY_FIELDS'                              => 'Numele de utilizator și parola sunt obligatorii.',
	'INCORRECT_LINKED_ACCOUNT_CREDENTIALS'      => 'Datele de autentificare nu corespund niciunui cont.',
	'SAME_ACCOUNT'                              => 'Nu poți asocia un cont cu el însuși.',
	'INACTIVE_ACCOUNT'                          => 'Contul pe care vrei să îl asociezi pare inactiv.',
	'BANNED_ACCOUNT'                            => 'Contul pe care vrei să îl asociezi pare banat.',
	'ALREADY_LINKED'                            => 'Acest cont este deja asociat contului tău.',
	'MAX_LINKS_EXCEEDED'                        => 'Ai atins numărul maxim de asocieri permise.',

	// Switching process
	'ACCOUNTS_SWITCHED'                         => 'Contul a fost schimbat.',
	'INVALID_LINKED_ACCOUNT'                    => 'Nu poți trece la acest cont.',

	// ACP Overview Module
	'ADM_LINKED_ACCOUNTS_OVERVIEW'              => 'Prezentare generală',
	'ADM_LINKED_ACCOUNTS_OVERVIEW_EXPLAIN'      => 'Aici găsești statistici de utilizare și lista utilizatorilor cu alte conturi asociate.',
	'LINKED_ACCOUNTS_COUNT'                     => 'Utilizatori cu conturi asociate',
	'LINKED_ACCOUNTS_COUNT_EXPLAIN'             => 'Numărul de conturi cu cel puțin o asociere.',
	'LINK_COUNT'                                => 'Asocieri',
	'LINK_COUNT_EXPLAIN'                        => 'Numărul total de asocieri create.',
	'NO_ACCOUNTS_LINKED'                        => 'Nu există conturi cu asocieri.',

	// ACP Management Module
	'ADM_LINKED_ACCOUNTS_MANAGEMENT'            => 'Gestionează utilizatorii',
	'SELECT_USER'                               => 'Selectează un utilizator',
	'MANAGING_USER'                             => 'Gestionare utilizator :: %s',
	'ACCOUNT_LINKS'                             => 'Conturi asociate',
	'LINK_ACCOUNTS'                             => 'Asociază conturi',
	'LINK_ACCOUNTS_EXPLAIN'                     => 'Aici poți crea asocieri pentru acest utilizator.',
	'SUCCESSFUL_MULTI_LINK_CREATION'            => 'Asocierile au fost create.',

	// ACP Settings Module
	'ADM_LINKED_ACCOUNTS_SETTINGS'              => 'Setări',
	'ADM_LINKED_ACCOUNTS_SETTINGS_EXPLAIN'      => 'Aici poți personaliza unele funcții ale extensiei.',
	'CONF_AJAX'                                 => 'Folosește AJAX la schimbarea contului',
	'CONF_AJAX_EXPLAIN'                         => 'Dacă activezi această opțiune, vei fi redirecționat automat fără a trece prin pagina „Informații”. Utilizatorii fără suport AJAX vor trece în continuare prin acea pagină.',
	'CONF_RETURN_TO_INDEX'                      => 'Revino la index la schimbarea contului',
	'CONF_RETURN_TO_INDEX_EXPLAIN'              => 'Când opțiunea este dezactivată, după schimbarea contului revii la aceeași pagină.',
	'CONF_PRIVATE_LINKS'                        => 'Asocieri private',
	'CONF_PRIVATE_LINKS_EXPLAIN'                => 'Dacă selectezi „Da”, meniul de schimbare a contului va fi ascuns utilizatorilor care nu au permisiunea de a schimba contul, chiar dacă au conturi asociate. Acest lucru poate prezenta un risc de securitate. Se recomandă să lași opțiunea dezactivată.',
	'CONF_PRESERVE_ADMIN_SESSION'               => 'Păstrează sesiunea de administrare',
	'CONF_PRESERVE_ADMIN_SESSION_EXPLAIN'       => 'Când opțiunea este activată, administratorilor care și-au reintrodus deja parola nu li se va mai cere parola la schimbarea contului. Se recomandă să lași opțiunea dezactivată.',
	'CONF_PRESERVE_VIEW_ONLINE_SESSION'         => 'Păstrează vizibilitatea stării online',
	'CONF_PRESERVE_VIEW_ONLINE_SESSION_EXPLAIN' => 'Când opțiunea este activată, la trecerea de la un cont ascuns la un cont asociat starea online rămâne ascunsă, indiferent de setarea contului de destinație.',
	'CONF_MAX_LINKS'                            => 'Număr maxim de asocieri',
	'CONF_MAX_LINKS_EXPLAIN'                    => 'Numărul maxim de asocieri permis pentru fiecare cont. Reducerea valorii nu șterge asocierile existente. Introdu 0 pentru asocieri nelimitate (valoarea implicită).',

	// Posting as
	'POSTING_AS'                                => 'Publică de pe contul',

));
