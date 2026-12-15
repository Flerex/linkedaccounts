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
	'LINKED_ACCOUNTS_MANAGEMENT'                => 'Upravljanje računima',
	'LINKED_ACCOUNTS_DESCRIPTION'               => 'Ovdje možete povezati druge račune s računom na koji ste trenutačno prijavljeni. Tako se možete prebacivati između računa bez ponovnog unosa lozinke.',
	'LINK_ACCOUNT'                              => 'Poveži račun',
	'ACCOUNT'                                   => 'Račun',
	'LINKED_ON'                                 => 'Datum povezivanja',
	'NO_LINKED_ACCOUNTS'                        => 'Nema povezanih računa.',
	'UNLINK_ACCOUNT'                            => 'Odspoji račun',
	'SUCCESSFUL_UNLINKING'                      => 'Veza između računa je uklonjena.',

	// UCP Linking Module
	'LINKING_ACCOUNT'                           => 'Povezivanje računa',
	'ACCOUNT_LINKING_EXPLAIN'                   => 'Unesite podatke za prijavu na račun koji želite povezati.',
	'FIND_ACCOUNT'                              => 'Pronađi račun',
	'CURRENT_PASSWORD_EXPLAIN_LINKACCOUNTS'     => 'Unesite trenutačnu lozinku za potvrdu povezivanja.',
	'EMPTY_FIELDS'                              => 'Korisničko ime i lozinka su obavezni.',
	'INCORRECT_LINKED_ACCOUNT_CREDENTIALS'      => 'Uneseni podaci za prijavu ne odgovaraju nijednom računu.',
	'SAME_ACCOUNT'                              => 'Račun ne možete povezati sa samim sobom.',
	'INACTIVE_ACCOUNT'                          => 'Čini se da račun koji želite povezati nije aktivan.',
	'BANNED_ACCOUNT'                            => 'Čini se da je račun koji želite povezati blokiran.',
	'ALREADY_LINKED'                            => 'Taj je račun već povezan s Vašim.',
	'MAX_LINKS_EXCEEDED'                        => 'Dosegnut je najveći dopušteni broj veza.',

	// Switching process
	'ACCOUNTS_SWITCHED'                         => 'Prebacivanje na drugi račun je uspjelo.',
	'INVALID_LINKED_ACCOUNT'                    => 'Ne možete se prebaciti na taj račun.',

	// ACP Overview Module
	'ADM_LINKED_ACCOUNTS_OVERVIEW'              => 'Pregled',
	'ADM_LINKED_ACCOUNTS_OVERVIEW_EXPLAIN'      => 'Ovdje možete pronaći statistiku uporabe i popis korisnika koji imaju povezane račune.',
	'LINKED_ACCOUNTS_COUNT'                     => 'Korisnici s povezanim računima',
	'LINKED_ACCOUNTS_COUNT_EXPLAIN'             => 'Broj računa s barem jednom vezom.',
	'LINK_COUNT'                                => 'Veze',
	'LINK_COUNT_EXPLAIN'                        => 'Ukupan broj uspostavljenih veza.',
	'NO_ACCOUNTS_LINKED'                        => 'Nema računa s vezama.',

	// ACP Management Module
	'ADM_LINKED_ACCOUNTS_MANAGEMENT'            => 'Upravljanje korisnicima',
	'SELECT_USER'                               => 'Odaberi korisnika',
	'MANAGING_USER'                             => 'Upravljanje korisnikom :: %s',
	'ACCOUNT_LINKS'                             => 'Povezani računi',
	'LINK_ACCOUNTS'                             => 'Poveži račune',
	'LINK_ACCOUNTS_EXPLAIN'                     => 'Ovdje možete povezati račune za tog korisnika.',
	'SUCCESSFUL_MULTI_LINK_CREATION'            => 'Veze su uspostavljene.',

	// ACP Settings Module
	'ADM_LINKED_ACCOUNTS_SETTINGS'              => 'Postavke',
	'ADM_LINKED_ACCOUNTS_SETTINGS_EXPLAIN'      => 'Ovdje možete prilagoditi neke značajke proširenja.',
	'CONF_AJAX'                                 => 'Koristi AJAX pri prebacivanju između računa',
	'CONF_AJAX_EXPLAIN'                         => 'Ako uključite tu postavku, bit ćete automatski preusmjereni bez prikaza stranice „Informacije”. Korisnici bez podrške za AJAX i dalje će vidjeti tu stranicu.',
	'CONF_RETURN_TO_INDEX'                      => 'Vrati se na početnu stranicu pri prebacivanju između računa',
	'CONF_RETURN_TO_INDEX_EXPLAIN'              => 'Ako je ta postavka isključena, nakon prebacivanja vratit ćete se na istu stranicu.',
	'CONF_PRIVATE_LINKS'                        => 'Privatne veze između računa',
	'CONF_PRIVATE_LINKS_EXPLAIN'                => 'Postavka „Da” skriva izbornik za prebacivanje korisnicima koji nemaju dozvolu za prebacivanje između računa, čak i ako imaju povezane račune. To može predstavljati sigurnosni rizik. Preporučuje se ostaviti postavku isključenom.',
	'CONF_PRESERVE_ADMIN_SESSION'               => 'Zadrži administratorsku sesiju',
	'CONF_PRESERVE_ADMIN_SESSION_EXPLAIN'       => 'Ako je postavka uključena, administrator koji je već ponovno unio lozinku neće je morati unijeti još jednom pri prebacivanju između računa. Preporučuje se ostaviti postavku isključenom.',
	'CONF_PRESERVE_VIEW_ONLINE_SESSION'         => 'Zadrži vidljivost statusa prisutnosti',
	'CONF_PRESERVE_VIEW_ONLINE_SESSION_EXPLAIN' => 'Ako je postavka uključena, pri prelasku sa skrivenog računa na povezani račun Vaš će status prisutnosti ostati skriven, neovisno o postavci tog računa.',
	'CONF_MAX_LINKS'                            => 'Najveći broj veza',
	'CONF_MAX_LINKS_EXPLAIN'                    => 'Najveći dopušteni broj veza po računu. Smanjenjem broja postojeće se veze neće ukloniti. Unesite 0 za neograničen broj veza (zadana vrijednost).',

	// Posting as
	'POSTING_AS'                                => 'Objavi kao',

));
