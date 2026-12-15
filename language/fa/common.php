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
	'LINKED_ACCOUNTS'                           => 'حساب‌های پیوندشده',
	'ADM_LINKED_ACCOUNTS'                       => 'حساب‌های پیوندشده',

	// UCP Management Module
	'LINKED_ACCOUNTS_MANAGEMENT'                => 'مدیریت حساب‌ها',
	'LINKED_ACCOUNTS_DESCRIPTION'               => 'در اینجا می‌توانید حساب‌های دیگر را به حسابی که اکنون با آن وارد شده‌اید پیوند دهید. پس از پیوند، می‌توانید بدون وارد کردن گذرواژه در هر بار، بین حساب‌ها جابه‌جا شوید.',
	'LINK_ACCOUNT'                              => 'پیوند دادن حساب',
	'ACCOUNT'                                   => 'حساب',
	'LINKED_ON'                                 => 'تاریخ پیوند',
	'NO_LINKED_ACCOUNTS'                        => 'هیچ حساب پیوندشده‌ای وجود ندارد.',
	'UNLINK_ACCOUNT'                            => 'لغو پیوند حساب',
	'SUCCESSFUL_UNLINKING'                      => 'پیوند بین حساب‌ها لغو شد.',

	// UCP Linking Module
	'LINKING_ACCOUNT'                           => 'پیوند دادن حساب‌ها',
	'ACCOUNT_LINKING_EXPLAIN'                   => 'اطلاعات ورود حسابی را که می‌خواهید پیوند دهید وارد کنید.',
	'FIND_ACCOUNT'                              => 'یافتن حساب',
	'CURRENT_PASSWORD_EXPLAIN_LINKACCOUNTS'     => 'برای تأیید پیوند، گذرواژهٔ فعلی خود را وارد کنید.',
	'EMPTY_FIELDS'                              => 'نام کاربری و گذرواژه الزامی‌اند.',
	'INCORRECT_LINKED_ACCOUNT_CREDENTIALS'      => 'اطلاعات ورود واردشده با هیچ حسابی مطابقت ندارد.',
	'SAME_ACCOUNT'                              => 'نمی‌توانید حسابی را به خودش پیوند دهید.',
	'INACTIVE_ACCOUNT'                          => 'به نظر می‌رسد حسابی که می‌خواهید پیوند دهید غیرفعال است.',
	'BANNED_ACCOUNT'                            => 'به نظر می‌رسد حسابی که می‌خواهید پیوند دهید مسدود شده است.',
	'ALREADY_LINKED'                            => 'این حساب از قبل به حساب شما پیوند داده شده است.',
	'MAX_LINKS_EXCEEDED'                        => 'به حداکثر تعداد مجاز پیوندها رسیده‌اید.',

	// Switching process
	'ACCOUNTS_SWITCHED'                         => 'جابه‌جایی حساب انجام شد.',
	'INVALID_LINKED_ACCOUNT'                    => 'نمی‌توانید به این حساب جابه‌جا شوید.',

	// ACP Overview Module
	'ADM_LINKED_ACCOUNTS_OVERVIEW'              => 'نمای کلی',
	'ADM_LINKED_ACCOUNTS_OVERVIEW_EXPLAIN'      => 'در اینجا آمار استفاده و فهرست کاربرانی را می‌بینید که حساب‌های دیگری را پیوند داده‌اند.',
	'LINKED_ACCOUNTS_COUNT'                     => 'کاربران دارای حساب پیوندشده',
	'LINKED_ACCOUNTS_COUNT_EXPLAIN'             => 'تعداد حساب‌هایی که دست‌کم یک پیوند دارند.',
	'LINK_COUNT'                                => 'پیوندها',
	'LINK_COUNT_EXPLAIN'                        => 'تعداد کل پیوندهای ایجادشده.',
	'NO_ACCOUNTS_LINKED'                        => 'هیچ حسابی پیوند ندارد.',

	// ACP Management Module
	'ADM_LINKED_ACCOUNTS_MANAGEMENT'            => 'مدیریت کاربران',
	'SELECT_USER'                               => 'انتخاب کاربر',
	'MANAGING_USER'                             => 'مدیریت کاربر :: %s',
	'ACCOUNT_LINKS'                             => 'حساب‌های پیوندشده',
	'LINK_ACCOUNTS'                             => 'پیوند دادن حساب‌ها',
	'LINK_ACCOUNTS_EXPLAIN'                     => 'در اینجا می‌توانید برای این کاربر پیوند حساب ایجاد کنید.',
	'SUCCESSFUL_MULTI_LINK_CREATION'            => 'پیوندها ایجاد شدند.',

	// ACP Settings Module
	'ADM_LINKED_ACCOUNTS_SETTINGS'              => 'تنظیمات',
	'ADM_LINKED_ACCOUNTS_SETTINGS_EXPLAIN'      => 'در اینجا می‌توانید برخی امکانات افزونه را تنظیم کنید.',
	'CONF_AJAX'                                 => 'استفاده از AJAX هنگام جابه‌جایی بین حساب‌ها',
	'CONF_AJAX_EXPLAIN'                         => 'با فعال کردن این گزینه، بدون نمایش صفحهٔ «اطلاعات» به‌صورت خودکار هدایت می‌شوید. کاربرانی که مرورگرشان از AJAX پشتیبانی نمی‌کند همچنان آن صفحه را می‌بینند.',
	'CONF_RETURN_TO_INDEX'                      => 'بازگشت به صفحهٔ اصلی هنگام جابه‌جایی بین حساب‌ها',
	'CONF_RETURN_TO_INDEX_EXPLAIN'              => 'اگر این گزینه غیرفعال باشد، پس از جابه‌جایی به همان صفحه بازمی‌گردید.',
	'CONF_PRIVATE_LINKS'                        => 'پیوندهای خصوصی',
	'CONF_PRIVATE_LINKS_EXPLAIN'                => 'با انتخاب «بله»، منوی جابه‌جایی از کاربرانی که اجازهٔ جابه‌جایی بین حساب‌ها را ندارند پنهان می‌شود، حتی اگر حساب پیوندشده داشته باشند. این کار ممکن است خطری امنیتی ایجاد کند. توصیه می‌شود این گزینه غیرفعال بماند.',
	'CONF_PRESERVE_ADMIN_SESSION'               => 'حفظ نشست مدیریت',
	'CONF_PRESERVE_ADMIN_SESSION_EXPLAIN'       => 'اگر این گزینه فعال باشد، مدیری که گذرواژه را قبلاً دوباره وارد کرده است، هنگام جابه‌جایی حساب نیازی به وارد کردن دوبارهٔ آن ندارد. توصیه می‌شود این گزینه غیرفعال بماند.',
	'CONF_PRESERVE_VIEW_ONLINE_SESSION'         => 'حفظ نمایش وضعیت برخط',
	'CONF_PRESERVE_VIEW_ONLINE_SESSION_EXPLAIN' => 'اگر این گزینه فعال باشد و از حسابی با وضعیت برخط پنهان به حساب پیوندشده بروید، وضعیت برخط شما بدون توجه به تنظیم حساب مقصد پنهان می‌ماند.',
	'CONF_MAX_LINKS'                            => 'حداکثر تعداد پیوندها',
	'CONF_MAX_LINKS_EXPLAIN'                    => 'حداکثر تعداد پیوندهای مجاز برای هر حساب. کاهش این مقدار پیوندهای موجود را حذف نمی‌کند. مقدار ۰ برای پیوندهای نامحدود است (پیش‌فرض).',

	// Posting as
	'POSTING_AS'                                => 'ارسال مطلب به نام',

));
