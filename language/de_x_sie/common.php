<?php
/**
 *
 * Linked Accounts extension for phpBB 3.2
 *
 * @copyright (c) 2018 Flerex
 * @author        Shenzy <nekonia-chan@hotmail.de>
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
	'LINKED_ACCOUNTS'                           => 'Verbundene Accounts',
	'ADM_LINKED_ACCOUNTS'                       => 'Verbundene Accounts',

	// UCP Management Module
	'LINKED_ACCOUNTS_MANAGEMENT'                => 'Accountverwaltung',
	'LINKED_ACCOUNTS_DESCRIPTION'               => 'Hier können Sie andere Accounts mit dem Account verbinden, bei dem Sie angemeldet sind. Danach können Sie zwischen den Accounts wechseln, ohne jedes Mal Ihr Passwort einzugeben.',
	'LINK_ACCOUNT'                              => 'Account verbinden',
	'ACCOUNT'                                   => 'Account',
	'LINKED_ON'                                 => 'Verbunden am',
	'NO_LINKED_ACCOUNTS'                        => 'Es sind noch keine Accounts verbunden worden.',
	'UNLINK_ACCOUNT'                            => 'Verbindung auflösen',
	'SUCCESSFUL_UNLINKING'                      => 'Verbindung erfolgreich aufgelöst.',

	// UCP Linking Module
	'LINKING_ACCOUNT'                           => 'Account verbinden',
	'ACCOUNT_LINKING_EXPLAIN'                   => 'Geben Sie die Anmeldedaten des Accounts ein, den Sie verbinden möchten.',
	'FIND_ACCOUNT'                              => 'Account finden',
	'CURRENT_PASSWORD_EXPLAIN_LINKACCOUNTS'     => 'Geben Sie Ihr aktuelles Passwort ein, um die Verbindung zu bestätigen.',
	'EMPTY_FIELDS'                              => 'Benutzername und Passwort dürfen nicht leer sein.',
	'INCORRECT_LINKED_ACCOUNT_CREDENTIALS'      => 'Die eingegebenen Zugangsdaten stimmen mit keinem vorhandenen Account überein.',
	'SAME_ACCOUNT'                              => 'Sie können einen Account nicht mit sich selbst verbinden.',
	'INACTIVE_ACCOUNT'                          => 'Der Account, den Sie verbinden möchten, scheint inaktiv zu sein.',
	'BANNED_ACCOUNT'                            => 'Der Account, den Sie verbinden möchten, scheint gesperrt zu sein.',
	'ALREADY_LINKED'                            => 'Dieser Account ist bereits mit Ihrem verbunden.',
	'MAX_LINKS_EXCEEDED'                        => 'Sie haben die maximal zulässige Anzahl an Verbindungen erreicht.',

	// Switching process
	'ACCOUNTS_SWITCHED'                         => 'Accounts erfolgreich gewechselt.',
	'INVALID_LINKED_ACCOUNT'                    => 'Sie können nicht zu diesem Account wechseln.',

	// ACP Overview Module
	'ADM_LINKED_ACCOUNTS_OVERVIEW'              => 'Übersicht',
	'ADM_LINKED_ACCOUNTS_OVERVIEW_EXPLAIN'      => 'Hier finden Sie Nutzungsstatistiken und eine Liste der Benutzer mit verbundenen Accounts.',
	'LINKED_ACCOUNTS_COUNT'                     => 'Benutzer mit Verbindungen',
	'LINKED_ACCOUNTS_COUNT_EXPLAIN'             => 'Accounts, die mindestens eine Verbindung haben.',
	'LINK_COUNT'                                => 'Verbindungen',
	'LINK_COUNT_EXPLAIN'                        => 'Gesamte Anzahl an Verbindungen.',
	'NO_ACCOUNTS_LINKED'                        => 'Es gibt keine Accounts mit Verbindungen.',

	// ACP Management Module
	'ADM_LINKED_ACCOUNTS_MANAGEMENT'            => 'Benutzer verwalten',
	'SELECT_USER'                               => 'Benutzer auswählen',
	'MANAGING_USER'                             => 'Benutzerverwaltung :: %s',
	'ACCOUNT_LINKS'                             => 'Verbundene Accounts',
	'LINK_ACCOUNTS'                             => 'Accounts verbinden',
	'LINK_ACCOUNTS_EXPLAIN'                     => 'Hier können Sie Verbindungen für diesen Benutzer anlegen.',
	'SUCCESSFUL_MULTI_LINK_CREATION'            => 'Verbindung erfolgreich angelegt.',

	// ACP Settings Module
	'ADM_LINKED_ACCOUNTS_SETTINGS'              => 'Einstellungen',
	'ADM_LINKED_ACCOUNTS_SETTINGS_EXPLAIN'      => 'Hier können Sie einige Funktionen der Erweiterung anpassen.',
	'CONF_AJAX'                                 => 'AJAX beim Wechseln benutzen',
	'CONF_AJAX_EXPLAIN'                         => 'Wenn Sie diese Option aktivieren, werden Sie automatisch weitergeleitet, ohne die Seite „Information“ zu sehen. Benutzer ohne AJAX-Unterstützung sehen diese Seite weiterhin.',
	'CONF_RETURN_TO_INDEX'                      => 'Zum Index zurückkehren, wenn Accounts gewechselt wurden',
	'CONF_RETURN_TO_INDEX_EXPLAIN'              => 'Ist diese Option deaktiviert, kehren Sie nach dem Accountwechsel auf dieselbe Seite zurück.',
	'CONF_PRIVATE_LINKS'                        => 'Private Verbindungen',
	'CONF_PRIVATE_LINKS_EXPLAIN'                => 'Diese Option auf "Ja" zu setzen wird das Wechselmenü verstecken, wenn der Benutzer keine Berechtigungen für das Wechseln hat, auch wenn der Account bereits Verbindungen besitzt. Dies kann ein Sicherheitsrisiko darstellen und es wird empfohlen, diese Option deaktiviert zu lassen.',
	'CONF_PRESERVE_ADMIN_SESSION'               => 'Admin-Sitzung erhalten',
	'CONF_PRESERVE_ADMIN_SESSION_EXPLAIN'       => 'Wenn diese Option eingeschaltet ist und ein Administrator bereits das Passwort erneut eingegeben hat, wird er beim Wechseln des Accounts nicht noch einmal nach dem Passwort gefragt. Es ist empfohlen, diese Option deaktiviert zu lassen.',
	'CONF_PRESERVE_VIEW_ONLINE_SESSION'         => 'Sichtbarkeit des Onlinestatus beibehalten',
	'CONF_PRESERVE_VIEW_ONLINE_SESSION_EXPLAIN' => 'Ist diese Option aktiviert, bleiben Sie beim Wechsel von einem verborgenen zu einem verbundenen Account verborgen, unabhängig von dessen Einstellungen.',
	'CONF_MAX_LINKS'                            => 'Maximale Anzahl an Verbindungen',
	'CONF_MAX_LINKS_EXPLAIN'                    => 'Maximal zulässige Verbindungen pro Account. Wenn Sie den Wert verringern, bleiben vorhandene Verbindungen bestehen. Geben Sie 0 ein, um unbegrenzt viele Verbindungen zuzulassen (Standard).',

	// Posting as
	'POSTING_AS'                                => 'Antworten als',

));
