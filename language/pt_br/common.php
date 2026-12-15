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
	'LINKED_ACCOUNTS'                           => 'Contas vinculadas',
	'ADM_LINKED_ACCOUNTS'                       => 'Contas vinculadas',

	// UCP Management Module
	'LINKED_ACCOUNTS_MANAGEMENT'                => 'Gerenciamento de contas',
	'LINKED_ACCOUNTS_DESCRIPTION'               => 'Aqui você pode vincular outras contas à conta na qual está conectado. Assim, pode alternar entre elas sem precisar digitar a senha toda vez.',
	'LINK_ACCOUNT'                              => 'Vincular conta',
	'ACCOUNT'                                   => 'Conta',
	'LINKED_ON'                                 => 'Data do vínculo',
	'NO_LINKED_ACCOUNTS'                        => 'Não há contas vinculadas.',
	'UNLINK_ACCOUNT'                            => 'Desvincular conta',
	'SUCCESSFUL_UNLINKING'                      => 'As contas foram desvinculadas.',

	// UCP Linking Module
	'LINKING_ACCOUNT'                           => 'Vinculação de contas',
	'ACCOUNT_LINKING_EXPLAIN'                   => 'Informe os dados de acesso da conta que você quer vincular.',
	'FIND_ACCOUNT'                              => 'Procurar conta',
	'CURRENT_PASSWORD_EXPLAIN_LINKACCOUNTS'     => 'Digite sua senha atual para confirmar o vínculo.',
	'EMPTY_FIELDS'                              => 'O nome de usuário e a senha são obrigatórios.',
	'INCORRECT_LINKED_ACCOUNT_CREDENTIALS'      => 'Os dados de acesso informados não correspondem a nenhuma conta.',
	'SAME_ACCOUNT'                              => 'Você não pode vincular uma conta a ela mesma.',
	'INACTIVE_ACCOUNT'                          => 'A conta que você quer vincular parece estar inativa.',
	'BANNED_ACCOUNT'                            => 'A conta que você quer vincular parece estar banida.',
	'ALREADY_LINKED'                            => 'Essa conta já está vinculada à sua.',
	'MAX_LINKS_EXCEEDED'                        => 'Você atingiu o número máximo de vínculos permitidos.',

	// Switching process
	'ACCOUNTS_SWITCHED'                         => 'Conta trocada com sucesso.',
	'INVALID_LINKED_ACCOUNT'                    => 'Você não pode mudar para essa conta.',

	// ACP Overview Module
	'ADM_LINKED_ACCOUNTS_OVERVIEW'              => 'Visão geral',
	'ADM_LINKED_ACCOUNTS_OVERVIEW_EXPLAIN'      => 'Nesta seção, você encontra estatísticas de uso e uma lista dos usuários com contas vinculadas.',
	'LINKED_ACCOUNTS_COUNT'                     => 'Usuários com contas vinculadas',
	'LINKED_ACCOUNTS_COUNT_EXPLAIN'             => 'Número de contas com pelo menos um vínculo.',
	'LINK_COUNT'                                => 'Vínculos',
	'LINK_COUNT_EXPLAIN'                        => 'Número total de vínculos criados.',
	'NO_ACCOUNTS_LINKED'                        => 'Não há contas com vínculos.',

	// ACP Management Module
	'ADM_LINKED_ACCOUNTS_MANAGEMENT'            => 'Gerenciar usuários',
	'SELECT_USER'                               => 'Selecionar usuário',
	'MANAGING_USER'                             => 'Gerenciamento de usuário :: %s',
	'ACCOUNT_LINKS'                             => 'Contas vinculadas',
	'LINK_ACCOUNTS'                             => 'Vincular contas',
	'LINK_ACCOUNTS_EXPLAIN'                     => 'Aqui você pode criar vínculos para este usuário.',
	'SUCCESSFUL_MULTI_LINK_CREATION'            => 'Os vínculos foram criados.',

	// ACP Settings Module
	'ADM_LINKED_ACCOUNTS_SETTINGS'              => 'Configurações',
	'ADM_LINKED_ACCOUNTS_SETTINGS_EXPLAIN'      => 'Aqui você pode personalizar alguns recursos da extensão.',
	'CONF_AJAX'                                 => 'Usar AJAX ao trocar de conta',
	'CONF_AJAX_EXPLAIN'                         => 'Ao ativar esta opção, você será redirecionado automaticamente sem passar pela página “Informação”. Usuários sem suporte a AJAX continuarão passando por essa página.',
	'CONF_RETURN_TO_INDEX'                      => 'Voltar ao índice ao trocar de conta',
	'CONF_RETURN_TO_INDEX_EXPLAIN'              => 'Quando esta opção está desativada, você retorna à mesma página depois de trocar de conta.',
	'CONF_PRIVATE_LINKS'                        => 'Vínculos privados',
	'CONF_PRIVATE_LINKS_EXPLAIN'                => 'Se selecionar “Sim”, o menu de troca de conta ficará oculto para usuários sem permissão para trocar de conta, mesmo que tenham contas vinculadas. Isso pode representar um risco de segurança. Recomendamos deixar essa opção desativada.',
	'CONF_PRESERVE_ADMIN_SESSION'               => 'Manter a sessão de administração',
	'CONF_PRESERVE_ADMIN_SESSION_EXPLAIN'       => 'Quando esta opção está ativa, administradores que já digitaram a senha novamente não precisarão repeti-la ao trocar de conta. Recomendamos deixar essa opção desativada.',
	'CONF_PRESERVE_VIEW_ONLINE_SESSION'         => 'Manter a visibilidade do status online',
	'CONF_PRESERVE_VIEW_ONLINE_SESSION_EXPLAIN' => 'Quando esta opção está ativa, se você trocar de uma conta oculta para uma conta vinculada, ela também ficará oculta, independentemente da configuração de visibilidade dela.',
	'CONF_MAX_LINKS'                            => 'Número máximo de vínculos',
	'CONF_MAX_LINKS_EXPLAIN'                    => 'Número máximo de vínculos permitido por conta. Diminuir este número não exclui vínculos existentes. Use 0 para permitir vínculos ilimitados (padrão).',

	// Posting as
	'POSTING_AS'                                => 'Publicar como',

));
