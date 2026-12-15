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
	'LINKED_ACCOUNTS'                           => 'Comptes enllaçats',
	'ADM_LINKED_ACCOUNTS'                       => 'Comptes enllaçats',

	// UCP Management Module
	'LINKED_ACCOUNTS_MANAGEMENT'                => 'Gestió dels comptes',
	'LINKED_ACCOUNTS_DESCRIPTION'               => 'Aquí pots enllaçar altres comptes amb el compte amb què has iniciat la sessió. Així podràs canviar de compte sense haver d’escriure la contrasenya cada vegada.',
	'LINK_ACCOUNT'                              => 'Enllaça un compte',
	'ACCOUNT'                                   => 'Compte',
	'LINKED_ON'                                 => 'Data de l’enllaç',
	'NO_LINKED_ACCOUNTS'                        => 'No hi ha cap compte enllaçat.',
	'UNLINK_ACCOUNT'                            => 'Desenllaça el compte',
	'SUCCESSFUL_UNLINKING'                      => 'S’han desenllaçat els comptes.',

	// UCP Linking Module
	'LINKING_ACCOUNT'                           => 'Enllaç de comptes',
	'ACCOUNT_LINKING_EXPLAIN'                   => 'Introdueix les dades d’accés del compte que vols enllaçar.',
	'FIND_ACCOUNT'                              => 'Cerca un compte',
	'CURRENT_PASSWORD_EXPLAIN_LINKACCOUNTS'     => 'Introdueix la contrasenya actual per confirmar l’enllaç.',
	'EMPTY_FIELDS'                              => 'El nom d’usuari i la contrasenya són obligatoris.',
	'INCORRECT_LINKED_ACCOUNT_CREDENTIALS'      => 'Les dades d’accés introduïdes no coincideixen amb les de cap compte.',
	'SAME_ACCOUNT'                              => 'No pots enllaçar un compte amb si mateix.',
	'INACTIVE_ACCOUNT'                          => 'Sembla que el compte que vols enllaçar està inactiu.',
	'BANNED_ACCOUNT'                            => 'Sembla que el compte que vols enllaçar està vetat.',
	'ALREADY_LINKED'                            => 'Aquest compte ja està enllaçat amb el teu.',
	'MAX_LINKS_EXCEEDED'                        => 'Has arribat al nombre màxim d’enllaços permesos.',

	// Switching process
	'ACCOUNTS_SWITCHED'                         => 'S’ha canviat de compte correctament.',
	'INVALID_LINKED_ACCOUNT'                    => 'No pots canviar a aquest compte.',

	// ACP Overview Module
	'ADM_LINKED_ACCOUNTS_OVERVIEW'              => 'Resum',
	'ADM_LINKED_ACCOUNTS_OVERVIEW_EXPLAIN'      => 'Aquí trobaràs estadístiques d’ús i una llista dels usuaris que tenen altres comptes enllaçats.',
	'LINKED_ACCOUNTS_COUNT'                     => 'Usuaris amb comptes enllaçats',
	'LINKED_ACCOUNTS_COUNT_EXPLAIN'             => 'Nombre de comptes amb almenys un enllaç.',
	'LINK_COUNT'                                => 'Enllaços',
	'LINK_COUNT_EXPLAIN'                        => 'Nombre total d’enllaços creats.',
	'NO_ACCOUNTS_LINKED'                        => 'No hi ha cap compte amb enllaços.',

	// ACP Management Module
	'ADM_LINKED_ACCOUNTS_MANAGEMENT'            => 'Gestiona els usuaris',
	'SELECT_USER'                               => 'Selecciona un usuari',
	'MANAGING_USER'                             => 'Gestió de l’usuari :: %s',
	'ACCOUNT_LINKS'                             => 'Comptes enllaçats',
	'LINK_ACCOUNTS'                             => 'Enllaça comptes',
	'LINK_ACCOUNTS_EXPLAIN'                     => 'Aquí pots crear enllaços per a aquest usuari.',
	'SUCCESSFUL_MULTI_LINK_CREATION'            => 'S’han creat els enllaços.',

	// ACP Settings Module
	'ADM_LINKED_ACCOUNTS_SETTINGS'              => 'Configuració',
	'ADM_LINKED_ACCOUNTS_SETTINGS_EXPLAIN'      => 'Aquí pots personalitzar algunes funcions de l’extensió.',
	'CONF_AJAX'                                 => 'Utilitza AJAX quan canviïs de compte',
	'CONF_AJAX_EXPLAIN'                         => 'Si actives aquesta opció, se’t redirigirà automàticament sense passar per la pàgina «Informació». Els usuaris sense compatibilitat amb AJAX continuaran passant per aquesta pàgina.',
	'CONF_RETURN_TO_INDEX'                      => 'Torna a l’índex quan canviïs de compte',
	'CONF_RETURN_TO_INDEX_EXPLAIN'              => 'Quan aquesta opció està desactivada, tornes a la mateixa pàgina després de canviar de compte.',
	'CONF_PRIVATE_LINKS'                        => 'Enllaços privats',
	'CONF_PRIVATE_LINKS_EXPLAIN'                => 'Si selecciones «Sí», s’amaga el menú de canvi de compte als usuaris que no tenen permís per canviar de compte, encara que tinguin comptes enllaçats. Això pot suposar un risc de seguretat. Es recomana deixar l’opció desactivada.',
	'CONF_PRESERVE_ADMIN_SESSION'               => 'Conserva la sessió d’administració',
	'CONF_PRESERVE_ADMIN_SESSION_EXPLAIN'       => 'Si actives aquesta opció, els administradors que ja han tornat a introduir la contrasenya no hauran de tornar-la a escriure quan canviïn de compte. Es recomana mantenir aquesta opció desactivada.',
	'CONF_PRESERVE_VIEW_ONLINE_SESSION'         => 'Conserva la visibilitat de l’estat en línia',
	'CONF_PRESERVE_VIEW_ONLINE_SESSION_EXPLAIN' => 'Si actives aquesta opció, quan un compte ocult canviï a un compte enllaçat, el segon compte continuarà ocult, independentment de la seva configuració.',
	'CONF_MAX_LINKS'                            => 'Nombre màxim d’enllaços',
	'CONF_MAX_LINKS_EXPLAIN'                    => 'Nombre màxim d’enllaços permesos per compte. Reduir aquest nombre no suprimeix els enllaços existents. Fes servir 0 per permetre un nombre il·limitat d’enllaços (valor per defecte).',

	// Posting as
	'POSTING_AS'                                => 'Publica com a',

));
