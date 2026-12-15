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
	'LINKED_ACCOUNTS'                           => 'Əlaqələndirilmiş hesablar',
	'ADM_LINKED_ACCOUNTS'                       => 'Əlaqələndirilmiş hesablar',

	// UCP Management Module
	'LINKED_ACCOUNTS_MANAGEMENT'                => 'Hesabların idarə edilməsi',
	'LINKED_ACCOUNTS_DESCRIPTION'               => 'Başqa hesabları hazırda daxil olduğunuz hesabla əlaqələndirə bilərsiniz. Beləliklə, hər dəfə parolu yazmadan hesablar arasında keçə bilərsiniz.',
	'LINK_ACCOUNT'                              => 'Hesabı əlaqələndir',
	'ACCOUNT'                                   => 'Hesab',
	'LINKED_ON'                                 => 'Əlaqələndirmə tarixi',
	'NO_LINKED_ACCOUNTS'                        => 'Əlaqələndirilmiş hesab yoxdur.',
	'UNLINK_ACCOUNT'                            => 'Hesab əlaqəsini sil',
	'SUCCESSFUL_UNLINKING'                      => 'Hesablar arasındakı əlaqə silindi.',

	// UCP Linking Module
	'LINKING_ACCOUNT'                           => 'Hesabların əlaqələndirilməsi',
	'ACCOUNT_LINKING_EXPLAIN'                   => 'Əlaqələndirmək istədiyiniz hesabın giriş məlumatlarını daxil edin.',
	'FIND_ACCOUNT'                              => 'Hesab tap',
	'CURRENT_PASSWORD_EXPLAIN_LINKACCOUNTS'     => 'Əlaqəni təsdiqləmək üçün cari parolunuzu daxil edin.',
	'EMPTY_FIELDS'                              => 'İstifadəçi adı və parol boş ola bilməz.',
	'INCORRECT_LINKED_ACCOUNT_CREDENTIALS'      => 'Daxil edilən giriş məlumatları heç bir hesaba uyğun gəlmir.',
	'SAME_ACCOUNT'                              => 'Hesabı özü ilə əlaqələndirə bilməzsiniz.',
	'INACTIVE_ACCOUNT'                          => 'Əlaqələndirmək istədiyiniz hesab, görünür, aktiv deyil.',
	'BANNED_ACCOUNT'                            => 'Əlaqələndirmək istədiyiniz hesab, görünür, bloklanıb.',
	'ALREADY_LINKED'                            => 'Bu hesab artıq hesabınızla əlaqələndirilib.',
	'MAX_LINKS_EXCEEDED'                        => 'İcazə verilən ən çox əlaqə sayına çatmısınız.',

	// Switching process
	'ACCOUNTS_SWITCHED'                         => 'Hesab uğurla dəyişdirildi.',
	'INVALID_LINKED_ACCOUNT'                    => 'Bu hesaba keçə bilməzsiniz.',

	// ACP Overview Module
	'ADM_LINKED_ACCOUNTS_OVERVIEW'              => 'İcmal',
	'ADM_LINKED_ACCOUNTS_OVERVIEW_EXPLAIN'      => 'Burada istifadə statistikasını və başqa hesabları əlaqələndirmiş istifadəçilərin siyahısını görə bilərsiniz.',
	'LINKED_ACCOUNTS_COUNT'                     => 'Əlaqələndirilmiş hesabı olan istifadəçilər',
	'LINKED_ACCOUNTS_COUNT_EXPLAIN'             => 'Ən azı bir əlaqəsi olan hesabların sayı.',
	'LINK_COUNT'                                => 'Əlaqələr',
	'LINK_COUNT_EXPLAIN'                        => 'Yaradılmış əlaqələrin ümumi sayı.',
	'NO_ACCOUNTS_LINKED'                        => 'Əlaqəsi olan hesab yoxdur.',

	// ACP Management Module
	'ADM_LINKED_ACCOUNTS_MANAGEMENT'            => 'İstifadəçiləri idarə et',
	'SELECT_USER'                               => 'İstifadəçi seç',
	'MANAGING_USER'                             => 'İstifadəçinin idarə edilməsi :: %s',
	'ACCOUNT_LINKS'                             => 'Əlaqələndirilmiş hesablar',
	'LINK_ACCOUNTS'                             => 'Hesabları əlaqələndir',
	'LINK_ACCOUNTS_EXPLAIN'                     => 'Burada bu istifadəçi üçün hesab əlaqələri yarada bilərsiniz.',
	'SUCCESSFUL_MULTI_LINK_CREATION'            => 'Əlaqələr uğurla yaradıldı.',

	// ACP Settings Module
	'ADM_LINKED_ACCOUNTS_SETTINGS'              => 'Parametrlər',
	'ADM_LINKED_ACCOUNTS_SETTINGS_EXPLAIN'      => 'Burada əlavənin bəzi funksiyalarını dəyişə bilərsiniz.',
	'CONF_AJAX'                                 => 'Hesab dəyişdirərkən AJAX-dan istifadə et',
	'CONF_AJAX_EXPLAIN'                         => 'Bu seçim aktiv olduqda «Məlumat» səhifəsi göstərilmədən avtomatik yönləndiriləcəksiniz. AJAX dəstəyi olmayan istifadəçilər həmin səhifəni görməyə davam edəcəklər.',
	'CONF_RETURN_TO_INDEX'                      => 'Hesab dəyişdikdə əsas səhifəyə qayıt',
	'CONF_RETURN_TO_INDEX_EXPLAIN'              => 'Bu seçim söndürüldükdə hesabı dəyişdikdən sonra eyni səhifəyə qayıdırsınız.',
	'CONF_PRIVATE_LINKS'                        => 'Gizli hesab əlaqələri',
	'CONF_PRIVATE_LINKS_EXPLAIN'                => '«Bəli» seçildikdə, əlaqələndirilmiş hesabları olsa belə, hesab dəyişmək icazəsi olmayan istifadəçilərə keçid menyusu göstərilmir. Bu, təhlükəsizlik riski yarada bilər. Seçimi sönülü saxlamaq tövsiyə olunur.',
	'CONF_PRESERVE_ADMIN_SESSION'               => 'İdarəetmə sessiyasını saxla',
	'CONF_PRESERVE_ADMIN_SESSION_EXPLAIN'       => 'Bu seçim aktiv olduqda parolu artıq yenidən daxil etmiş inzibatçı hesab dəyişərkən onu bir daha daxil etməli olmayacaq. Seçimi sönülü saxlamaq tövsiyə olunur.',
	'CONF_PRESERVE_VIEW_ONLINE_SESSION'         => 'Onlayn statusun görünməsini saxla',
	'CONF_PRESERVE_VIEW_ONLINE_SESSION_EXPLAIN' => 'Bu seçim aktiv olduqda onlayn statusu gizli olan hesabdan əlaqələndirilmiş hesaba keçəndə, yeni hesabın parametrindən asılı olmayaraq, status gizli qalır.',
	'CONF_MAX_LINKS'                            => 'Əlaqələrin ən çox sayı',
	'CONF_MAX_LINKS_EXPLAIN'                    => 'Hər hesab üçün icazə verilən ən çox əlaqə sayı. Bu sayı azaltmaq mövcud əlaqələri silmir. Limitsiz əlaqəyə icazə vermək üçün 0 yazın (standart dəyər).',

	// Posting as
	'POSTING_AS'                                => 'Yazı göndərilən hesab',

));
