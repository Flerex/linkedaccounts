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
	'LINKED_ACCOUNTS'                           => 'Bağlı hesaplar',
	'ADM_LINKED_ACCOUNTS'                       => 'Bağlı hesaplar',

	// UCP Management Module
	'LINKED_ACCOUNTS_MANAGEMENT'                => 'Hesap yönetimi',
	'LINKED_ACCOUNTS_DESCRIPTION'               => 'Diğer hesapları şu anda oturum açtığınız hesaba bağlayabilirsiniz. Böylece her seferinde parolanızı girmeden hesaplar arasında geçiş yapabilirsiniz.',
	'LINK_ACCOUNT'                              => 'Hesap bağla',
	'ACCOUNT'                                   => 'Hesap',
	'LINKED_ON'                                 => 'Bağlanma tarihi',
	'NO_LINKED_ACCOUNTS'                        => 'Bağlı hesap yok.',
	'UNLINK_ACCOUNT'                            => 'Hesabın bağlantısını kaldır',
	'SUCCESSFUL_UNLINKING'                      => 'Hesapların bağlantısı kaldırıldı.',

	// UCP Linking Module
	'LINKING_ACCOUNT'                           => 'Hesap bağlama',
	'ACCOUNT_LINKING_EXPLAIN'                   => 'Bağlamak istediğiniz hesabın oturum açma bilgilerini girin.',
	'FIND_ACCOUNT'                              => 'Hesap bul',
	'CURRENT_PASSWORD_EXPLAIN_LINKACCOUNTS'     => 'Bağlantıyı onaylamak için mevcut parolanızı girin.',
	'EMPTY_FIELDS'                              => 'Kullanıcı adı ve parola boş bırakılamaz.',
	'INCORRECT_LINKED_ACCOUNT_CREDENTIALS'      => 'Girdiğiniz bilgiler hiçbir hesapla eşleşmiyor.',
	'SAME_ACCOUNT'                              => 'Bir hesabı kendisine bağlayamazsınız.',
	'INACTIVE_ACCOUNT'                          => 'Bağlamak istediğiniz hesap etkin değil gibi görünüyor.',
	'BANNED_ACCOUNT'                            => 'Bağlamak istediğiniz hesap yasaklanmış gibi görünüyor.',
	'ALREADY_LINKED'                            => 'Bu hesap zaten hesabınıza bağlı.',
	'MAX_LINKS_EXCEEDED'                        => 'İzin verilen en yüksek bağlantı sayısına ulaştınız.',

	// Switching process
	'ACCOUNTS_SWITCHED'                         => 'Hesap değiştirildi.',
	'INVALID_LINKED_ACCOUNT'                    => 'Bu hesaba geçiş yapamazsınız.',

	// ACP Overview Module
	'ADM_LINKED_ACCOUNTS_OVERVIEW'              => 'Genel bakış',
	'ADM_LINKED_ACCOUNTS_OVERVIEW_EXPLAIN'      => 'Burada kullanım istatistiklerini ve başka hesapları bağlamış kullanıcıların listesini bulabilirsiniz.',
	'LINKED_ACCOUNTS_COUNT'                     => 'Bağlı hesabı olan kullanıcılar',
	'LINKED_ACCOUNTS_COUNT_EXPLAIN'             => 'En az bir bağlantısı olan hesapların sayısı.',
	'LINK_COUNT'                                => 'Bağlantılar',
	'LINK_COUNT_EXPLAIN'                        => 'Oluşturulan toplam bağlantı sayısı.',
	'NO_ACCOUNTS_LINKED'                        => 'Bağlantısı olan hesap yok.',

	// ACP Management Module
	'ADM_LINKED_ACCOUNTS_MANAGEMENT'            => 'Kullanıcıları yönet',
	'SELECT_USER'                               => 'Kullanıcı seç',
	'MANAGING_USER'                             => 'Kullanıcı yönetimi :: %s',
	'ACCOUNT_LINKS'                             => 'Bağlı hesaplar',
	'LINK_ACCOUNTS'                             => 'Hesapları bağla',
	'LINK_ACCOUNTS_EXPLAIN'                     => 'Bu kullanıcı için hesap bağlantıları oluşturabilirsiniz.',
	'SUCCESSFUL_MULTI_LINK_CREATION'            => 'Bağlantılar oluşturuldu.',

	// ACP Settings Module
	'ADM_LINKED_ACCOUNTS_SETTINGS'              => 'Ayarlar',
	'ADM_LINKED_ACCOUNTS_SETTINGS_EXPLAIN'      => 'Burada eklentinin bazı özelliklerini özelleştirebilirsiniz.',
	'CONF_AJAX'                                 => 'Hesap değiştirirken AJAX kullan',
	'CONF_AJAX_EXPLAIN'                         => 'Bu seçenek etkinse “Bilgi” sayfasına uğramadan otomatik olarak yönlendirilirsiniz. AJAX desteği olmayan kullanıcılar bu sayfayı görmeye devam eder.',
	'CONF_RETURN_TO_INDEX'                      => 'Hesap değiştirirken forum ana sayfasına dön',
	'CONF_RETURN_TO_INDEX_EXPLAIN'              => 'Bu seçenek kapalıysa hesap değiştirdikten sonra aynı sayfaya dönersiniz.',
	'CONF_PRIVATE_LINKS'                        => 'Gizli hesap bağlantıları',
	'CONF_PRIVATE_LINKS_EXPLAIN'                => '“Evet” seçeneği, bağlı hesapları olsa bile hesap değiştirme izni olmayan kullanıcılardan hesap değiştirme menüsünü gizler. Bu durum güvenlik riski oluşturabilir. Seçeneğin kapalı bırakılması önerilir.',
	'CONF_PRESERVE_ADMIN_SESSION'               => 'Yönetim oturumunu koru',
	'CONF_PRESERVE_ADMIN_SESSION_EXPLAIN'       => 'Bu seçenek etkinse parolasını daha önce yeniden girmiş bir yönetici hesap değiştirirken tekrar parola girmez. Seçeneğin kapalı bırakılması önerilir.',
	'CONF_PRESERVE_VIEW_ONLINE_SESSION'         => 'Çevrimiçi durumun görünürlüğünü koru',
	'CONF_PRESERVE_VIEW_ONLINE_SESSION_EXPLAIN' => 'Bu seçenek etkinse çevrimiçi durumu gizli bir hesaptan bağlı hesaba geçtiğinizde, yeni hesabın ayarı ne olursa olsun çevrimiçi durumunuz gizli kalır.',
	'CONF_MAX_LINKS'                            => 'En yüksek bağlantı sayısı',
	'CONF_MAX_LINKS_EXPLAIN'                    => 'Hesap başına izin verilen en yüksek bağlantı sayısı. Bu sayıyı azaltmak mevcut bağlantıları kaldırmaz. Sınırsız bağlantı için 0 girin (varsayılan).',

	// Posting as
	'POSTING_AS'                                => 'İleti gönderen hesap',

));
