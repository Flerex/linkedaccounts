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
	'LINKED_ACCOUNTS'                           => 'Prepojené účty',
	'ADM_LINKED_ACCOUNTS'                       => 'Prepojené účty',

	// UCP Management Module
	'LINKED_ACCOUNTS_MANAGEMENT'                => 'Správa účtov',
	'LINKED_ACCOUNTS_DESCRIPTION'               => 'Tu môžete prepojiť ďalšie účty s účtom, do ktorého ste prihlásení. Potom môžete medzi nimi prepínať bez zadávania hesla pri každom prepnutí.',
	'LINK_ACCOUNT'                              => 'Prepojiť účet',
	'ACCOUNT'                                   => 'Účet',
	'LINKED_ON'                                 => 'Dátum prepojenia',
	'NO_LINKED_ACCOUNTS'                        => 'Nie sú tu žiadne prepojené účty.',
	'UNLINK_ACCOUNT'                            => 'Zrušiť prepojenie účtu',
	'SUCCESSFUL_UNLINKING'                      => 'Prepojenie účtov bolo zrušené.',

	// UCP Linking Module
	'LINKING_ACCOUNT'                           => 'Prepájanie účtov',
	'ACCOUNT_LINKING_EXPLAIN'                   => 'Zadajte prihlasovacie údaje účtu, ktorý chcete prepojiť.',
	'FIND_ACCOUNT'                              => 'Nájsť účet',
	'CURRENT_PASSWORD_EXPLAIN_LINKACCOUNTS'     => 'Zadajte aktuálne heslo na potvrdenie prepojenia.',
	'EMPTY_FIELDS'                              => 'Používateľské meno a heslo sú povinné.',
	'INCORRECT_LINKED_ACCOUNT_CREDENTIALS'      => 'Zadané prihlasovacie údaje nezodpovedajú žiadnemu účtu.',
	'SAME_ACCOUNT'                              => 'Účet nemôžete prepojiť so sebou samým.',
	'INACTIVE_ACCOUNT'                          => 'Účet, ktorý chcete prepojiť, zrejme nie je aktívny.',
	'BANNED_ACCOUNT'                            => 'Účet, ktorý chcete prepojiť, je zrejme zablokovaný.',
	'ALREADY_LINKED'                            => 'Tento účet je už prepojený s vaším účtom.',
	'MAX_LINKS_EXCEEDED'                        => 'Dosiahli ste najvyšší povolený počet prepojení.',

	// Switching process
	'ACCOUNTS_SWITCHED'                         => 'Prepnutie účtu prebehlo úspešne.',
	'INVALID_LINKED_ACCOUNT'                    => 'Na tento účet nemôžete prepnúť.',

	// ACP Overview Module
	'ADM_LINKED_ACCOUNTS_OVERVIEW'              => 'Prehľad',
	'ADM_LINKED_ACCOUNTS_OVERVIEW_EXPLAIN'      => 'Tu nájdete štatistiky používania a zoznam používateľov s prepojenými účtami.',
	'LINKED_ACCOUNTS_COUNT'                     => 'Používatelia s prepojenými účtami',
	'LINKED_ACCOUNTS_COUNT_EXPLAIN'             => 'Počet účtov s aspoň jedným prepojením.',
	'LINK_COUNT'                                => 'Prepojenia',
	'LINK_COUNT_EXPLAIN'                        => 'Celkový počet vytvorených prepojení.',
	'NO_ACCOUNTS_LINKED'                        => 'Nie sú tu žiadne účty s prepojeniami.',

	// ACP Management Module
	'ADM_LINKED_ACCOUNTS_MANAGEMENT'            => 'Spravovať používateľov',
	'SELECT_USER'                               => 'Vybrať používateľa',
	'MANAGING_USER'                             => 'Správa používateľa :: %s',
	'ACCOUNT_LINKS'                             => 'Prepojené účty',
	'LINK_ACCOUNTS'                             => 'Prepojiť účty',
	'LINK_ACCOUNTS_EXPLAIN'                     => 'Tu môžete vytvoriť prepojenia pre tohto používateľa.',
	'SUCCESSFUL_MULTI_LINK_CREATION'            => 'Prepojenia boli vytvorené.',

	// ACP Settings Module
	'ADM_LINKED_ACCOUNTS_SETTINGS'              => 'Nastavenia',
	'ADM_LINKED_ACCOUNTS_SETTINGS_EXPLAIN'      => 'Tu môžete prispôsobiť niektoré funkcie rozšírenia.',
	'CONF_AJAX'                                 => 'Pri prepínaní účtov použiť AJAX',
	'CONF_AJAX_EXPLAIN'                         => 'Po zapnutí tejto možnosti budete automaticky presmerovaní bez zobrazenia stránky „Informácie“. Používateľom bez podpory AJAX sa táto stránka bude naďalej zobrazovať.',
	'CONF_RETURN_TO_INDEX'                      => 'Po prepnutí účtu sa vrátiť na úvodnú stránku',
	'CONF_RETURN_TO_INDEX_EXPLAIN'              => 'Keď je táto možnosť vypnutá, po prepnutí účtu sa vrátite na rovnakú stránku.',
	'CONF_PRIVATE_LINKS'                        => 'Súkromné prepojenia',
	'CONF_PRIVATE_LINKS_EXPLAIN'                => 'Ak vyberiete „Áno“, ponuka na prepínanie účtov sa skryje používateľom bez príslušného oprávnenia, aj keď majú prepojené účty. Môže to predstavovať bezpečnostné riziko. Odporúča sa nechať túto možnosť vypnutú.',
	'CONF_PRESERVE_ADMIN_SESSION'               => 'Zachovať reláciu správcu',
	'CONF_PRESERVE_ADMIN_SESSION_EXPLAIN'       => 'Ak je táto možnosť zapnutá, správca, ktorý už znova zadal heslo, ho pri prepnutí účtu nemusí zadávať ešte raz. Odporúča sa nechať túto možnosť vypnutú.',
	'CONF_PRESERVE_VIEW_ONLINE_SESSION'         => 'Zachovať viditeľnosť stavu pripojenia',
	'CONF_PRESERVE_VIEW_ONLINE_SESSION_EXPLAIN' => 'Ak je táto možnosť zapnutá, po prepnutí zo skrytého účtu na prepojený účet zostane váš stav pripojenia skrytý bez ohľadu na nastavenie druhého účtu.',
	'CONF_MAX_LINKS'                            => 'Najvyšší počet prepojení',
	'CONF_MAX_LINKS_EXPLAIN'                    => 'Najvyšší povolený počet prepojení na jeden účet. Znížením hodnoty sa existujúce prepojenia nezrušia. Použite 0 pre neobmedzený počet prepojení (predvolené).',

	// Posting as
	'POSTING_AS'                                => 'Prispievať ako',

));
