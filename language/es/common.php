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
	'LINKED_ACCOUNTS'                           => 'Cuentas enlazadas',
	'ADM_LINKED_ACCOUNTS'                       => 'Cuentas enlazadas',

	// UCP Management Module
	'LINKED_ACCOUNTS_MANAGEMENT'                => 'Gestión de cuentas',
	'LINKED_ACCOUNTS_DESCRIPTION'               => 'Desde aquí podrá enlazar otras cuentas a esta. El enlace permitirá cambiar entre distintas cuentas sin tener que escribir la contraseña.',
	'LINK_ACCOUNT'                              => 'Enlazar cuenta',
	'ACCOUNT'                                   => 'Cuenta',
	'LINKED_ON'                                 => 'Enlazada el',
	'NO_LINKED_ACCOUNTS'                        => 'No hay cuentas enlazadas actualmente.',
	'UNLINK_ACCOUNT'                            => 'Desenlazar cuenta',
	'SUCCESSFUL_UNLINKING'                      => 'Cuentas desenlazadas satisfactoriamente.',

	// UCP Linking Module
	'LINKING_ACCOUNT'                           => 'Crear enlace',
	'ACCOUNT_LINKING_EXPLAIN'                   => 'Introduzca los datos de acceso de la cuenta que desea enlazar.',
	'FIND_ACCOUNT'                              => 'Buscar cuentas',
	'CURRENT_PASSWORD_EXPLAIN_LINKACCOUNTS'     => 'Introduzca su contraseña actual para confirmar el enlace.',
	'EMPTY_FIELDS'                              => 'El nombre de usuario y la contraseña no pueden estar vacíos.',
	'INCORRECT_LINKED_ACCOUNT_CREDENTIALS'      => 'Los datos de acceso introducidos no corresponden a ninguna cuenta.',
	'SAME_ACCOUNT'                              => 'No puede enlazar una cuenta consigo misma.',
	'INACTIVE_ACCOUNT'                          => 'La cuenta a la que se intenta vincular parece estar inactiva.',
	'BANNED_ACCOUNT'                            => 'La cuenta a la que se intenta vincular parece estar sancionada.',
	'ALREADY_LINKED'                            => 'Ya estaba enlazado a esa cuenta.',
	'MAX_LINKS_EXCEEDED'                        => 'Ha alcanzado el número máximo de enlaces permitidos.',

	// Switching process
	'ACCOUNTS_SWITCHED'                         => 'Se ha cambiado de cuenta satisfactoriamente.',
	'INVALID_LINKED_ACCOUNT'                    => 'No se ha podido realizar el cambio a esa cuenta.',

	// ACP Overview Module
	'ADM_LINKED_ACCOUNTS_OVERVIEW'              => 'Vista general',
	'ADM_LINKED_ACCOUNTS_OVERVIEW_EXPLAIN'      => 'En esta sección podrá encontrar estadísticas de uso junto con una lista de usuarios con enlaces a otras cuentas.',
	'LINKED_ACCOUNTS_COUNT'                     => 'Usuarios con enlaces',
	'LINKED_ACCOUNTS_COUNT_EXPLAIN'             => 'Número de usuarios que tienen por lo menos un enlace.',
	'LINK_COUNT'                                => 'Enlaces',
	'LINK_COUNT_EXPLAIN'                        => 'Número de enlaces creados en total.',
	'NO_ACCOUNTS_LINKED'                        => 'No hay usuarios que tengan enlaces.',

	// ACP Management Module
	'ADM_LINKED_ACCOUNTS_MANAGEMENT'            => 'Gestionar usuarios',
	'SELECT_USER'                               => 'Seleccionar usuario',
	'MANAGING_USER'                             => 'Gestión de usuario :: %s',
	'ACCOUNT_LINKS'                             => 'Enlaces de la cuenta',
	'LINK_ACCOUNTS'                             => 'Enlazar cuentas',
	'LINK_ACCOUNTS_EXPLAIN'                     => 'Aquí puede crear enlaces para este usuario.',
	'SUCCESSFUL_MULTI_LINK_CREATION'            => 'Enlaces creados satisfactoriamente.',

	// ACP Settings Module
	'ADM_LINKED_ACCOUNTS_SETTINGS'              => 'Configuración',
	'ADM_LINKED_ACCOUNTS_SETTINGS_EXPLAIN'      => 'Aquí puede personalizar algunas funciones de la extensión.',
	'CONF_AJAX'                                 => 'Utilizar AJAX al cambiar de cuenta',
	'CONF_AJAX_EXPLAIN'                         => 'Si activa esta opción, se le redirigirá automáticamente sin pasar por la página «Información». Los usuarios sin compatibilidad con AJAX seguirán pasando por esa página.',
	'CONF_RETURN_TO_INDEX'                      => 'Volver al índice al cambiar de cuenta',
	'CONF_RETURN_TO_INDEX_EXPLAIN'              => 'Si desactiva esta opción, volverá a la misma página al cambiar de cuenta.',
	'CONF_PRIVATE_LINKS'                        => 'Enlaces privados',
	'CONF_PRIVATE_LINKS_EXPLAIN'                => 'Marcar esta opción como “sí” ocultará el menú de cambio de cuenta cuando un usuario no tiene permisos para cambiar de cuenta, incluso si la cuenta tiene actualmente enlaces. Esto puede llegar a ser un problema de seguridad y se recomienda dejarlo desactivado.',
	'CONF_PRESERVE_ADMIN_SESSION'               => 'Mantener la sesión de administración',
	'CONF_PRESERVE_ADMIN_SESSION_EXPLAIN'       => 'Con esta opción activa, si un administrador ya ha escrito de nuevo su contraseña para acceder al PCA, no se le preguntará de nuevo. Se recomienda mantener esta opción desactivada.',
	'CONF_PRESERVE_VIEW_ONLINE_SESSION'         => 'Conservar visibilidad de en línea',
	'CONF_PRESERVE_VIEW_ONLINE_SESSION_EXPLAIN' => 'Cuando esta opción está activada, si una cuenta está oculta y se cambia a otra, esta última permanecerá oculta, independientemente de su propia configuración.',
	'CONF_MAX_LINKS'                            => 'Número máximo de enlaces',
	'CONF_MAX_LINKS_EXPLAIN'                    => 'Número máximo de enlaces permitidos por cuenta. Reducir este número no elimina los enlaces existentes. Introduzca 0 para permitir enlaces ilimitados (valor predeterminado).',

	// Posting as
	'POSTING_AS'                                => 'Publicar como',

));
