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
	'LINKED_ACCOUNTS'                           => 'חשבונות מקושרים',
	'ADM_LINKED_ACCOUNTS'                       => 'חשבונות מקושרים',

	// UCP Management Module
	'LINKED_ACCOUNTS_MANAGEMENT'                => 'ניהול חשבונות',
	'LINKED_ACCOUNTS_DESCRIPTION'               => 'כאן אפשר לקשר חשבונות נוספים לחשבון שמחובר כעת. לאחר הקישור אפשר לעבור ביניהם בלי להזין את הסיסמה בכל פעם.',
	'LINK_ACCOUNT'                              => 'קישור חשבון',
	'ACCOUNT'                                   => 'חשבון',
	'LINKED_ON'                                 => 'תאריך הקישור',
	'NO_LINKED_ACCOUNTS'                        => 'אין חשבונות מקושרים.',
	'UNLINK_ACCOUNT'                            => 'ביטול קישור החשבון',
	'SUCCESSFUL_UNLINKING'                      => 'הקישור בין החשבונות בוטל.',

	// UCP Linking Module
	'LINKING_ACCOUNT'                           => 'קישור חשבונות',
	'ACCOUNT_LINKING_EXPLAIN'                   => 'יש להזין את פרטי ההתחברות של החשבון שרוצים לקשר.',
	'FIND_ACCOUNT'                              => 'חיפוש חשבון',
	'CURRENT_PASSWORD_EXPLAIN_LINKACCOUNTS'     => 'יש להזין את הסיסמה הנוכחית כדי לאשר את הקישור.',
	'EMPTY_FIELDS'                              => 'יש להזין שם משתמש וסיסמה.',
	'INCORRECT_LINKED_ACCOUNT_CREDENTIALS'      => 'פרטי ההתחברות שהוזנו אינם תואמים לשום חשבון.',
	'SAME_ACCOUNT'                              => 'לא ניתן לקשר חשבון לעצמו.',
	'INACTIVE_ACCOUNT'                          => 'נראה שהחשבון המיועד לקישור אינו פעיל.',
	'BANNED_ACCOUNT'                            => 'נראה שהחשבון המיועד לקישור חסום.',
	'ALREADY_LINKED'                            => 'החשבון הזה כבר מקושר לחשבון שלך.',
	'MAX_LINKS_EXCEEDED'                        => 'הגעת למספר הקישורים המרבי.',

	// Switching process
	'ACCOUNTS_SWITCHED'                         => 'המעבר לחשבון הושלם.',
	'INVALID_LINKED_ACCOUNT'                    => 'אין אפשרות לעבור לחשבון הזה.',

	// ACP Overview Module
	'ADM_LINKED_ACCOUNTS_OVERVIEW'              => 'סקירה כללית',
	'ADM_LINKED_ACCOUNTS_OVERVIEW_EXPLAIN'      => 'כאן מוצגים נתוני השימוש ורשימת המשתמשים עם חשבונות מקושרים.',
	'LINKED_ACCOUNTS_COUNT'                     => 'משתמשים עם חשבונות מקושרים',
	'LINKED_ACCOUNTS_COUNT_EXPLAIN'             => 'מספר החשבונות שיש להם לפחות קישור אחד.',
	'LINK_COUNT'                                => 'קישורים',
	'LINK_COUNT_EXPLAIN'                        => 'המספר הכולל של הקישורים שנוצרו.',
	'NO_ACCOUNTS_LINKED'                        => 'אין חשבונות שיש להם קישורים.',

	// ACP Management Module
	'ADM_LINKED_ACCOUNTS_MANAGEMENT'            => 'ניהול משתמשים',
	'SELECT_USER'                               => 'בחירת משתמש',
	'MANAGING_USER'                             => 'ניהול משתמש :: %s',
	'ACCOUNT_LINKS'                             => 'חשבונות מקושרים',
	'LINK_ACCOUNTS'                             => 'קישור חשבונות',
	'LINK_ACCOUNTS_EXPLAIN'                     => 'כאן אפשר לקשר חשבונות עבור המשתמש הזה.',
	'SUCCESSFUL_MULTI_LINK_CREATION'            => 'הקישורים נוצרו בהצלחה.',

	// ACP Settings Module
	'ADM_LINKED_ACCOUNTS_SETTINGS'              => 'הגדרות',
	'ADM_LINKED_ACCOUNTS_SETTINGS_EXPLAIN'      => 'כאן אפשר להתאים חלק מתכונות ההרחבה.',
	'CONF_AJAX'                                 => 'שימוש ב־AJAX במעבר בין חשבונות',
	'CONF_AJAX_EXPLAIN'                         => 'כאשר אפשרות זו פעילה, המערכת תעביר אותך אוטומטית בלי להציג את הדף „מידע”. משתמשים שאין להם תמיכה ב־AJAX עדיין יעברו דרך הדף הזה.',
	'CONF_RETURN_TO_INDEX'                      => 'חזרה לדף הראשי במעבר בין חשבונות',
	'CONF_RETURN_TO_INDEX_EXPLAIN'              => 'כאשר אפשרות זו כבויה, לאחר המעבר לחשבון אחר חוזרים לאותו דף.',
	'CONF_PRIVATE_LINKS'                        => 'קישורים פרטיים',
	'CONF_PRIVATE_LINKS_EXPLAIN'                => 'בחירה ב„כן” מסתירה את תפריט המעבר ממשתמשים שאין להם הרשאה לעבור בין חשבונות, גם אם יש להם חשבונות מקושרים. הדבר עלול להוות סיכון לאבטחה. מומלץ להשאיר אפשרות זו כבויה.',
	'CONF_PRESERVE_ADMIN_SESSION'               => 'שמירה על חיבור הניהול',
	'CONF_PRESERVE_ADMIN_SESSION_EXPLAIN'       => 'כאשר אפשרות זו פעילה, מנהל שכבר הזין מחדש את סיסמתו לא יידרש להזין אותה שוב במעבר בין חשבונות. מומלץ להשאיר אפשרות זו כבויה.',
	'CONF_PRESERVE_VIEW_ONLINE_SESSION'         => 'שמירה על נראות מצב החיבור',
	'CONF_PRESERVE_VIEW_ONLINE_SESSION_EXPLAIN' => 'כאשר אפשרות זו פעילה, מצב החיבור יישאר מוסתר במעבר מחשבון מוסתר לחשבון מקושר, ללא תלות בהגדרה של החשבון החדש.',
	'CONF_MAX_LINKS'                            => 'מספר הקישורים המרבי',
	'CONF_MAX_LINKS_EXPLAIN'                    => 'מספר הקישורים המרבי המותר לכל חשבון. הקטנת הערך אינה מוחקת קישורים קיימים. הערך 0 מאפשר קישורים ללא הגבלה (ברירת המחדל).',

	// Posting as
	'POSTING_AS'                                => 'פרסום בשם',

));
