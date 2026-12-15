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
	'LINKED_ACCOUNTS'                           => 'Account collegati',
	'ADM_LINKED_ACCOUNTS'                       => 'Account collegati',

	// UCP Management Module
	'LINKED_ACCOUNTS_MANAGEMENT'                => 'Gestione account',
	'LINKED_ACCOUNTS_DESCRIPTION'               => 'Qui puoi collegare altri account a quello con cui hai effettuato l’accesso. Potrai così passare da un account all’altro senza dover digitare ogni volta la password.',
	'LINK_ACCOUNT'                              => 'Collega account',
	'ACCOUNT'                                   => 'Account',
	'LINKED_ON'                                 => 'Collegato il',
	'NO_LINKED_ACCOUNTS'                        => 'Non ci sono account collegati.',
	'UNLINK_ACCOUNT'                            => 'Scollega account',
	'SUCCESSFUL_UNLINKING'                      => 'Account scollegati.',

	// UCP Linking Module
	'LINKING_ACCOUNT'                           => 'Collegamento account',
	'ACCOUNT_LINKING_EXPLAIN'                   => 'Inserisci le credenziali dell’account che vuoi collegare.',
	'FIND_ACCOUNT'                              => 'Cerca account',
	'CURRENT_PASSWORD_EXPLAIN_LINKACCOUNTS'     => 'Inserisci la tua password attuale per confermare il collegamento.',
	'EMPTY_FIELDS'                              => 'Nome utente e password sono obbligatori.',
	'INCORRECT_LINKED_ACCOUNT_CREDENTIALS'      => 'Le credenziali inserite non corrispondono ad alcun account.',
	'SAME_ACCOUNT'                              => 'Non puoi collegare un account a se stesso.',
	'INACTIVE_ACCOUNT'                          => 'L’account che vuoi collegare sembra essere inattivo.',
	'BANNED_ACCOUNT'                            => 'L’account che vuoi collegare sembra essere stato bannato.',
	'ALREADY_LINKED'                            => 'Questo account è già collegato al tuo.',
	'MAX_LINKS_EXCEEDED'                        => 'Hai raggiunto il numero massimo di collegamenti consentiti.',

	// Switching process
	'ACCOUNTS_SWITCHED'                         => 'Passaggio all’altro account completato.',
	'INVALID_LINKED_ACCOUNT'                    => 'Non puoi passare a questo account.',

	// ACP Overview Module
	'ADM_LINKED_ACCOUNTS_OVERVIEW'              => 'Panoramica',
	'ADM_LINKED_ACCOUNTS_OVERVIEW_EXPLAIN'      => 'Qui trovi le statistiche di utilizzo e l’elenco degli utenti che hanno collegato altri account.',
	'LINKED_ACCOUNTS_COUNT'                     => 'Utenti con account collegati',
	'LINKED_ACCOUNTS_COUNT_EXPLAIN'             => 'Numero di account con almeno un collegamento.',
	'LINK_COUNT'                                => 'Collegamenti',
	'LINK_COUNT_EXPLAIN'                        => 'Numero totale di collegamenti creati.',
	'NO_ACCOUNTS_LINKED'                        => 'Non ci sono account con collegamenti.',

	// ACP Management Module
	'ADM_LINKED_ACCOUNTS_MANAGEMENT'            => 'Gestisci utenti',
	'SELECT_USER'                               => 'Seleziona utente',
	'MANAGING_USER'                             => 'Gestione utente :: %s',
	'ACCOUNT_LINKS'                             => 'Account collegati',
	'LINK_ACCOUNTS'                             => 'Collega account',
	'LINK_ACCOUNTS_EXPLAIN'                     => 'Qui puoi creare collegamenti per questo utente.',
	'SUCCESSFUL_MULTI_LINK_CREATION'            => 'Collegamenti creati.',

	// ACP Settings Module
	'ADM_LINKED_ACCOUNTS_SETTINGS'              => 'Impostazioni',
	'ADM_LINKED_ACCOUNTS_SETTINGS_EXPLAIN'      => 'Qui puoi personalizzare alcune funzioni dell’estensione.',
	'CONF_AJAX'                                 => 'Usa AJAX quando cambi account',
	'CONF_AJAX_EXPLAIN'                         => 'Se attivi questa opzione, verrai reindirizzato automaticamente senza passare dalla pagina «Informazioni». Gli utenti senza supporto per AJAX continueranno a passare da quella pagina.',
	'CONF_RETURN_TO_INDEX'                      => 'Torna all’indice quando cambi account',
	'CONF_RETURN_TO_INDEX_EXPLAIN'              => 'Se questa opzione è disattivata, il cambio di account ti riporta alla stessa pagina.',
	'CONF_PRIVATE_LINKS'                        => 'Collegamenti privati',
	'CONF_PRIVATE_LINKS_EXPLAIN'                => 'Se imposti questa opzione su «Sì», il menu per cambiare account viene nascosto agli utenti che non hanno il permesso di cambiare account, anche se hanno account collegati. Potrebbe comportare un rischio per la sicurezza. Si consiglia di lasciare disattivata l’opzione.',
	'CONF_PRESERVE_ADMIN_SESSION'               => 'Mantieni la sessione di amministrazione',
	'CONF_PRESERVE_ADMIN_SESSION_EXPLAIN'       => 'Se questa opzione è attiva, agli amministratori che hanno già reinserito la password non verrà chiesto di digitarla di nuovo quando cambiano account. Si consiglia di lasciare disattivata l’opzione.',
	'CONF_PRESERVE_VIEW_ONLINE_SESSION'         => 'Mantieni la visibilità dello stato in linea',
	'CONF_PRESERVE_VIEW_ONLINE_SESSION_EXPLAIN' => 'Se questa opzione è attiva e passi da un account nascosto a un account collegato, anche il secondo account resterà nascosto, indipendentemente dalle sue impostazioni.',
	'CONF_MAX_LINKS'                            => 'Numero massimo di collegamenti',
	'CONF_MAX_LINKS_EXPLAIN'                    => 'Numero massimo di collegamenti consentiti per account. Ridurre questo numero non rimuove i collegamenti esistenti. Usa 0 per consentire un numero illimitato di collegamenti (valore predefinito).',

	// Posting as
	'POSTING_AS'                                => 'Pubblica come',

));
