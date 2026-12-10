<?php
/**
 * Localized data
 *
 * @copyright Copyright (c) 2010-2026 Combodo SARL
 * @license	http://opensource.org/licenses/AGPL-3.0
 *
 * This file is part of iTop.
 *
 * iTop is free software; you can redistribute it and/or modify
 * it under the terms of the GNU Affero General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 * iTop is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU Affero General Public License for more details.
 *
 * You should have received a copy of the GNU Affero General Public License
 * along with iTop. If not, see <http://www.gnu.org/licenses/>
 */

Dict::Add('PT BR', 'Brazilian', 'Brazilian', array(

	// Dictionary entries go here
	'Class:MailInboxStandard' => 'Caixa de correio IMAP',
	'Class:MailInboxStandard+' => 'Origem dos e-mails recebidos',
	'Class:MailInboxStandard/Attribute:behavior' => 'Comportamento ao processar um e-mail',
	'Class:MailInboxStandard/Attribute:behavior/Value:create_only' => 'Criar novos tickets',
	'Class:MailInboxStandard/Attribute:behavior/Value:update_only' => 'Atualizar tickets existentes',
	'Class:MailInboxStandard/Attribute:behavior/Value:both' => 'Criar ou atualizar tickets',

	'Class:MailInboxStandard/Attribute:email_storage' => 'Após processar o e-mail',
	'Class:MailInboxStandard/Attribute:email_storage+' => 'Ação a executar após processar o e-mail. Para melhor desempenho: se pretender arquivar, recomenda-se mover os e-mails processados com sucesso para outra pasta.',
	'Class:MailInboxStandard/Attribute:email_storage/Value:keep' => 'Manter na mesma pasta',
	'Class:MailInboxStandard/Attribute:email_storage/Value:delete' => 'Eliminar imediatamente',
	'Class:MailInboxStandard/Attribute:email_storage/Value:move' => 'Mover para outra pasta',

	'Class:MailInboxStandard/Attribute:target_class' => 'Classe do ticket',
	'Class:MailInboxStandard/Attribute:target_class/Value:Incident' => 'Incidente',
	'Class:MailInboxStandard/Attribute:target_class/Value:UserRequest' => 'Pedido de utilizador',
	'Class:MailInboxStandard/Attribute:target_class/Value:Change' => 'Alteração',
	'Class:MailInboxStandard/Attribute:target_class/Value:Change+' => '',
	'Class:MailInboxStandard/Attribute:target_class/Value:RoutineChange' => 'Alteração de rotina',
	'Class:MailInboxStandard/Attribute:target_class/Value:RoutineChange+' => '',
	'Class:MailInboxStandard/Attribute:target_class/Value:NormalChange' => 'Alteração normal',
	'Class:MailInboxStandard/Attribute:target_class/Value:NormalChange+' => '',
	'Class:MailInboxStandard/Attribute:target_class/Value:EmergencyChange' => 'Alteração de emergência',
	'Class:MailInboxStandard/Attribute:target_class/Value:EmergencyChange+' => '',
	'Class:MailInboxStandard/Attribute:target_class/Value:Problem' => 'Problema',
	'Class:MailInboxStandard/Attribute:target_class/Value:Problem+' => '',
	'Class:MailInboxStandard/Attribute:debug_trace' => 'Rasto de depuração',
	'Class:MailInboxStandard/Attribute:debug_trace+' => '',
	'Class:MailInboxStandard/Attribute:target_folder' => 'Pasta de destino',
	'Class:MailInboxStandard/Attribute:target_folder+' => 'O e-mail será movido (protocolo IMAP) para esta pasta de destino após ser processado. Não se esqueça de atualizar a opção "Após processar o e-mail" para "Mover para outra pasta".',

	'Class:MailInboxStandard/Attribute:attcode_description' => 'Atributo de descrição',
	'Class:MailInboxStandard/Attribute:attcode_description+' => 'Código do atributo da classe de destino que deve receber a descrição inicial do ticket. Por defeito: "description" se deixado vazio.',
	'Class:MailInboxStandard/Attribute:attcode_caselog' => 'Atributo do diário (case log)',
	'Class:MailInboxStandard/Attribute:attcode_caselog+' => 'Código do atributo da classe de destino (diário) que deve receber as novas entradas ao criar e/ou atualizar o ticket. Por defeito: "public_log" se deixado vazio ou inválido.',
	'Class:MailInboxStandard/Attribute:caselog_entry_on_create' => 'Adicionar entrada no log do caso ao criar',
	'Class:MailInboxStandard/Attribute:caselog_entry_on_create+' => 'Indica se, além da descrição, uma entrada inicial no log do caso (consulte "Atributo do log do caso") também deve ser adicionada quando o ticket for criado.',

	'Class:MailInboxStandard/Attribute:ticket_default_values' => 'Valores predefinidos para o novo ticket',
	'Class:MailInboxStandard/Attribute:ticket_default_title' => 'Título predefinido (se o assunto estiver vazio)',
	'Class:MailInboxStandard/Attribute:title_pattern+' => 'Padrão a procurar no assunto',
	'Class:MailInboxStandard/Attribute:title_pattern' => 'Padrão do título',
	'Class:MailInboxStandard/Attribute:title_pattern?' => 'Use sintaxe PCRE, incluindo delimitadores de início e fim, para especificar o aspeto da referência do ticket (padrão), para que os e-mails possam ser associados a tickets.',
	'MailInbox:TitlePatternWarning' => 'Confie apenas em um padrão que corresponda a um identificador aleatório e impossível de adivinhar: qualquer pessoa que possa enviar um e-mail para esta caixa e adivinhe uma referência válida pode adicionar uma mensagem ao ticket. Uma referência sequencial como R-123456 é previsível.',

	'Class:MailInboxStandard/Attribute:title_pattern_ignore_patterns' => 'Ignorar padrões no assunto (padrões de expressão regular, um por linha)',

	'Class:MailInboxStandard/Attribute:stimuli' => 'Estímulos a aplicar na atualização',
	'Class:MailInboxStandard/Attribute:stimuli+' => 'Aplicar um estímulo quando o ticket estiver num determinado estado',
	'Class:MailInboxStandard/Attribute:stimuli?' => 'Uma lista de codigo_estado:codigo_estimulo (um por linha) para definir o estímulo a aplicar (apenas após atualizar um ticket existente), para o estado indicado do ticket. Isto é útil, por exemplo, para reatribuir automaticamente um ticket que esteja no estado "pendente". Use o formato <codigo_estado>:<codigo_estimulo>',
	'Class:MailInboxStandard/Attribute:ticket_update_values' => 'Valores para o ticket atualizado',
	'Class:MailInboxStandard/Attribute:ticket_update_values+' => 'Valores aplicados a um ticket existente quando é atualizado por um e-mail recebido (um codigo_atributo:valor por linha). Podem ser usados marcadores como $mail->subject$, $sender->name$, $this->ref$ e $current_datetime$.',
	'Class:MailInboxStandard/Attribute:stimuli_on_create' => 'Estímulos a aplicar na criação',
	'Class:MailInboxStandard/Attribute:stimuli_on_create+' => 'Aplicar um estímulo logo após a criação de um ticket, quando estiver num determinado estado',
	'Class:MailInboxStandard/Attribute:stimuli_on_create?' => 'Uma lista de codigo_estado:codigo_estimulo (um por linha) para definir o estímulo a aplicar (apenas após a criação de um novo ticket), para o estado dado do ticket. Útil, por exemplo, para atribuir automaticamente um novo ticket. Use o formato <codigo_estado>:<codigo_estimulo>',
	'MailInbox:Error:StimuliInvalidLine' => '%1$s: a linha "%2$s" é inválida. Use o formato <código_do_estado>:<código_do_estímulo>.',
	'MailInbox:Error:StimuliUnknownState' => '%1$s: "%2$s" não é um estado da classe de destino "%3$s". Estados válidos: %4$s.',
	'MailInbox:Error:StimuliUnknownStimulus' => '%1$s: "%2$s" não é um estímulo da classe de destino "%3$s". Estímulos válidos: %4$s.',
	'MailInbox:Error:StimuliNoTransition' => '%1$s: o estímulo "%2$s" não pode ser aplicado no estado "%3$s" da classe de destino "%4$s".',
	'MailInbox:Error:StimuliDuplicateState' => '%1$s: o estado "%2$s" está configurado mais de uma vez.',


	'Class:MailInboxStandard/Attribute:trace' => 'Rasto de depuração',
	'Class:MailInboxStandard/Attribute:trace/Value:yes' => 'Sim',
	'Class:MailInboxStandard/Attribute:trace/Value:no' => 'Não',

	'Class:MailInboxStandard/Attribute:debug_log' => 'Registo de depuração',

	'Class:MailInboxStandard/Attribute:error_behavior' => 'Comportamento quando ocorre um erro durante o processamento',
	'Class:MailInboxStandard/Attribute:error_behavior/Value:delete' => 'Eliminar a mensagem da caixa de correio',
	'Class:MailInboxStandard/Attribute:error_behavior/Value:mark_as_error' => 'Marcar como erro',
	'Class:MailInboxStandard/Attribute:notify_errors_to' => 'Contactos a notificar em caso de erro',
	'Class:MailInboxStandard/Attribute:notify_errors_to+' => 'Consulta OQL que devolve a(s) Pessoa(s) (ex. "SELECT Person WHERE email = \'admin@example.com\'") para quem os e-mails em erro serão reencaminhados.',
	'Class:MailInboxStandard/Attribute:notify_from' => 'Endereço de remetente',

	'Class:MailInboxStandard/Attribute:mail_aliases' => 'Aliases de e-mail',
	'Class:MailInboxStandard/Attribute:mail_aliases+' => 'Aliases de e-mail: um por linha. São permitidos padrões de expressão regular.',

	'Class:MailInboxStandard/Attribute:authentication_results_authserv_id' => 'ID do servidor Authentication-Results de confiança',
	'Class:MailInboxStandard/Attribute:authentication_results_authserv_id+' => 'Nome de anfitrião (authserv-id) do servidor de correio que realmente autentica o correio recebido para esta caixa de correio (ex. "mx.google.com"). Se definido, as verificações SPF/DKIM (usadas para confiar no endereço do remetente) apenas consideram o cabeçalho "Authentication-Results" adicionado por este servidor, ignorando qualquer outra ocorrência, que de outra forma poderia ser falsificada pelo remetente. Deixe vazio para confiar na primeira ocorrência encontrada (comportamento anterior).',

	'Class:MailInboxStandard/Attribute:oauth_provider' => 'Fornecedor OAuth',
	'Class:MailInboxStandard/Attribute:oauth_provider+' => '',
	'Class:MailInboxStandard/Attribute:oauth_client_id' => 'Cliente OAuth',
	'Class:MailInboxStandard/Attribute:oauth_client_id+' => '',

	// Política: Critérios de anexos
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_image_min_width' => 'Largura mín. (px)',
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_image_min_width+' => 'Largura mínima da imagem (px). Deve ser pelo menos 1. As imagens demasiado pequenas não serão processadas.',
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_image_max_width' => 'Largura máx. (px)',
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_image_max_width+' => 'Largura máxima da imagem (px). Defina como 0 para aceitar qualquer largura. Se a extensão php-gd estiver instalada, as imagens maiores serão redimensionadas. Caso contrário, não serão processadas.',
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_image_min_height' => 'Altura mín. (px)',
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_image_min_height+' => 'Altura mínima (px). Deve ser pelo menos 1.',
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_image_max_height' => 'Altura máx. (px)',
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_image_max_height+' => 'Altura máxima (px). Defina como 0 para aceitar qualquer altura. Se a extensão php-gd estiver instalada, as imagens maiores serão redimensionadas. Caso contrário, não serão processadas.',

	'Class:MailInboxStandard/Attribute:step_attachment_criteria_exclude_mimetypes' => 'Excluir tipos MIME',
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_exclude_mimetypes+' => 'Os anexos destes tipos MIME não serão processados. Especifique um por linha.',

	// Autenticação do remetente (SPF/DKIM/DMARC)
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_failures' => 'Resultados de autenticação considerados falha',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_failures+' => 'Resultados comunicados pelo servidor de correio recetor (Authentication-Results) pelos quais não se confia no remetente. Se algum for detetado, é aplicado o comportamento configurado e nenhum passo seguinte confia no endereço do remetente (p. ex. para identificar o requerente). Aplica-se apenas se esta política não estiver inativa.',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_failures/Value:spf_fail' => 'SPF: fail',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_failures/Value:spf_softfail' => 'SPF: softfail',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_failures/Value:dkim_fail' => 'DKIM: fail',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_failures/Value:dkim_softfail' => 'DKIM: softfail',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_failures/Value:dkim_permerror' => 'DKIM: erro permanente',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_failures/Value:dmarc_fail' => 'DMARC: fail',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_behavior' => 'Comportamento em caso de infração',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_behavior/Value:delete' => 'Eliminar a mensagem da caixa de correio',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_behavior/Value:do_nothing' => 'Não fazer nada',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_behavior/Value:inactive' => 'Inativo',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_behavior/Value:mark_as_undesired' => 'Marcar como indesejado / Manter o e-mail temporariamente',

	// Política: e-mail demasiado grande
	'Class:MailInboxStandard/Attribute:policy_mail_size_too_big_behavior' => 'Comportamento em caso de infração',
	'Class:MailInboxStandard/Attribute:policy_mail_size_too_big_behavior/Value:delete' => 'Eliminar a mensagem da caixa de correio',
	'Class:MailInboxStandard/Attribute:policy_mail_size_too_big_behavior/Value:do_nothing' => 'Não fazer nada',
	'Class:MailInboxStandard/Attribute:policy_mail_size_too_big_behavior/Value:inactive' => 'Inativo',
	'Class:MailInboxStandard/Attribute:policy_mail_size_too_big_behavior/Value:mark_as_undesired' => 'Marcar como indesejado / Manter o e-mail temporariamente',
	'Class:MailInboxStandard/Attribute:policy_mail_size_too_big_max_size_MB' => 'Tamanho máx. (MB)',
	'Error:MailInboxStandard/Attribute:policy_mail_size_too_big_max_size_MB+' => 'Tamanho máximo do e-mail e dos seus anexos. E-mails maiores não serão processados. Defina como 0 para desativar.',
	'Class:MailInboxStandard/Attribute:policy_attachment_max_size_behavior' => 'Comportamento em caso de infração',
	'Class:MailInboxStandard/Attribute:policy_attachment_max_size_behavior/Value:delete' => 'Eliminar a mensagem da caixa de correio',
	'Class:MailInboxStandard/Attribute:policy_attachment_max_size_behavior/Value:do_nothing' => 'Não fazer nada',
	'Class:MailInboxStandard/Attribute:policy_attachment_max_size_behavior/Value:fallback_ignore_large_attachments' => 'Alternativa: ignorar anexos grandes',
	'Class:MailInboxStandard/Attribute:policy_attachment_max_size_behavior/Value:inactive' => 'Inativo',
	'Class:MailInboxStandard/Attribute:policy_attachment_max_size_behavior/Value:mark_as_undesired' => 'Marcar como indesejado / Manter o e-mail temporariamente',
	'Class:MailInboxStandard/Attribute:policy_attachment_max_size_max_size_MB' => 'Tamanho máx. de um anexo (MB)',
	'Class:MailInboxStandard/Attribute:policy_attachment_max_size_max_size_MB+' => 'Tamanho máximo de cada anexo individual. Anexos maiores são tratados de acordo com o comportamento. Defina como 0 para desativar.',

	// Política: anexo - tipo MIME proibido
	'Class:MailInboxStandard/Attribute:policy_attachment_forbidden_mimetype_behavior' => 'Comportamento em caso de infração',
	'Class:MailInboxStandard/Attribute:policy_attachment_forbidden_mimetype_behavior/Value:fallback_ignore_forbidden_attachments' => 'Alternativa: ignorar anexos proibidos',
	'Class:MailInboxStandard/Attribute:policy_attachment_forbidden_mimetype_behavior/Value:delete' => 'Eliminar a mensagem da caixa de correio',
	'Class:MailInboxStandard/Attribute:policy_attachment_forbidden_mimetype_behavior/Value:do_nothing' => 'Não fazer nada',
	'Class:MailInboxStandard/Attribute:policy_attachment_forbidden_mimetype_behavior/Value:inactive' => 'Inativo',
	'Class:MailInboxStandard/Attribute:policy_attachment_forbidden_mimetype_behavior/Value:mark_as_undesired' => 'Marcar como indesejado / Manter o e-mail temporariamente',
	'Class:MailInboxStandard/Attribute:policy_attachment_forbidden_mimetype_mimetypes' => 'Tipos MIME (um por linha)',

	// Política: sem assunto
	'Class:MailInboxStandard/Attribute:policy_no_subject_behavior' => 'Comportamento em caso de infração',
	'Class:MailInboxStandard/Attribute:policy_no_subject_behavior/Value:fallback_default_subject' => 'Alternativa: usar assunto predefinido',
	'Class:MailInboxStandard/Attribute:policy_no_subject_behavior/Value:delete' => 'Eliminar a mensagem da caixa de correio',
	'Class:MailInboxStandard/Attribute:policy_no_subject_behavior/Value:do_nothing' => 'Não fazer nada',
	'Class:MailInboxStandard/Attribute:policy_no_subject_behavior/Value:inactive' => 'Inativo',
	'Class:MailInboxStandard/Attribute:policy_no_subject_behavior/Value:mark_as_undesired' => 'Marcar como indesejado / Manter o e-mail temporariamente',
	'Class:MailInboxStandard/Attribute:policy_no_subject_default_value' => 'Assunto predefinido',

	// Política: remetente desconhecido
	'Class:MailInboxStandard/Attribute:policy_unknown_caller_behavior' => 'Comportamento em caso de infração',
	'Class:MailInboxStandard/Attribute:policy_unknown_caller_behavior/Value:fallback_create_person' => 'Alternativa: criar pessoa',
	'Class:MailInboxStandard/Attribute:policy_unknown_caller_behavior/Value:delete' => 'Eliminar a mensagem da caixa de correio',
	'Class:MailInboxStandard/Attribute:policy_unknown_caller_behavior/Value:mark_as_undesired' => 'Marcar como indesejado / Manter o e-mail temporariamente',
	'Class:MailInboxStandard/Attribute:policy_unknown_caller_default_values' => 'Valores predefinidos para a nova pessoa (um por linha, exemplo: org_id:1)',

	// Política: outros destinatários
	'Class:MailInboxStandard/Attribute:policy_other_recipients_behavior' => 'Comportamento em caso de infração',
	'Class:MailInboxStandard/Attribute:policy_other_recipients_behavior/Value:fallback_add_existing_other_contacts' => 'Alternativa: associar apenas contactos existentes',
	'Class:MailInboxStandard/Attribute:policy_other_recipients_behavior/Value:fallback_add_other_contacts' => 'Alternativa: associar sempre o contacto, criando-o se necessário',
	'Class:MailInboxStandard/Attribute:policy_other_recipients_behavior/Value:fallback_ignore_other_contacts' => 'Alternativa: ignorar todos os outros contactos',
	'Class:MailInboxStandard/Attribute:policy_other_recipients_behavior/Value:delete' => 'Eliminar a mensagem da caixa de correio',
	'Class:MailInboxStandard/Attribute:policy_other_recipients_behavior/Value:do_nothing' => 'Não fazer nada',
	'Class:MailInboxStandard/Attribute:policy_other_recipients_behavior/Value:inactive' => 'Inativo',
	'Class:MailInboxStandard/Attribute:policy_other_recipients_behavior/Value:mark_as_undesired' => 'Marcar como indesejado / Manter o e-mail temporariamente',
	'Class:MailInboxStandard/Attribute:policy_other_recipients_default_values' => 'Valores predefinidos para a nova pessoa (um por linha, exemplo: org_id:1)',

	// Política: ticket fechado
	'Class:MailInboxStandard/Attribute:policy_ticket_closed_behavior' => 'Comportamento em caso de infração',
	'Class:MailInboxStandard/Attribute:policy_ticket_closed_behavior+' => 'Nota: por defeito, os tickets fechados não podem ser reabertos. Isto requer alterações ao modelo de dados.',
	'Class:MailInboxStandard/Attribute:policy_ticket_closed_behavior/Value:fallback_reopen' => 'Alternativa: reabrir ticket',
	'Class:MailInboxStandard/Attribute:policy_ticket_closed_behavior/Value:delete' => 'Eliminar a mensagem da caixa de correio',
	'Class:MailInboxStandard/Attribute:policy_ticket_closed_behavior/Value:do_nothing' => 'Não fazer nada',
	'Class:MailInboxStandard/Attribute:policy_ticket_closed_behavior/Value:inactive' => 'Inativo',
	'Class:MailInboxStandard/Attribute:policy_ticket_closed_behavior/Value:mark_as_undesired' => 'Marcar como indesejado / Manter o e-mail temporariamente',

	// Política: ticket resolvido
	'Class:MailInboxStandard/Attribute:policy_ticket_resolved_behavior' => 'Comportamento em caso de infração',
	'Class:MailInboxStandard/Attribute:policy_ticket_resolved_behavior/Value:fallback_reopen' => 'Alternativa: reabrir ticket',
	'Class:MailInboxStandard/Attribute:policy_ticket_resolved_behavior/Value:delete' => 'Eliminar a mensagem da caixa de correio',
	'Class:MailInboxStandard/Attribute:policy_ticket_resolved_behavior/Value:do_nothing' => 'Não fazer nada',
	'Class:MailInboxStandard/Attribute:policy_ticket_resolved_behavior/Value:inactive' => 'Inativo',
	'Class:MailInboxStandard/Attribute:policy_ticket_resolved_behavior/Value:mark_as_undesired' => 'Marcar como indesejado / Manter o e-mail temporariamente',

	// Política: ticket desconhecido
	'Class:MailInboxStandard/Attribute:policy_ticket_unknown_behavior' => 'Comportamento em caso de infração',
	'Class:MailInboxStandard/Attribute:policy_ticket_unknown_behavior/Value:delete' => 'Eliminar a mensagem da caixa de correio',
	'Class:MailInboxStandard/Attribute:policy_ticket_unknown_behavior/Value:do_nothing' => 'Não fazer nada',
	'Class:MailInboxStandard/Attribute:policy_ticket_unknown_behavior/Value:inactive' => 'Inativo',
	'Class:MailInboxStandard/Attribute:policy_ticket_unknown_behavior/Value:mark_as_undesired' => 'Marcar como indesejado / Manter o e-mail temporariamente',

	// Política: padrões de título indesejados
	'Class:MailInboxStandard/Attribute:policy_undesired_pattern_behavior' => 'Comportamento em caso de infração',
	'Class:MailInboxStandard/Attribute:policy_undesired_pattern_behavior/Value:delete' => 'Eliminar a mensagem da caixa de correio',
	'Class:MailInboxStandard/Attribute:policy_undesired_pattern_behavior/Value:do_nothing' => 'Não fazer nada',
	'Class:MailInboxStandard/Attribute:policy_undesired_pattern_behavior/Value:inactive' => 'Inativo',
	'Class:MailInboxStandard/Attribute:policy_undesired_pattern_behavior/Value:mark_as_undesired' => 'Marcar como indesejado / Manter o e-mail temporariamente',
	'Class:MailInboxStandard/Attribute:policy_undesired_pattern_patterns' => 'Padrões indesejados no assunto (padrões de expressão regular, um por linha)',


	// Política: remover partes do título
	'Class:MailInboxStandard/Attribute:policy_remove_pattern_behavior' => 'Remover padrões do assunto',
	'Class:MailInboxStandard/Attribute:policy_remove_pattern_behavior/Value:do_nothing' => 'Não fazer nada',
	'Class:MailInboxStandard/Attribute:policy_remove_pattern_behavior/Value:inactive' => 'Inativo',
	'Class:MailInboxStandard/Attribute:policy_remove_pattern_behavior/Value:fallback_remove' => 'Remover parte(s) do assunto',
	'Class:MailInboxStandard/Attribute:policy_remove_pattern_patterns' => 'Padrões a remover do assunto (padrões de expressão regular, um por linha)',

	// Política: o remetente deve ser o mesmo do ticket original
	'Class:MailInboxStandard/Attribute:policy_other_email_caller_than_ticket_caller_behavior' => 'Comportamento em caso de infração',
	'Class:MailInboxStandard/Attribute:policy_other_email_caller_than_ticket_caller_behavior/Value:delete' => 'Eliminar a mensagem da caixa de correio',
	'Class:MailInboxStandard/Attribute:policy_other_email_caller_than_ticket_caller_behavior/Value:do_nothing' => 'Não fazer nada',
	'Class:MailInboxStandard/Attribute:policy_other_email_caller_than_ticket_caller_behavior/Value:inactive' => 'Inativo',
	'Class:MailInboxStandard/Attribute:policy_other_email_caller_than_ticket_caller_behavior/Value:mark_as_undesired' => 'Marcar como indesejado / Manter o e-mail temporariamente',

	// Política: resposta automática
	'Class:MailInboxStandard/Attribute:policy_autoreply_behavior' => 'Comportamento em caso de infração',
	'Class:MailInboxStandard/Attribute:policy_autoreply_behavior/Value:delete' => 'Eliminar a mensagem da caixa de correio',
	'Class:MailInboxStandard/Attribute:policy_autoreply_behavior/Value:do_nothing' => 'Não fazer nada',
	'Class:MailInboxStandard/Attribute:policy_autoreply_behavior/Value:inactive' => 'Inativo',
	'Class:MailInboxStandard/Attribute:policy_autoreply_behavior/Value:mark_as_undesired' => 'Marcar como indesejado / Manter o e-mail temporariamente',

	// Política: relatório de não entrega
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_behavior' => 'Comportamento em caso de infração',
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_behavior/Value:delete' => 'Eliminar a mensagem da caixa de correio',
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_behavior/Value:do_nothing' => 'Não fazer nada',
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_behavior/Value:inactive' => 'Inativo',
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_behavior/Value:mark_as_undesired' => 'Marcar como indesejado',
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_mark_caller_as_inactive' => 'Marcar remetente como inativo',
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_mark_caller_as_inactive+' => 'O remetente será marcado como inativo se a falha de entrega do e-mail parecer permanente e houver elevada confiança de que o destinatário já não é alcançável através deste endereço de e-mail.',
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_mark_caller_as_inactive/Value:yes' => 'Sim',
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_mark_caller_as_inactive/Value:no' => 'Não',

	// Passo: atualizar atributos do remetente
	'Class:MailInboxStandard/Attribute:step_update_caller_attributes' => 'Atualizar atributos do remetente (um por linha, exemplo: status:active)',
	'Class:MailInboxStandard/Attribute:step_update_caller_attributes+' => 'Aplicado ao registo de Pessoa do remetente sempre que um e-mail processado com sucesso é associado a um contacto existente. Deixe vazio para não atualizar nada. Podem ser usados marcadores de e-mail (ex. $mail->caller_email$) nos valores.',

	// Política: endereço de e-mail do remetente
	'Class:MailInboxStandard/Attribute:policy_sender_email_address_behavior' => 'Comportamento em caso de infração',
	'Class:MailInboxStandard/Attribute:policy_sender_email_address_behavior/Value:delete' => 'Eliminar a mensagem da caixa de correio',
	'Class:MailInboxStandard/Attribute:policy_sender_email_address_behavior/Value:do_nothing' => 'Não fazer nada',
	'Class:MailInboxStandard/Attribute:policy_sender_email_address_behavior/Value:inactive' => 'Inativo',
	'Class:MailInboxStandard/Attribute:policy_sender_email_address_behavior/Value:mark_as_undesired' => 'Marcar como indesejado',
	'Class:MailInboxStandard/Attribute:policy_sender_email_address_patterns' => 'Padrões',
	'Class:MailInboxStandard/Attribute:policy_sender_email_address_patterns+' => 'Qualquer e-mail cujo endereço de remetente corresponda a um dos padrões de expressão regular definidos (um por linha) será considerado uma infração.',



	// Cabeçalhos
	'MailInbox:Server' => 'Configuração da caixa de correio',
	'MailInbox:Server+' => 'Conexão com o servidor de e-mail. A conexão é criptografada por padrão e o certificado do servidor é validado. Desative a validação somente para um servidor com certificado não confiável: as credenciais e o conteúdo dos e-mails ficam expostos a ataques man-in-the-middle.',
	'MailInbox:Behavior' => 'Comportamento com e-mails recebidos',
	'MailInbox:Errors' => 'E-mails em erro',
	'MailInbox:Settings' => 'Definições',

	// Mensagens de validação
	'MailInbox:Error:TargetFolderRequired' => 'A pasta de destino deve ser especificada para uma caixa de correio ativa.',
	'MailInbox:Error:CaseLogAttCodeRequired' => 'O código do atributo do diário deve ser um atributo válido da classe de destino \'%1$s\'.',
	'MailInbox:Error:DescriptionOrCaseLogAttCodeRequired' => 'O código do atributo de descrição ou o código do atributo do diário deve ser um atributo válido da classe de destino \'%1$s\'.',
	'MailInbox:Error:DescriptionAttCodeMustHaveMaxSize' => 'O atributo de descrição \'%1$s\' da classe de destino \'%2$s\' não tem um tamanho máximo e não pode ser usado para armazenar a descrição inicial do ticket.',

	// Passos
	'MailInbox:StepAttachmentCriteria' => 'Imagens de e-mail incorporadas',
	'MailInbox:StepAttachmentCriteria+' => 'Regras para imagens nos e-mails recebidos: imagens muito pequenas (como logotipos em assinaturas) são ignoradas; imagens muito grandes são redimensionadas se o php-gd estiver disponível.',
	'MailInbox:PolicySenderAuthentication' => 'Autenticação do remetente (SPF/DKIM/DMARC)',
	'MailInbox:PolicySenderAuthentication+' => 'Desconfia dos remetentes com base nos resultados SPF, DKIM e DMARC informados pelo servidor de e-mail receptor. Só funciona se esse servidor adicionar um cabeçalho Authentication-Results.',
	'MailInbox:PolicyMailSize' => 'Tamanho do e-mail',
	'MailInbox:PolicyMailSize+' => 'Trata e-mails (incluindo anexos) maiores que o tamanho máximo.',
	'MailInbox:PolicyAttachmentMaxSize' => 'Anexo - Tamanho máximo',
	'MailInbox:PolicyAttachmentMaxSize+' => 'Trata e-mails com um anexo maior que o tamanho máximo.',
	'MailInbox:PolicyAttachmentForbiddenMimeType' => 'Anexo - Tipo MIME proibido',
	'MailInbox:PolicyAttachmentForbiddenMimeType+' => 'Trata e-mails com um anexo de um tipo MIME proibido, com base no tipo declarado e no conteúdo detectado.',
	'MailInbox:PolicyAttachmentIgnoredMimeType' => 'Anexo - Tipo MIME ignorado',
	'MailInbox:PolicyAttachmentIgnoredMimeType+' => 'Anexos desses tipos MIME são ignorados. O e-mail em si continua sendo processado.',
	'MailInbox:PolicyUndesiredPattern' => 'Padrões de título indesejados',
	'MailInbox:PolicyUndesiredPattern+' => 'E-mails com um assunto que corresponde a uma das expressões regulares são considerados indesejados.',
	'MailInbox:PolicyRemovePattern' => 'Remover padrões de título indesejados',
	'MailInbox:PolicyRemovePattern+' => 'Remove as partes do assunto que correspondem a estas expressões regulares, para que não acabem no título do chamado.',
	'MailInbox:PolicyIgnorePattern' => 'Ignorar padrões de título indesejados',
	'MailInbox:PolicyIgnorePattern+' => 'Partes do assunto que correspondem a estas expressões regulares são ignoradas ao buscar a referência do chamado, por exemplo quando outra central de serviços usa uma referência semelhante.',
	'MailInbox:PolicyResolvedTicket' => 'Tickets resolvidos',
	'MailInbox:PolicyResolvedTicket+' => 'Trata respostas a um chamado resolvido: aplicar o comportamento ou reabrir o chamado.',
	'MailInbox:PolicyClosedTicket' => 'Tickets fechados',
	'MailInbox:PolicyClosedTicket+' => 'Trata respostas a um chamado fechado. Por padrão, chamados fechados não podem ser reabertos; isso exige alterações no modelo de dados.',
	'MailInbox:PolicyUnknownTicket' => 'Tickets desconhecidos',
	'MailInbox:PolicyUnknownTicket+' => 'Trata e-mails com uma referência de chamado no assunto que não corresponde a nenhum chamado existente.',
	'MailInbox:PolicyNoSubject' => 'Sem assunto',
	'MailInbox:PolicyNoSubject+' => 'Trata e-mails sem assunto: aplicar o comportamento ou usar um assunto padrão.',
	'MailInbox:PolicyUnknownCaller' => 'Remetente desconhecido',
	'MailInbox:PolicyUnknownCaller+' => 'Trata e-mails de um remetente que não é uma pessoa conhecida: aplicar o comportamento ou criar uma pessoa com os valores padrão.',
	'MailInbox:PolicyOtherRecipients' => 'Outros destinatários especificados em Para: ou CC:',
	'MailInbox:PolicyOtherRecipients+' => 'Trata e-mails com outros destinatários além desta caixa em Para: ou Cc:. Eles podem ser ignorados ou vinculados ao chamado (apenas contatos existentes, ou criados quando necessário).',
	'MailInbox:PolicyOtherEmailCallerThanTicketCaller' => 'Limitar as respostas aceites ao endereço de e-mail do remetente original do ticket',
	'MailInbox:PolicyOtherEmailCallerThanTicketCaller+' => 'Aceita respostas a um chamado apenas do solicitante original. Respostas de outros remetentes são tratadas conforme o comportamento, o que ajuda contra respostas forjadas.',
	'MailInbox:PolicyAutoReply' => 'Resposta automática',
	'MailInbox:PolicyAutoReply+' => 'Trata e-mails gerados automaticamente, como respostas de ausência, para evitar loops de e-mail com outros sistemas.',
	'MailInbox:PolicyNonDeliveryReport' => 'Relatórios de não entrega',
	'MailInbox:PolicyNonDeliveryReport+' => 'Trata relatórios de não entrega (bounces). O solicitante pode ser marcado como inativo se a falha parecer permanente.',
	'MailInbox:StepUpdateCallerAttributes' => 'Atualizar atributos do remetente',
	'MailInbox:StepUpdateCallerAttributes+' => 'Atualiza atributos da pessoa do solicitante sempre que um e-mail é associado a um contato existente.',
	'MailInbox:PolicySenderEmailAddress' => 'Bloquear remetentes através de padrões de endereço de e-mail',
	'MailInbox:PolicySenderEmailAddress+' => 'Trata e-mails cujo endereço do remetente corresponde a uma das expressões regulares.',

	// Mensagens de validação
	'MailInbox:Error:NotifyErrorsToMustTargetContact' => 'A consulta para selecionar %1$s deve visar a classe \'Contact\' (ou uma subclasse como \'Person\' ou \'Team\'), não \'%2$s\'.',
	'Class:TriggerOnMailUpdate/Error:InvalidFilterArgument' => '%1$s: argumento de consulta não suportado \':%2$s\'. Disponíveis: :this->(atributo da classe de destino), :sender->(atributo de Person), :mail->(um de: %3$s), %4$s.',

	'Menu:MailInboxes' => 'Caixas de correio de e-mail recebido',
	'Menu:MailInboxes+' => 'Configuração das caixas de correio a analisar em busca de e-mails recebidos',

	'MailInboxStandard:DebugTrace' => 'Rasto de depuração',
	'MailInboxStandard:DebugTraceNotActive' => 'Ative o rasto de depuração nesta caixa de correio para ver um registo detalhado do que acontece.',
	'MailInboxStandard:DebugTraceAccessDenied' => 'Não tem permissão para ver o rasto de depuração desta caixa de correio.',

	'MailPolicy:CreateOrUpdateTicket:NoDescriptionProvided' => 'Nenhuma descrição fornecida',

	// OAuth2
	'UI:OAuthEmailSynchro:Wizard:ResultConf:Panel:Title' => 'Criar uma caixa de correio',
	'UI:OAuthEmailSynchro:Wizard:ResultConf:Panel:Description' => 'Criar uma nova caixa de correio para obter e-mails de um fornecedor de correio remoto usando esta ligação OAuth como método de autenticação',
	'UI:OAuthEmailSynchro:Wizard:ResultConf:Panel:CreateNewMailbox' => 'Criar uma nova caixa de correio',
	'UI:OAuthEmailSynchro:Error:UnknownVendor' => 'O fornecedor OAuth %1$s não existe',

	// lnkEmailUidToTicket
	'Class:lnkEmailUidToTicket' => 'Associação UID de e-mail / Ticket',
	'Class:lnkEmailUidToTicket/Attribute:message_uid' => 'UID da mensagem',
	'Class:lnkEmailUidToTicket/Attribute:ticket_id' => 'ID do ticket',
	'Class:lnkEmailUidToTicket/Attribute:mailbox_id' => 'ID da caixa de correio',
	'Class:lnkEmailUidToTicket/UniquenessRule:unique_message_uid_and_mailbox_id_and_ticket_id' => 'A combinação de ID da caixa de correio, UID da mensagem e ID do ticket deve ser única.',


));
