<?php

if (!defined('IN_PHPBB'))
{
	exit;
}

$serbian_locale = require __DIR__ . '/locale.php';
require __DIR__ . '/../' . $serbian_locale . '/common.php';
unset($serbian_locale);
