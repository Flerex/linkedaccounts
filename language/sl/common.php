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
	'LINKED_ACCOUNTS'                           => 'Povezani računi',
	'ADM_LINKED_ACCOUNTS'                       => 'Povezani računi',

	// UCP Management Module
	'LINKED_ACCOUNTS_MANAGEMENT'                => 'Upravljanje računov',
	'LINKED_ACCOUNTS_DESCRIPTION'               => 'Tu lahko povežete druge račune z računom, v katerega ste prijavljeni. Tako lahko preklapljate med njimi, ne da bi morali vsakič vnesti geslo.',
	'LINK_ACCOUNT'                              => 'Poveži račun',
	'ACCOUNT'                                   => 'Račun',
	'LINKED_ON'                                 => 'Datum povezave',
	'NO_LINKED_ACCOUNTS'                        => 'Ni povezanih računov.',
	'UNLINK_ACCOUNT'                            => 'Prekini povezavo z računom',
	'SUCCESSFUL_UNLINKING'                      => 'Povezava med računoma je prekinjena.',

	// UCP Linking Module
	'LINKING_ACCOUNT'                           => 'Povezovanje računov',
	'ACCOUNT_LINKING_EXPLAIN'                   => 'Vnesite podatke za prijavo v račun, ki ga želite povezati.',
	'FIND_ACCOUNT'                              => 'Poišči račun',
	'CURRENT_PASSWORD_EXPLAIN_LINKACCOUNTS'     => 'Za potrditev povezave vnesite svoje trenutno geslo.',
	'EMPTY_FIELDS'                              => 'Uporabniško ime in geslo sta obvezna.',
	'INCORRECT_LINKED_ACCOUNT_CREDENTIALS'      => 'Vneseni prijavni podatki ne ustrezajo nobenemu računu.',
	'SAME_ACCOUNT'                              => 'Računa ne morete povezati s samim seboj.',
	'INACTIVE_ACCOUNT'                          => 'Račun, ki ga želite povezati, je videti neaktiven.',
	'BANNED_ACCOUNT'                            => 'Račun, ki ga želite povezati, je videti blokiran.',
	'ALREADY_LINKED'                            => 'Ta račun je že povezan z vašim.',
	'MAX_LINKS_EXCEEDED'                        => 'Dosegli ste največje dovoljeno število povezav.',

	// Switching process
	'ACCOUNTS_SWITCHED'                         => 'Preklop računa je uspel.',
	'INVALID_LINKED_ACCOUNT'                    => 'Na ta račun ne morete preklopiti.',

	// ACP Overview Module
	'ADM_LINKED_ACCOUNTS_OVERVIEW'              => 'Pregled',
	'ADM_LINKED_ACCOUNTS_OVERVIEW_EXPLAIN'      => 'Tu najdete statistiko uporabe in seznam uporabnikov s povezanimi računi.',
	'LINKED_ACCOUNTS_COUNT'                     => 'Uporabniki s povezanimi računi',
	'LINKED_ACCOUNTS_COUNT_EXPLAIN'             => 'Število računov z vsaj eno povezavo.',
	'LINK_COUNT'                                => 'Povezave',
	'LINK_COUNT_EXPLAIN'                        => 'Skupno število ustvarjenih povezav.',
	'NO_ACCOUNTS_LINKED'                        => 'Ni računov s povezavami.',

	// ACP Management Module
	'ADM_LINKED_ACCOUNTS_MANAGEMENT'            => 'Upravljanje uporabnikov',
	'SELECT_USER'                               => 'Izberi uporabnika',
	'MANAGING_USER'                             => 'Upravljanje uporabnika :: %s',
	'ACCOUNT_LINKS'                             => 'Povezani računi',
	'LINK_ACCOUNTS'                             => 'Poveži račune',
	'LINK_ACCOUNTS_EXPLAIN'                     => 'Tu lahko ustvarite povezave za tega uporabnika.',
	'SUCCESSFUL_MULTI_LINK_CREATION'            => 'Povezave so bile ustvarjene.',

	// ACP Settings Module
	'ADM_LINKED_ACCOUNTS_SETTINGS'              => 'Nastavitve',
	'ADM_LINKED_ACCOUNTS_SETTINGS_EXPLAIN'      => 'Tu lahko prilagodite nekatere funkcije razširitve.',
	'CONF_AJAX'                                 => 'Uporabi AJAX pri preklopu med računi',
	'CONF_AJAX_EXPLAIN'                         => 'Če to možnost omogočite, boste samodejno preusmerjeni brez prikaza strani »Informacije«. Uporabniki brez podpore za AJAX bodo to stran še vedno videli.',
	'CONF_RETURN_TO_INDEX'                      => 'Ob preklopu računa se vrni na začetno stran',
	'CONF_RETURN_TO_INDEX_EXPLAIN'              => 'Če je možnost onemogočena, se po preklopu računa vrnete na isto stran.',
	'CONF_PRIVATE_LINKS'                        => 'Zasebne povezave',
	'CONF_PRIVATE_LINKS_EXPLAIN'                => 'Če izberete »Da«, bo meni za preklop skrit uporabnikom brez dovoljenja za preklop med računi, tudi če imajo povezane račune. To lahko predstavlja varnostno tveganje. Priporočamo, da možnost pustite onemogočeno.',
	'CONF_PRESERVE_ADMIN_SESSION'               => 'Ohrani skrbniško sejo',
	'CONF_PRESERVE_ADMIN_SESSION_EXPLAIN'       => 'Če je možnost omogočena, skrbniku, ki je že znova vnesel geslo, ob preklopu računa gesla ni treba vnesti še enkrat. Priporočamo, da možnost pustite onemogočeno.',
	'CONF_PRESERVE_VIEW_ONLINE_SESSION'         => 'Ohrani vidnost prisotnosti',
	'CONF_PRESERVE_VIEW_ONLINE_SESSION_EXPLAIN' => 'Če je možnost omogočena, ob preklopu s skritega računa na povezani račun ostanete skriti ne glede na nastavitev vidnosti drugega računa.',
	'CONF_MAX_LINKS'                            => 'Največje število povezav',
	'CONF_MAX_LINKS_EXPLAIN'                    => 'Največje dovoljeno število povezav na račun. Zmanjšanje števila ne odstrani obstoječih povezav. Vnesite 0 za neomejeno število povezav (privzeto).',

	// Posting as
	'POSTING_AS'                                => 'Objavi kot',

));
