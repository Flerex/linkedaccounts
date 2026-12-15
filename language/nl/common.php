<?php
/**
 *
 * Linked Accounts extension for phpBB 3.2
 *
 * @copyright (c) 2018 Flerex
 * @author        Nederlandse vertaling @ Solidjeuh <https://www.muziekpromo.net>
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
	'LINKED_ACCOUNTS'                           => 'Gekoppelde accounts',
	'ADM_LINKED_ACCOUNTS'                       => 'Gekoppelde accounts',

	// UCP Management Module
	'LINKED_ACCOUNTS_MANAGEMENT'                => 'Account beheer',
	'LINKED_ACCOUNTS_DESCRIPTION'               => 'Hier kun je andere accounts koppelen aan het account waarmee je bent aangemeld. Daarna kun je van account wisselen zonder telkens je wachtwoord in te voeren.',
	'LINK_ACCOUNT'                              => 'Koppel account',
	'ACCOUNT'                                   => 'Account',
	'LINKED_ON'                                 => 'Gekoppeld op',
	'NO_LINKED_ACCOUNTS'                        => 'Er zijn geen gekoppelde accounts.',
	'UNLINK_ACCOUNT'                            => 'Ontkoppel accounts',
	'SUCCESSFUL_UNLINKING'                      => 'Accounts succesvol ontkoppelt.',

	// UCP Linking Module
	'LINKING_ACCOUNT'                           => 'Account koppelen',
	'ACCOUNT_LINKING_EXPLAIN'                   => 'Voer de inloggegevens in van het account dat je wilt koppelen.',
	'FIND_ACCOUNT'                              => 'Zoek account',
	'CURRENT_PASSWORD_EXPLAIN_LINKACCOUNTS'     => 'Voer je huidige wachtwoord in om de koppeling te bevestigen.',
	'EMPTY_FIELDS'                              => 'Gebruikersnaam en wachtwoord mogen niet leeg zijn.',
	'INCORRECT_LINKED_ACCOUNT_CREDENTIALS'      => 'De opgegeven inloggegevens komen niet overeen met een account.',
	'SAME_ACCOUNT'                              => 'Je kunt een account niet aan zichzelf koppelen.',
	'INACTIVE_ACCOUNT'                          => 'Het account dat je wilt koppelen, lijkt inactief te zijn.',
	'BANNED_ACCOUNT'                            => 'Het account dat je wilt koppelen, lijkt geblokkeerd te zijn.',
	'ALREADY_LINKED'                            => 'Dit account is al aan jouw account gekoppeld.',
	'MAX_LINKS_EXCEEDED'                        => 'Het maximale aantal toegestane koppelingen is bereikt.',

	// Switching process
	'ACCOUNTS_SWITCHED'                         => 'Accounts werden succesvol overgeschakeld.',
	'INVALID_LINKED_ACCOUNT'                    => 'Je kunt niet naar dit account wisselen.',

	// ACP Overview Module
	'ADM_LINKED_ACCOUNTS_OVERVIEW'              => 'Overzicht',
	'ADM_LINKED_ACCOUNTS_OVERVIEW_EXPLAIN'      => 'Hier vind je gebruiksstatistieken en een lijst met gebruikers met gekoppelde accounts.',
	'LINKED_ACCOUNTS_COUNT'                     => 'Gebruikers met koppelingen',
	'LINKED_ACCOUNTS_COUNT_EXPLAIN'             => 'Aantal accounts met ten minste één koppeling.',
	'LINK_COUNT'                                => 'Koppelingen',
	'LINK_COUNT_EXPLAIN'                        => 'Totaal aantal gemaakte koppelingen.',
	'NO_ACCOUNTS_LINKED'                        => 'Er zijn geen accounts met koppelingen.',

	// ACP Management Module
	'ADM_LINKED_ACCOUNTS_MANAGEMENT'            => 'Beheer gebruikers',
	'SELECT_USER'                               => 'Selecteer gebruiker',
	'MANAGING_USER'                             => 'Gebruikers beheer :: %s',
	'ACCOUNT_LINKS'                             => 'Gekoppelde accounts',
	'LINK_ACCOUNTS'                             => 'Gekoppelde accounts',
	'LINK_ACCOUNTS_EXPLAIN'                     => 'Hier kun je koppelingen voor deze gebruiker maken.',
	'SUCCESSFUL_MULTI_LINK_CREATION'            => 'Links met succes aangemaakt.',

	// ACP Settings Module
	'ADM_LINKED_ACCOUNTS_SETTINGS'              => 'Instellingen',
	'ADM_LINKED_ACCOUNTS_SETTINGS_EXPLAIN'      => 'Hier kun je enkele functies van de extensie aanpassen.',
	'CONF_AJAX'                                 => 'Gebruik AJAX bij het wisselen tussen accounts',
	'CONF_AJAX_EXPLAIN'                         => 'Als je deze optie inschakelt, word je automatisch doorgestuurd zonder de pagina ‘Informatie’ te zien. Gebruikers zonder AJAX-ondersteuning zien die pagina nog steeds.',
	'CONF_RETURN_TO_INDEX'                      => 'Keer terug naar index bij het wisselen tussen accounts',
	'CONF_RETURN_TO_INDEX_EXPLAIN'              => 'Als deze optie uitstaat, keer je na het wisselen van account terug naar dezelfde pagina.',
	'CONF_PRIVATE_LINKS'                        => 'Privékoppelingen',
	'CONF_PRIVATE_LINKS_EXPLAIN'                => 'Kies ‘Ja’ om het menu voor het wisselen van account te verbergen voor gebruikers die niet mogen wisselen, ook als zij gekoppelde accounts hebben. Dit kan een beveiligingsrisico vormen. Het wordt aanbevolen deze optie uit te laten.',
	'CONF_PRESERVE_ADMIN_SESSION'               => 'Beheersessie behouden',
	'CONF_PRESERVE_ADMIN_SESSION_EXPLAIN'       => 'Als deze instelling aanstaat, hoeven beheerders die hun wachtwoord al opnieuw hebben ingevoerd dat niet nogmaals te doen bij het wisselen van account. Het wordt aanbevolen deze instelling uit te laten.',
	'CONF_PRESERVE_VIEW_ONLINE_SESSION'         => 'Zichtbaarheid van onlinestatus behouden',
	'CONF_PRESERVE_VIEW_ONLINE_SESSION_EXPLAIN' => 'Als deze instelling aanstaat, blijft je onlinestatus verborgen wanneer je van een verborgen account naar een gekoppeld account wisselt, ongeacht de instelling van dat account.',
	'CONF_MAX_LINKS'                            => 'Maximaal aantal koppelingen',
	'CONF_MAX_LINKS_EXPLAIN'                    => 'Maximaal aantal toegestane koppelingen per account. Een lager aantal verwijdert geen bestaande koppelingen. Gebruik 0 voor onbeperkte koppelingen (standaard).',

	// Posting as
	'POSTING_AS'                                => 'Posten als',

));
