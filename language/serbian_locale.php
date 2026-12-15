<?php

if (!defined('IN_PHPBB'))
{
	exit;
}

global $phpbb_root_path;

// Both official Serbian packs use the "sr" directory. Their native names use different scripts.
$serbian_iso_path = ($phpbb_root_path ?? './') . 'language/sr/iso.txt';
$serbian_iso = is_readable($serbian_iso_path) ? file($serbian_iso_path) : array();
$serbian_native_name = trim($serbian_iso[1] ?? '');
$serbian_uses_cyrillic = $serbian_native_name === '' || preg_match('/\p{Cyrillic}/u', $serbian_native_name) === 1;
unset($serbian_iso_path, $serbian_iso, $serbian_native_name);

return $serbian_uses_cyrillic ? 'sr-cyrl' : 'sr-latin';
