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
	'LINKED_ACCOUNTS'                           => 'Seotud kontod',
	'ADM_LINKED_ACCOUNTS'                       => 'Seotud kontod',

	// UCP Management Module
	'LINKED_ACCOUNTS_MANAGEMENT'                => 'Kontode haldus',
	'LINKED_ACCOUNTS_DESCRIPTION'               => 'Siin saad siduda teisi kontosid kontoga, millega oled sisse logitud. Nii saad kontot vahetada iga kord parooli sisestamata.',
	'LINK_ACCOUNT'                              => 'Seo konto',
	'ACCOUNT'                                   => 'Konto',
	'LINKED_ON'                                 => 'Seotud kuupäeval',
	'NO_LINKED_ACCOUNTS'                        => 'Seotud kontosid pole.',
	'UNLINK_ACCOUNT'                            => 'Eemalda konto seos',
	'SUCCESSFUL_UNLINKING'                      => 'Kontode seos eemaldati.',

	// UCP Linking Module
	'LINKING_ACCOUNT'                           => 'Kontode sidumine',
	'ACCOUNT_LINKING_EXPLAIN'                   => 'Sisesta selle konto sisselogimisandmed, mida soovid siduda.',
	'FIND_ACCOUNT'                              => 'Leia konto',
	'CURRENT_PASSWORD_EXPLAIN_LINKACCOUNTS'     => 'Seose kinnitamiseks sisesta oma praegune parool.',
	'EMPTY_FIELDS'                              => 'Kasutajanimi ja parool on kohustuslikud.',
	'INCORRECT_LINKED_ACCOUNT_CREDENTIALS'      => 'Sisestatud sisselogimisandmed ei vasta ühelegi kontole.',
	'SAME_ACCOUNT'                              => 'Kontot ei saa iseendaga siduda.',
	'INACTIVE_ACCOUNT'                          => 'Konto, mida soovid siduda, on ilmselt passiivne.',
	'BANNED_ACCOUNT'                            => 'Konto, mida soovid siduda, on ilmselt blokeeritud.',
	'ALREADY_LINKED'                            => 'See konto on juba sinu kontoga seotud.',
	'MAX_LINKS_EXCEEDED'                        => 'Oled jõudnud lubatud seoste ülempiirini.',

	// Switching process
	'ACCOUNTS_SWITCHED'                         => 'Konto vahetati.',
	'INVALID_LINKED_ACCOUNT'                    => 'Sellele kontole ei saa üle minna.',

	// ACP Overview Module
	'ADM_LINKED_ACCOUNTS_OVERVIEW'              => 'Ülevaade',
	'ADM_LINKED_ACCOUNTS_OVERVIEW_EXPLAIN'      => 'Siit leiad kasutusstatistika ja nimekirja kasutajatest, kellel on seotud kontosid.',
	'LINKED_ACCOUNTS_COUNT'                     => 'Seotud kontodega kasutajad',
	'LINKED_ACCOUNTS_COUNT_EXPLAIN'             => 'Vähemalt ühe seosega kontode arv.',
	'LINK_COUNT'                                => 'Seosed',
	'LINK_COUNT_EXPLAIN'                        => 'Loodud seoste koguarv.',
	'NO_ACCOUNTS_LINKED'                        => 'Ühelgi kontol pole seoseid.',

	// ACP Management Module
	'ADM_LINKED_ACCOUNTS_MANAGEMENT'            => 'Halda kasutajaid',
	'SELECT_USER'                               => 'Vali kasutaja',
	'MANAGING_USER'                             => 'Kasutaja haldus :: %s',
	'ACCOUNT_LINKS'                             => 'Seotud kontod',
	'LINK_ACCOUNTS'                             => 'Seo kontod',
	'LINK_ACCOUNTS_EXPLAIN'                     => 'Siin saad sellele kasutajale kontode seoseid luua.',
	'SUCCESSFUL_MULTI_LINK_CREATION'            => 'Seosed loodi.',

	// ACP Settings Module
	'ADM_LINKED_ACCOUNTS_SETTINGS'              => 'Seaded',
	'ADM_LINKED_ACCOUNTS_SETTINGS_EXPLAIN'      => 'Siin saad kohandada laienduse funktsioone.',
	'CONF_AJAX'                                 => 'Kasuta konto vahetamisel AJAXit',
	'CONF_AJAX_EXPLAIN'                         => 'Kui lülitad selle valiku sisse, suunatakse sind automaatselt edasi teabelehte kuvamata. Kui kasutaja brauser ei toeta AJAXit, kuvatakse talle endiselt teabeleht.',
	'CONF_RETURN_TO_INDEX'                      => 'Naase konto vahetamisel avalehele',
	'CONF_RETURN_TO_INDEX_EXPLAIN'              => 'Kui valik on välja lülitatud, naased konto vahetamise järel samale lehele.',
	'CONF_PRIVATE_LINKS'                        => 'Privaatsed kontoseosed',
	'CONF_PRIVATE_LINKS_EXPLAIN'                => 'Valik „Jah” peidab konto vahetamise menüü neile, kellel pole konto vahetamise õigust, isegi kui neil on seotud kontosid. See võib tekitada turvariski. Soovitatav on jätta valik välja lülitatuks.',
	'CONF_PRESERVE_ADMIN_SESSION'               => 'Säilita haldusseanss',
	'CONF_PRESERVE_ADMIN_SESSION_EXPLAIN'       => 'Kui valik on sisse lülitatud, ei pea parooli juba uuesti sisestanud administraator konto vahetamisel parooli kordama. Soovitatav on jätta valik välja lülitatuks.',
	'CONF_PRESERVE_VIEW_ONLINE_SESSION'         => 'Säilita võrgusoleku nähtavus',
	'CONF_PRESERVE_VIEW_ONLINE_SESSION_EXPLAIN' => 'Kui valik on sisse lülitatud, jääd varjatud kontolt seotud kontole liikudes varjatuks, olenemata uue konto nähtavusseadest.',
	'CONF_MAX_LINKS'                            => 'Seoste ülempiir',
	'CONF_MAX_LINKS_EXPLAIN'                    => 'Ühe konto lubatud seoste ülempiir. Arvu vähendamine ei eemalda olemasolevaid seoseid. Piiramatu arvu lubamiseks kasuta väärtust 0 (vaikeseade).',

	// Posting as
	'POSTING_AS'                                => 'Postita konto alt',

));
