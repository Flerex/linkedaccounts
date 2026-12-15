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
	'LINKED_ACCOUNTS'                           => 'Contas associadas',
	'ADM_LINKED_ACCOUNTS'                       => 'Contas associadas',

	// UCP Management Module
	'LINKED_ACCOUNTS_MANAGEMENT'                => 'Gestão de contas',
	'LINKED_ACCOUNTS_DESCRIPTION'               => 'Aqui podes associar outras contas à conta em que tens sessão iniciada. Assim, podes mudar de conta sem teres de introduzir a palavra-passe de cada vez.',
	'LINK_ACCOUNT'                              => 'Associar conta',
	'ACCOUNT'                                   => 'Conta',
	'LINKED_ON'                                 => 'Data de associação',
	'NO_LINKED_ACCOUNTS'                        => 'Não existem contas associadas.',
	'UNLINK_ACCOUNT'                            => 'Desassociar conta',
	'SUCCESSFUL_UNLINKING'                      => 'As contas foram desassociadas.',

	// UCP Linking Module
	'LINKING_ACCOUNT'                           => 'Associação de contas',
	'ACCOUNT_LINKING_EXPLAIN'                   => 'Introduz os dados de acesso da conta que queres associar.',
	'FIND_ACCOUNT'                              => 'Procurar conta',
	'CURRENT_PASSWORD_EXPLAIN_LINKACCOUNTS'     => 'Introduz a tua palavra-passe actual para confirmar a associação.',
	'EMPTY_FIELDS'                              => 'O nome de utilizador e a palavra-passe são obrigatórios.',
	'INCORRECT_LINKED_ACCOUNT_CREDENTIALS'      => 'Os dados de acesso introduzidos não correspondem a nenhuma conta.',
	'SAME_ACCOUNT'                              => 'Não podes associar uma conta a si própria.',
	'INACTIVE_ACCOUNT'                          => 'A conta que queres associar parece estar inactiva.',
	'BANNED_ACCOUNT'                            => 'A conta que queres associar parece estar banida.',
	'ALREADY_LINKED'                            => 'Esta conta já está associada à tua.',
	'MAX_LINKS_EXCEEDED'                        => 'Atingiste o número máximo de associações permitidas.',

	// Switching process
	'ACCOUNTS_SWITCHED'                         => 'Mudou de conta com sucesso.',
	'INVALID_LINKED_ACCOUNT'                    => 'Não podes mudar para esta conta.',

	// ACP Overview Module
	'ADM_LINKED_ACCOUNTS_OVERVIEW'              => 'Visão geral',
	'ADM_LINKED_ACCOUNTS_OVERVIEW_EXPLAIN'      => 'Nesta secção encontra estatísticas de utilização e uma lista dos utilizadores com contas associadas.',
	'LINKED_ACCOUNTS_COUNT'                     => 'Utilizadores com contas associadas',
	'LINKED_ACCOUNTS_COUNT_EXPLAIN'             => 'Número de contas com pelo menos uma associação.',
	'LINK_COUNT'                                => 'Associações',
	'LINK_COUNT_EXPLAIN'                        => 'Número total de associações criadas.',
	'NO_ACCOUNTS_LINKED'                        => 'Não existem contas com associações.',

	// ACP Management Module
	'ADM_LINKED_ACCOUNTS_MANAGEMENT'            => 'Gerir utilizadores',
	'SELECT_USER'                               => 'Seleccionar utilizador',
	'MANAGING_USER'                             => 'Gestão do utilizador :: %s',
	'ACCOUNT_LINKS'                             => 'Contas associadas',
	'LINK_ACCOUNTS'                             => 'Associar contas',
	'LINK_ACCOUNTS_EXPLAIN'                     => 'Aqui podes criar associações para este utilizador.',
	'SUCCESSFUL_MULTI_LINK_CREATION'            => 'As associações foram criadas.',

	// ACP Settings Module
	'ADM_LINKED_ACCOUNTS_SETTINGS'              => 'Definições',
	'ADM_LINKED_ACCOUNTS_SETTINGS_EXPLAIN'      => 'Aqui podes personalizar algumas funcionalidades da extensão.',
	'CONF_AJAX'                                 => 'Utilizar AJAX na mudança de conta',
	'CONF_AJAX_EXPLAIN'                         => 'Se activares esta opção, és encaminhado automaticamente sem passar pela página «Informação». Os utilizadores sem suporte para AJAX continuarão a passar por essa página.',
	'CONF_RETURN_TO_INDEX'                      => 'Voltar ao índice na mudança de conta',
	'CONF_RETURN_TO_INDEX_EXPLAIN'              => 'Quando esta opção está desactivada, regressas à mesma página depois de mudares de conta.',
	'CONF_PRIVATE_LINKS'                        => 'Associações privadas',
	'CONF_PRIVATE_LINKS_EXPLAIN'                => 'Se seleccionares «Sim», o menu de mudança de conta fica oculto para os utilizadores sem permissão para mudar de conta, mesmo que tenham contas associadas. Isto pode representar um risco de segurança. Recomenda-se que mantenhas a opção desactivada.',
	'CONF_PRESERVE_ADMIN_SESSION'               => 'Manter a sessão de administração',
	'CONF_PRESERVE_ADMIN_SESSION_EXPLAIN'       => 'Se activares esta opção, os administradores que já voltaram a introduzir a palavra-passe não terão de o fazer novamente quando mudarem de conta. Recomenda-se que mantenhas a opção desactivada.',
	'CONF_PRESERVE_VIEW_ONLINE_SESSION'         => 'Manter a visibilidade do estado online',
	'CONF_PRESERVE_VIEW_ONLINE_SESSION_EXPLAIN' => 'Se activares esta opção e mudares de uma conta oculta para uma conta associada, esta também fica oculta, independentemente da sua definição de visibilidade.',
	'CONF_MAX_LINKS'                            => 'Número máximo de associações',
	'CONF_MAX_LINKS_EXPLAIN'                    => 'Número máximo de associações permitido por conta. Reduzir este valor não elimina as associações existentes. Utiliza 0 para permitir um número ilimitado de associações (valor predefinido).',

	// Posting as
	'POSTING_AS'                                => 'Publicar como',

));
