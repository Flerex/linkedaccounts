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
	'LINKED_ACCOUNTS'                           => 'Susietos paskyros',
	'ADM_LINKED_ACCOUNTS'                       => 'Susietos paskyros',

	// UCP Management Module
	'LINKED_ACCOUNTS_MANAGEMENT'                => 'Paskyrų tvarkymas',
	'LINKED_ACCOUNTS_DESCRIPTION'               => 'Čia galite susieti kitas paskyras su paskyra, prie kurios esate prisijungę. Tuomet galėsite keisti paskyras kaskart neįvesdami slaptažodžio.',
	'LINK_ACCOUNT'                              => 'Susieti paskyrą',
	'ACCOUNT'                                   => 'Paskyra',
	'LINKED_ON'                                 => 'Susiejimo data',
	'NO_LINKED_ACCOUNTS'                        => 'Susietų paskyrų nėra.',
	'UNLINK_ACCOUNT'                            => 'Atsieti paskyrą',
	'SUCCESSFUL_UNLINKING'                      => 'Paskyros atsietos.',

	// UCP Linking Module
	'LINKING_ACCOUNT'                           => 'Paskyrų susiejimas',
	'ACCOUNT_LINKING_EXPLAIN'                   => 'Įveskite paskyros, kurią norite susieti, prisijungimo duomenis.',
	'FIND_ACCOUNT'                              => 'Rasti paskyrą',
	'CURRENT_PASSWORD_EXPLAIN_LINKACCOUNTS'     => 'Įveskite dabartinį slaptažodį, kad patvirtintumėte susiejimą.',
	'EMPTY_FIELDS'                              => 'Naudotojo vardas ir slaptažodis yra privalomi.',
	'INCORRECT_LINKED_ACCOUNT_CREDENTIALS'      => 'Įvesti prisijungimo duomenys neatitinka jokios paskyros.',
	'SAME_ACCOUNT'                              => 'Negalima susieti paskyros su ja pačia.',
	'INACTIVE_ACCOUNT'                          => 'Paskyra, kurią norite susieti, atrodo neaktyvi.',
	'BANNED_ACCOUNT'                            => 'Paskyra, kurią norite susieti, atrodo užblokuota.',
	'ALREADY_LINKED'                            => 'Ši paskyra jau susieta su jūsų paskyra.',
	'MAX_LINKS_EXCEEDED'                        => 'Pasiekėte didžiausią leidžiamą susiejimų skaičių.',

	// Switching process
	'ACCOUNTS_SWITCHED'                         => 'Paskyra sėkmingai pakeista.',
	'INVALID_LINKED_ACCOUNT'                    => 'Negalite pereiti prie šios paskyros.',

	// ACP Overview Module
	'ADM_LINKED_ACCOUNTS_OVERVIEW'              => 'Apžvalga',
	'ADM_LINKED_ACCOUNTS_OVERVIEW_EXPLAIN'      => 'Čia rasite naudojimo statistiką ir naudotojų, turinčių susietų paskyrų, sąrašą.',
	'LINKED_ACCOUNTS_COUNT'                     => 'Naudotojai su susietomis paskyromis',
	'LINKED_ACCOUNTS_COUNT_EXPLAIN'             => 'Paskyrų, turinčių bent vieną susiejimą, skaičius.',
	'LINK_COUNT'                                => 'Susiejimai',
	'LINK_COUNT_EXPLAIN'                        => 'Bendras sukurtų susiejimų skaičius.',
	'NO_ACCOUNTS_LINKED'                        => 'Nėra paskyrų su susiejimais.',

	// ACP Management Module
	'ADM_LINKED_ACCOUNTS_MANAGEMENT'            => 'Tvarkyti naudotojus',
	'SELECT_USER'                               => 'Pasirinkti naudotoją',
	'MANAGING_USER'                             => 'Naudotojo tvarkymas :: %s',
	'ACCOUNT_LINKS'                             => 'Susietos paskyros',
	'LINK_ACCOUNTS'                             => 'Susieti paskyras',
	'LINK_ACCOUNTS_EXPLAIN'                     => 'Čia galite susieti šio naudotojo paskyras.',
	'SUCCESSFUL_MULTI_LINK_CREATION'            => 'Paskyrų susiejimai sukurti.',

	// ACP Settings Module
	'ADM_LINKED_ACCOUNTS_SETTINGS'              => 'Nustatymai',
	'ADM_LINKED_ACCOUNTS_SETTINGS_EXPLAIN'      => 'Čia galite keisti kai kuriuos plėtinio nustatymus.',
	'CONF_AJAX'                                 => 'Keičiant paskyrą naudoti AJAX',
	'CONF_AJAX_EXPLAIN'                         => 'Įjungus šį nustatymą būsite automatiškai nukreipti toliau neatverdami puslapio „Informacija“. Naudotojai, kurių naršyklės nepalaiko AJAX, ir toliau matys šį puslapį.',
	'CONF_RETURN_TO_INDEX'                      => 'Pakeitus paskyrą grįžti į pradžios puslapį',
	'CONF_RETURN_TO_INDEX_EXPLAIN'              => 'Išjungus šį nustatymą, pakeitę paskyrą grįšite į tą patį puslapį.',
	'CONF_PRIVATE_LINKS'                        => 'Privatūs paskyrų susiejimai',
	'CONF_PRIVATE_LINKS_EXPLAIN'                => 'Pasirinkus „Taip“, paskyros keitimo meniu bus paslėptas naudotojams, neturintiems teisės keisti paskyrų, net jei jie turi susietų paskyrų. Tai gali kelti saugumo riziką. Rekomenduojama palikti nustatymą išjungtą.',
	'CONF_PRESERVE_ADMIN_SESSION'               => 'Išlaikyti administravimo seansą',
	'CONF_PRESERVE_ADMIN_SESSION_EXPLAIN'       => 'Įjungus šį nustatymą, jau pakartotinai įvedusiems slaptažodį administratoriams nereikės jo dar kartą įvesti keičiant paskyrą. Rekomenduojama palikti nustatymą išjungtą.',
	'CONF_PRESERVE_VIEW_ONLINE_SESSION'         => 'Išlaikyti prisijungimo būsenos matomumą',
	'CONF_PRESERVE_VIEW_ONLINE_SESSION_EXPLAIN' => 'Įjungus šį nustatymą, perėjus iš paslėptos paskyros į susietą paskyrą, būsena liks paslėpta, nepaisant tos paskyros matomumo nustatymo.',
	'CONF_MAX_LINKS'                            => 'Didžiausias susiejimų skaičius',
	'CONF_MAX_LINKS_EXPLAIN'                    => 'Didžiausias vienai paskyrai leidžiamas susiejimų skaičius. Sumažinus šį skaičių, esami susiejimai išliks. Įrašykite 0, jei susiejimų skaičius neribojamas (numatytoji reikšmė).',

	// Posting as
	'POSTING_AS'                                => 'Skelbti kaip',

));
