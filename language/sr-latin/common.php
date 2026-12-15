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
	'LINKED_ACCOUNTS'                           => 'Povezani nalozi',
	'ADM_LINKED_ACCOUNTS'                       => 'Povezani nalozi',

	// UCP Management Module
	'LINKED_ACCOUNTS_MANAGEMENT'                => 'Upravljanje nalozima',
	'LINKED_ACCOUNTS_DESCRIPTION'               => 'Ovde možete da povežete druge naloge sa nalogom na koji ste prijavljeni. Tako možete da prelazite s jednog naloga na drugi bez ponovnog unosa lozinke svaki put.',
	'LINK_ACCOUNT'                              => 'Poveži nalog',
	'ACCOUNT'                                   => 'Nalog',
	'LINKED_ON'                                 => 'Datum povezivanja',
	'NO_LINKED_ACCOUNTS'                        => 'Nema povezanih naloga.',
	'UNLINK_ACCOUNT'                            => 'Raskini vezu sa nalogom',
	'SUCCESSFUL_UNLINKING'                      => 'Veza između naloga je uklonjena.',

	// UCP Linking Module
	'LINKING_ACCOUNT'                           => 'Povezivanje naloga',
	'ACCOUNT_LINKING_EXPLAIN'                   => 'Unesite podatke za prijavu na nalog koji želite da povežete.',
	'FIND_ACCOUNT'                              => 'Pronađi nalog',
	'CURRENT_PASSWORD_EXPLAIN_LINKACCOUNTS'     => 'Unesite trenutnu lozinku da biste potvrdili povezivanje.',
	'EMPTY_FIELDS'                              => 'Korisničko ime i lozinka su obavezni.',
	'INCORRECT_LINKED_ACCOUNT_CREDENTIALS'      => 'Uneti podaci za prijavu ne odgovaraju nijednom nalogu.',
	'SAME_ACCOUNT'                              => 'Nalog ne možete povezati sa samim sobom.',
	'INACTIVE_ACCOUNT'                          => 'Izgleda da je nalog koji želite da povežete neaktivan.',
	'BANNED_ACCOUNT'                            => 'Izgleda da je nalog koji želite da povežete blokiran.',
	'ALREADY_LINKED'                            => 'Ovaj nalog je već povezan sa vašim nalogom.',
	'MAX_LINKS_EXCEEDED'                        => 'Dostigli ste najveći dozvoljeni broj veza.',

	// Switching process
	'ACCOUNTS_SWITCHED'                         => 'Prelazak na drugi nalog je uspeo.',
	'INVALID_LINKED_ACCOUNT'                    => 'Ne možete da pređete na ovaj nalog.',

	// ACP Overview Module
	'ADM_LINKED_ACCOUNTS_OVERVIEW'              => 'Pregled',
	'ADM_LINKED_ACCOUNTS_OVERVIEW_EXPLAIN'      => 'Ovde ćete pronaći statistiku korišćenja i spisak korisnika sa povezanim nalozima.',
	'LINKED_ACCOUNTS_COUNT'                     => 'Korisnici sa povezanim nalozima',
	'LINKED_ACCOUNTS_COUNT_EXPLAIN'             => 'Broj naloga sa najmanje jednom vezom.',
	'LINK_COUNT'                                => 'Veze',
	'LINK_COUNT_EXPLAIN'                        => 'Ukupan broj napravljenih veza.',
	'NO_ACCOUNTS_LINKED'                        => 'Nema naloga sa vezama.',

	// ACP Management Module
	'ADM_LINKED_ACCOUNTS_MANAGEMENT'            => 'Upravljanje korisnicima',
	'SELECT_USER'                               => 'Izaberite korisnika',
	'MANAGING_USER'                             => 'Upravljanje korisnikom :: %s',
	'ACCOUNT_LINKS'                             => 'Povezani nalozi',
	'LINK_ACCOUNTS'                             => 'Poveži naloge',
	'LINK_ACCOUNTS_EXPLAIN'                     => 'Ovde možete da napravite veze za ovog korisnika.',
	'SUCCESSFUL_MULTI_LINK_CREATION'            => 'Veze su napravljene.',

	// ACP Settings Module
	'ADM_LINKED_ACCOUNTS_SETTINGS'              => 'Podešavanja',
	'ADM_LINKED_ACCOUNTS_SETTINGS_EXPLAIN'      => 'Ovde možete da prilagodite neke funkcije dodatka.',
	'CONF_AJAX'                                 => 'Koristi AJAX pri prelasku na drugi nalog',
	'CONF_AJAX_EXPLAIN'                         => 'Ako uključite ovu opciju, preusmeravanje se vrši automatski bez prikazivanja stranice „Informacije”. Korisnici čiji pregledači ne podržavaju AJAX i dalje će videti tu stranicu.',
	'CONF_RETURN_TO_INDEX'                      => 'Vrati se na početnu stranicu pri prelasku na drugi nalog',
	'CONF_RETURN_TO_INDEX_EXPLAIN'              => 'Kada je ova opcija isključena, posle prelaska na drugi nalog vraćate se na istu stranicu.',
	'CONF_PRIVATE_LINKS'                        => 'Privatne veze',
	'CONF_PRIVATE_LINKS_EXPLAIN'                => 'Ako izaberete „Da”, meni za prelazak na drugi nalog biće sakriven od korisnika koji nemaju dozvolu za prelazak, čak i ako imaju povezane naloge. To može da predstavlja bezbednosni rizik. Preporučuje se da opcija ostane isključena.',
	'CONF_PRESERVE_ADMIN_SESSION'               => 'Zadrži administratorsku sesiju',
	'CONF_PRESERVE_ADMIN_SESSION_EXPLAIN'       => 'Kada je ova opcija uključena, administrator koji je već ponovo uneo lozinku neće morati da je unese još jednom pri prelasku na drugi nalog. Preporučuje se da opcija ostane isključena.',
	'CONF_PRESERVE_VIEW_ONLINE_SESSION'         => 'Zadrži vidljivost statusa prisutnosti',
	'CONF_PRESERVE_VIEW_ONLINE_SESSION_EXPLAIN' => 'Kada je ova opcija uključena, ako pređete sa skrivenog naloga na povezani nalog, status prisutnosti ostaće skriven bez obzira na podešavanje tog naloga.',
	'CONF_MAX_LINKS'                            => 'Najveći broj veza',
	'CONF_MAX_LINKS_EXPLAIN'                    => 'Najveći dozvoljeni broj veza po nalogu. Smanjivanje tog broja ne uklanja postojeće veze. Unesite 0 za neograničen broj veza (podrazumevano).',

	// Posting as
	'POSTING_AS'                                => 'Objavi kao',

));
