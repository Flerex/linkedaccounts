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
	'LINKED_ACCOUNTS'                           => 'Forbundne konti',
	'ADM_LINKED_ACCOUNTS'                       => 'Forbundne konti',

	// UCP Management Module
	'LINKED_ACCOUNTS_MANAGEMENT'                => 'Kontoadministration',
	'LINKED_ACCOUNTS_DESCRIPTION'               => 'Her kan du forbinde andre konti med den konto, du er logget ind på. Så kan du skifte konto uden at indtaste din adgangskode hver gang.',
	'LINK_ACCOUNT'                              => 'Forbind konto',
	'ACCOUNT'                                   => 'Konto',
	'LINKED_ON'                                 => 'Forbundet den',
	'NO_LINKED_ACCOUNTS'                        => 'Der er ingen forbundne konti.',
	'UNLINK_ACCOUNT'                            => 'Fjern kontoforbindelse',
	'SUCCESSFUL_UNLINKING'                      => 'Forbindelsen mellem kontiene er fjernet.',

	// UCP Linking Module
	'LINKING_ACCOUNT'                           => 'Forbind konti',
	'ACCOUNT_LINKING_EXPLAIN'                   => 'Indtast loginoplysningerne for den konto, du vil forbinde.',
	'FIND_ACCOUNT'                              => 'Find konto',
	'CURRENT_PASSWORD_EXPLAIN_LINKACCOUNTS'     => 'Indtast din nuværende adgangskode for at bekræfte forbindelsen.',
	'EMPTY_FIELDS'                              => 'Brugernavn og adgangskode skal udfyldes.',
	'INCORRECT_LINKED_ACCOUNT_CREDENTIALS'      => 'De indtastede loginoplysninger passer ikke til nogen konto.',
	'SAME_ACCOUNT'                              => 'Du kan ikke forbinde en konto med sig selv.',
	'INACTIVE_ACCOUNT'                          => 'Den konto, du vil forbinde, ser ud til at være inaktiv.',
	'BANNED_ACCOUNT'                            => 'Den konto, du vil forbinde, ser ud til at være udelukket.',
	'ALREADY_LINKED'                            => 'Denne konto er allerede forbundet med din konto.',
	'MAX_LINKS_EXCEEDED'                        => 'Du har nået det maksimale antal forbindelser.',

	// Switching process
	'ACCOUNTS_SWITCHED'                         => 'Du har skiftet konto.',
	'INVALID_LINKED_ACCOUNT'                    => 'Du kan ikke skifte til denne konto.',

	// ACP Overview Module
	'ADM_LINKED_ACCOUNTS_OVERVIEW'              => 'Oversigt',
	'ADM_LINKED_ACCOUNTS_OVERVIEW_EXPLAIN'      => 'Her finder du brugsstatistik og en liste over brugere med forbundne konti.',
	'LINKED_ACCOUNTS_COUNT'                     => 'Brugere med forbundne konti',
	'LINKED_ACCOUNTS_COUNT_EXPLAIN'             => 'Antal konti med mindst én forbindelse.',
	'LINK_COUNT'                                => 'Forbindelser',
	'LINK_COUNT_EXPLAIN'                        => 'Samlet antal oprettede forbindelser.',
	'NO_ACCOUNTS_LINKED'                        => 'Ingen konti har forbindelser.',

	// ACP Management Module
	'ADM_LINKED_ACCOUNTS_MANAGEMENT'            => 'Administrer brugere',
	'SELECT_USER'                               => 'Vælg bruger',
	'MANAGING_USER'                             => 'Brugeradministration :: %s',
	'ACCOUNT_LINKS'                             => 'Forbundne konti',
	'LINK_ACCOUNTS'                             => 'Forbind konti',
	'LINK_ACCOUNTS_EXPLAIN'                     => 'Her kan du oprette forbindelser for denne bruger.',
	'SUCCESSFUL_MULTI_LINK_CREATION'            => 'Forbindelserne er oprettet.',

	// ACP Settings Module
	'ADM_LINKED_ACCOUNTS_SETTINGS'              => 'Indstillinger',
	'ADM_LINKED_ACCOUNTS_SETTINGS_EXPLAIN'      => 'Her kan du tilpasse nogle af udvidelsens funktioner.',
	'CONF_AJAX'                                 => 'Brug AJAX ved kontoskift',
	'CONF_AJAX_EXPLAIN'                         => 'Når indstillingen er slået til, bliver du automatisk sendt videre uden at se siden »Information«. Brugere uden AJAX-understøttelse vil stadig se siden.',
	'CONF_RETURN_TO_INDEX'                      => 'Gå tilbage til indekset ved kontoskift',
	'CONF_RETURN_TO_INDEX_EXPLAIN'              => 'Når indstillingen er slået fra, vender du tilbage til samme side efter et kontoskift.',
	'CONF_PRIVATE_LINKS'                        => 'Private kontoforbindelser',
	'CONF_PRIVATE_LINKS_EXPLAIN'                => 'Vælg »Ja« for at skjule menuen til kontoskift for brugere uden tilladelse til at skifte konto, selv hvis de har forbundne konti. Det kan udgøre en sikkerhedsrisiko. Det anbefales at lade indstillingen være slået fra.',
	'CONF_PRESERVE_ADMIN_SESSION'               => 'Behold administrationssessionen',
	'CONF_PRESERVE_ADMIN_SESSION_EXPLAIN'       => 'Er indstillingen slået til, skal en administrator, der allerede har indtastet adgangskoden igen, ikke gentage den ved kontoskift. Det anbefales at lade indstillingen være slået fra.',
	'CONF_PRESERVE_VIEW_ONLINE_SESSION'         => 'Behold synligheden af onlinestatus',
	'CONF_PRESERVE_VIEW_ONLINE_SESSION_EXPLAIN' => 'Er indstillingen slået til, forbliver du skjult, når du skifter fra en skjult konto til en forbundet konto, uanset den kontos indstilling.',
	'CONF_MAX_LINKS'                            => 'Maksimalt antal forbindelser',
	'CONF_MAX_LINKS_EXPLAIN'                    => 'Maksimalt antal tilladte forbindelser pr. konto. Et lavere tal fjerner ikke eksisterende forbindelser. Brug 0 for at tillade ubegrænset antal forbindelser (standard).',

	// Posting as
	'POSTING_AS'                                => 'Skriv indlæg som',

));
