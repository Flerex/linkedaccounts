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
	'LINKED_ACCOUNTS'                           => 'Yhdistetyt tilit',
	'ADM_LINKED_ACCOUNTS'                       => 'Yhdistetyt tilit',

	// UCP Management Module
	'LINKED_ACCOUNTS_MANAGEMENT'                => 'Tilien hallinta',
	'LINKED_ACCOUNTS_DESCRIPTION'               => 'Voit yhdistää muita käyttäjätilejä tiliin, jolla olet kirjautunut sisään. Sen jälkeen voit vaihtaa tiliä antamatta salasanaa joka kerta.',
	'LINK_ACCOUNT'                              => 'Yhdistä tili',
	'ACCOUNT'                                   => 'Tili',
	'LINKED_ON'                                 => 'Yhdistetty',
	'NO_LINKED_ACCOUNTS'                        => 'Yhdistettyjä tilejä ei ole.',
	'UNLINK_ACCOUNT'                            => 'Poista tilien yhteys',
	'SUCCESSFUL_UNLINKING'                      => 'Tilien yhteys poistettiin.',

	// UCP Linking Module
	'LINKING_ACCOUNT'                           => 'Tilien yhdistäminen',
	'ACCOUNT_LINKING_EXPLAIN'                   => 'Anna sen tilin kirjautumistiedot, jonka haluat yhdistää.',
	'FIND_ACCOUNT'                              => 'Etsi tili',
	'CURRENT_PASSWORD_EXPLAIN_LINKACCOUNTS'     => 'Vahvista tilien yhdistäminen antamalla nykyinen salasanasi.',
	'EMPTY_FIELDS'                              => 'Käyttäjätunnus ja salasana on annettava.',
	'INCORRECT_LINKED_ACCOUNT_CREDENTIALS'      => 'Annetut kirjautumistiedot eivät vastaa mitään tiliä.',
	'SAME_ACCOUNT'                              => 'Tiliä ei voi yhdistää itseensä.',
	'INACTIVE_ACCOUNT'                          => 'Yhdistettävä tili vaikuttaa olevan poissa käytöstä.',
	'BANNED_ACCOUNT'                            => 'Yhdistettävä tili vaikuttaa olevan käyttökiellossa.',
	'ALREADY_LINKED'                            => 'Tämä tili on jo yhdistetty tiliisi.',
	'MAX_LINKS_EXCEEDED'                        => 'Yhdistettyjen tilien enimmäismäärä on saavutettu.',

	// Switching process
	'ACCOUNTS_SWITCHED'                         => 'Tilin vaihto onnistui.',
	'INVALID_LINKED_ACCOUNT'                    => 'Et voi vaihtaa tälle tilille.',

	// ACP Overview Module
	'ADM_LINKED_ACCOUNTS_OVERVIEW'              => 'Yleiskatsaus',
	'ADM_LINKED_ACCOUNTS_OVERVIEW_EXPLAIN'      => 'Tässä näet käyttötilastot ja luettelon käyttäjistä, joilla on yhdistettyjä tilejä.',
	'LINKED_ACCOUNTS_COUNT'                     => 'Käyttäjät, joilla on yhdistettyjä tilejä',
	'LINKED_ACCOUNTS_COUNT_EXPLAIN'             => 'Niiden tilien määrä, joilla on vähintään yksi yhteys.',
	'LINK_COUNT'                                => 'Tilien väliset yhteydet',
	'LINK_COUNT_EXPLAIN'                        => 'Luotujen yhteyksien kokonaismäärä.',
	'NO_ACCOUNTS_LINKED'                        => 'Millään tilillä ei ole yhteyksiä.',

	// ACP Management Module
	'ADM_LINKED_ACCOUNTS_MANAGEMENT'            => 'Hallitse käyttäjiä',
	'SELECT_USER'                               => 'Valitse käyttäjä',
	'MANAGING_USER'                             => 'Käyttäjän hallinta :: %s',
	'ACCOUNT_LINKS'                             => 'Yhdistetyt tilit',
	'LINK_ACCOUNTS'                             => 'Yhdistä tilejä',
	'LINK_ACCOUNTS_EXPLAIN'                     => 'Voit yhdistää tilejä tälle käyttäjälle.',
	'SUCCESSFUL_MULTI_LINK_CREATION'            => 'Tilien yhteydet luotiin.',

	// ACP Settings Module
	'ADM_LINKED_ACCOUNTS_SETTINGS'              => 'Asetukset',
	'ADM_LINKED_ACCOUNTS_SETTINGS_EXPLAIN'      => 'Tässä voit muuttaa laajennuksen toimintoja.',
	'CONF_AJAX'                                 => 'Käytä AJAXia tilin vaihdossa',
	'CONF_AJAX_EXPLAIN'                         => 'Kun asetus on käytössä, sinut ohjataan automaattisesti eteenpäin näyttämättä Tiedot-sivua. Käyttäjät, joiden selain ei tue AJAXia, näkevät sivun edelleen.',
	'CONF_RETURN_TO_INDEX'                      => 'Palaa etusivulle tilin vaihdon jälkeen',
	'CONF_RETURN_TO_INDEX_EXPLAIN'              => 'Kun asetus ei ole käytössä, palaat tilin vaihdon jälkeen samalle sivulle.',
	'CONF_PRIVATE_LINKS'                        => 'Yksityiset tilien yhteydet',
	'CONF_PRIVATE_LINKS_EXPLAIN'                => 'Valitse ”Kyllä”, jos haluat piilottaa tilinvaihtovalikon käyttäjiltä, joilla ei ole oikeutta vaihtaa tiliä, vaikka heillä olisi yhdistettyjä tilejä. Tämä voi aiheuttaa tietoturvariskin. Asetus kannattaa jättää pois käytöstä.',
	'CONF_PRESERVE_ADMIN_SESSION'               => 'Säilytä ylläpitoistunto',
	'CONF_PRESERVE_ADMIN_SESSION_EXPLAIN'       => 'Kun asetus on käytössä, salasanansa jo uudelleen syöttäneen ylläpitäjän ei tarvitse antaa salasanaa uudelleen tiliä vaihtaessaan. Asetus kannattaa jättää pois käytöstä.',
	'CONF_PRESERVE_VIEW_ONLINE_SESSION'         => 'Säilytä paikallaolotiedon näkyvyys',
	'CONF_PRESERVE_VIEW_ONLINE_SESSION_EXPLAIN' => 'Kun asetus on käytössä, pysyt piilotettuna vaihtaessasi piilotetulta tililtä yhdistetylle tilille sen näkyvyysasetuksesta riippumatta.',
	'CONF_MAX_LINKS'                            => 'Yhteyksien enimmäismäärä',
	'CONF_MAX_LINKS_EXPLAIN'                    => 'Suurin sallittu yhteyksien määrä tiliä kohden. Luvun pienentäminen ei poista olemassa olevia yhteyksiä. Arvo 0 tarkoittaa rajoittamatonta määrää (oletus).',

	// Posting as
	'POSTING_AS'                                => 'Kirjoita tilillä',

));
