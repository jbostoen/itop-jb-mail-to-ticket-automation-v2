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

Dict::Add('FR FR', 'French', 'Français', array(

	// Dictionary entries go here
	'Class:MailInboxStandard' => 'Boîte Mail Standard',
	'Class:MailInboxStandard+' => 'Source d\'eMails',
	'Class:MailInboxStandard/Attribute:behavior' => 'Comportement lors du traitement d\'un e-mail',
	'Class:MailInboxStandard/Attribute:behavior/Value:create_only' => 'Créer des Tickets',
	'Class:MailInboxStandard/Attribute:behavior/Value:update_only' => 'Mettre à jour des Tickets existants',
	'Class:MailInboxStandard/Attribute:behavior/Value:both' => 'Créer ou mettre à jour des Tickets',

	'Class:MailInboxStandard/Attribute:email_storage' => 'Après traitement de l\'eMail',
	'Class:MailInboxStandard/Attribute:email_storage+' => 'Action to take after processing the e-mail. For best performance: if archiving is desired, it is recommended to move successfully processed e-mails to another folder.',
	'Class:MailInboxStandard/Attribute:email_storage/Value:keep' => 'Conserver l\'eMail sur le même dossier',
	'Class:MailInboxStandard/Attribute:email_storage/Value:delete' => 'Effacer immédiatement l\'eMail',
	'Class:MailInboxStandard/Attribute:email_storage/Value:move' => 'Déplacer vers un autre dossier',

	'Class:MailInboxStandard/Attribute:target_class' => 'Type de Ticket',
	'Class:MailInboxStandard/Attribute:target_class/Value:Incident' => 'Incident',
	'Class:MailInboxStandard/Attribute:target_class/Value:UserRequest' => 'Demande utilisateur',
	'Class:MailInboxStandard/Attribute:target_class/Value:Change' => 'Ticket de Changement',
	'Class:MailInboxStandard/Attribute:target_class/Value:Change+' => '',
	'Class:MailInboxStandard/Attribute:target_class/Value:RoutineChange' => 'Ticket de Changement de Routine',
	'Class:MailInboxStandard/Attribute:target_class/Value:RoutineChange+' => '',
	'Class:MailInboxStandard/Attribute:target_class/Value:NormalChange' => 'Ticket de Changement Normal',
	'Class:MailInboxStandard/Attribute:target_class/Value:NormalChange+' => '',
	'Class:MailInboxStandard/Attribute:target_class/Value:EmergencyChange' => 'Ticket de Changement d\'urgence',
	'Class:MailInboxStandard/Attribute:target_class/Value:EmergencyChange+' => '',
	'Class:MailInboxStandard/Attribute:target_class/Value:Problem' => 'Problem',
	'Class:MailInboxStandard/Attribute:target_class/Value:Problem+' => '',
	'Class:MailInboxStandard/Attribute:debug_trace' => 'Debug trace',
	'Class:MailInboxStandard/Attribute:debug_trace+' => '',
	'Class:MailInboxStandard/Attribute:target_folder' => 'Target folder',
	'Class:MailInboxStandard/Attribute:target_folder+' => 'Use to move an email with the IMAP protocol',

	'Class:MailInboxStandard/Attribute:attcode_description' => 'Attribut de description',
	'Class:MailInboxStandard/Attribute:attcode_description+' => 'Code de l\'attribut de la classe cible qui doit recevoir la description initiale du ticket. Par défaut : "description" si laissé vide.',
	'Class:MailInboxStandard/Attribute:attcode_caselog' => 'Attribut du journal (case log)',
	'Class:MailInboxStandard/Attribute:attcode_caselog+' => 'Code de l\'attribut de la classe cible (journal des échanges) qui doit recevoir les nouvelles entrées lors de la création et/ou de la mise à jour du ticket. Par défaut : "public_log" si laissé vide ou invalide.',
	'Class:MailInboxStandard/Attribute:caselog_entry_on_create' => 'Ajouter une entrée au journal lors de la création',
	'Class:MailInboxStandard/Attribute:caselog_entry_on_create+' => 'Indique si une entrée initiale du journal (voir "Attribut du journal (case log)") doit également être ajoutée lors de la création du ticket, en plus de la description.',

	'Class:MailInboxStandard/Attribute:ticket_default_values' => 'Valeurs par défaut du nouveau ticket',
	'Class:MailInboxStandard/Attribute:ticket_default_title' => 'Titre par défaut (en cas de sujet vide)',
	'Class:MailInboxStandard/Attribute:title_pattern+' => 'Expression régulière à rechercher dans l\'objet de l\'eMail',
	'Class:MailInboxStandard/Attribute:title_pattern' => 'Recherche dans l\'objet du mail (RegExp)',
	'Class:MailInboxStandard/Attribute:title_pattern?' => 'Utilisez la syntaxe PCRE avec les délimiteurs de début et de fin',
	'MailInbox:TitlePatternWarning' => 'Ne vous fiez qu\'à un motif qui correspond à un identifiant aléatoire et impossible à deviner : toute personne pouvant envoyer un e-mail à cette boîte et devinant une référence valide peut ajouter un message à ce ticket. Une référence séquentielle comme R-123456 est prévisible.',

	'Class:MailInboxStandard/Attribute:title_pattern_ignore_patterns' => 'Schémas à ignorer dans l\'objet (Schémas en exp. rég., un par ligne)',
	
	'Class:MailInboxStandard/Attribute:stimuli' => 'Stimuli à appliquer lors de la mise à jour',
	'Class:MailInboxStandard/Attribute:stimuli+' => 'Appliquer un stimulus quand le ticket est dans un état donné',
	'Class:MailInboxStandard/Attribute:stimuli?' => 'Utilisez le format <code_etat>:<code_stimulus>',
	'Class:MailInboxStandard/Attribute:ticket_update_values' => 'Valeurs du ticket mis à jour',
	'Class:MailInboxStandard/Attribute:ticket_update_values+' => 'Valeurs appliquées à un ticket existant lorsqu\'il est mis à jour par un e-mail entrant (un code_attribut:valeur par ligne). Des placeholders tels que $mail->subject$, $sender->name$, $this->ref$ et $current_datetime$ peuvent être utilisés.',
	'Class:MailInboxStandard/Attribute:stimuli_on_create' => 'Stimuli à appliquer lors de la création',
	'Class:MailInboxStandard/Attribute:stimuli_on_create+' => 'Appliquer un stimulus juste après la création d\'un ticket, quand il est dans un état donné',
	'Class:MailInboxStandard/Attribute:stimuli_on_create?' => 'Utilisez le format <code_etat>:<code_stimulus> (un par ligne), appliqué uniquement après la création d\'un nouveau ticket. Utile par exemple pour assigner automatiquement un nouveau ticket.',
	'MailInbox:Error:StimuliInvalidLine' => '%1$s : la ligne "%2$s" est invalide. Utilisez le format <code_etat>:<code_stimulus>.',
	'MailInbox:Error:StimuliUnknownState' => '%1$s : "%2$s" n\'est pas un état de la classe cible "%3$s". États valides : %4$s.',
	'MailInbox:Error:StimuliUnknownStimulus' => '%1$s : "%2$s" n\'est pas un stimulus de la classe cible "%3$s". Stimuli valides : %4$s.',
	'MailInbox:Error:StimuliNoTransition' => '%1$s : le stimulus "%2$s" ne peut pas être appliqué dans l\'état "%3$s" de la classe cible "%4$s".',
	'MailInbox:Error:StimuliDuplicateState' => '%1$s : l\'état "%2$s" est configuré plusieurs fois.',


	'Class:MailInboxStandard/Attribute:trace' => 'Activer la trace',
	'Class:MailInboxStandard/Attribute:trace/Value:yes' => 'Oui',
	'Class:MailInboxStandard/Attribute:trace/Value:no' => 'Non',
	   
	'Class:MailInboxStandard/Attribute:debug_log' => 'Traces de Debug',
	
	'Class:MailInboxStandard/Attribute:error_behavior' => 'Comportement en cas d\'erreur lors du traitement',
	'Class:MailInboxStandard/Attribute:error_behavior/Value:delete' => 'Supprimer l\'eMail de la boîte mail',
	'Class:MailInboxStandard/Attribute:error_behavior/Value:mark_as_error' => 'Garder l\'eMail dans la boîte mail',
	'Class:MailInboxStandard/Attribute:notify_errors_to' => 'Contacts à notifier en cas d\'erreur',
	'Class:MailInboxStandard/Attribute:notify_errors_to+' => 'Requête OQL retournant la ou les Personne(s) (ex. "SELECT Person WHERE email = \'admin@example.com\'") à qui les eMails en erreur seront transférés.',
	'Class:MailInboxStandard/Attribute:notify_from' => 'Adresse d\'expédition',
	
	'Class:MailInboxStandard/Attribute:mail_aliases' => 'Alias d\'email',
	'Class:MailInboxStandard/Attribute:mail_aliases+' => 'Alias d\'email : un par ligne. Les schémas en exp. rég. sont autorisés.',

	'Class:MailInboxStandard/Attribute:authentication_results_authserv_id' => 'ID du serveur Authentication-Results de confiance',
	'Class:MailInboxStandard/Attribute:authentication_results_authserv_id+' => 'Nom d\'hôte (authserv-id) du serveur mail qui authentifie réellement le courrier entrant pour cette boîte mail (ex. "mx.google.com"). Si renseigné, les vérifications SPF/DKIM (utilisées pour faire confiance à l\'adresse de l\'expéditeur) ne considèrent que l\'en-tête "Authentication-Results" ajouté par ce serveur, en ignorant toute autre occurrence - qui pourrait sinon être falsifiée par l\'expéditeur. Laisser vide pour faire confiance à la première occurrence rencontrée (comportement précédent).',

	'Class:MailInboxStandard/Attribute:oauth_provider' => 'Oauth provider',
	'Class:MailInboxStandard/Attribute:oauth_provider+' => '',
	'Class:MailInboxStandard/Attribute:oauth_client_id' => 'OAuth client',
	'Class:MailInboxStandard/Attribute:oauth_client_id+' => '',
	
	// Attachments - criteria
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_image_min_width' => 'Largeur min. (px)',
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_image_min_width+' => 'Largeur min. (px). Doit être d\'au minimum 1.',
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_image_max_width' => 'Largeur max. (px)',
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_image_max_width+' => 'Largeur max. (px). Mettre à 0 pour ne pas limiter.',
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_image_min_height' => 'Hauteur min. (px)',
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_image_min_height+' => 'Hauteur min. (px). Doit être d\'au minimum 1.',
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_image_max_height' => 'Hauteur max. (px)',
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_image_max_height+' => 'hauteur max. (px). Mettre à 0 pour ne pas limiter.',
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_exclude_mimetypes' => 'Exclure les types MIME',
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_exclude_mimetypes+' => 'Les pièces jointes de ces types MIME ne seront pas traitées. Une par ligne.',
	
	// Authentification de l'expéditeur (SPF/DKIM/DMARC)
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_failures' => 'Résultats d\'authentification considérés comme un échec',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_failures+' => 'Résultats signalés par le serveur de messagerie destinataire (Authentication-Results) pour lesquels l\'expéditeur n\'est pas considéré comme fiable. Si l\'un d\'eux est détecté, le comportement configuré est appliqué et aucune étape suivante ne fait confiance à l\'adresse de l\'expéditeur (par ex. pour identifier l\'appelant). S\'applique uniquement si cette politique n\'est pas inactive.',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_failures/Value:spf_fail' => 'SPF: fail',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_failures/Value:spf_softfail' => 'SPF: softfail',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_failures/Value:dkim_fail' => 'DKIM: fail',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_failures/Value:dkim_softfail' => 'DKIM: softfail',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_failures/Value:dkim_permerror' => 'DKIM : erreur permanente',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_failures/Value:dmarc_fail' => 'DMARC : fail',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_behavior' => 'Comportement en cas d\'infraction',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_behavior/Value:delete' => 'Supprimer',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_behavior/Value:do_nothing' => 'Ne rien faire',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_behavior/Value:inactive' => 'Inactif',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_behavior/Value:mark_as_undesired' => 'Marquer comme indésirable / Garder l\'email temporairement',

	// mail size too large
	'Class:MailInboxStandard/Attribute:policy_mail_size_too_big_behavior' => 'Comportement en cas d\'infraction',
	'Class:MailInboxStandard/Attribute:policy_mail_size_too_big_behavior/Value:delete' => 'Supprimer',
	'Class:MailInboxStandard/Attribute:policy_mail_size_too_big_behavior/Value:do_nothing' => 'Ne rien faire',
	'Class:MailInboxStandard/Attribute:policy_mail_size_too_big_behavior/Value:inactive' => 'Inactif',
	'Class:MailInboxStandard/Attribute:policy_mail_size_too_big_behavior/Value:mark_as_undesired' => 'Marquer comme indésirable / Garder l\'email temporairement',
	'Class:MailInboxStandard/Attribute:policy_mail_size_too_big_max_size_MB' => 'Taille max. (Mo)',
	'Error:MailInboxStandard/Attribute:policy_mail_size_too_big_max_size_MB+' => 'Taille maximale de l\'e-mail et de ses pièces jointes. Les e-mails plus volumineux ne seront pas traités. Définir sur 0 pour désactiver.',
	'Class:MailInboxStandard/Attribute:policy_attachment_max_size_behavior' => 'Comportement en cas d\'infraction',
	'Class:MailInboxStandard/Attribute:policy_attachment_max_size_behavior/Value:delete' => 'Supprimer',
	'Class:MailInboxStandard/Attribute:policy_attachment_max_size_behavior/Value:do_nothing' => 'Ne rien faire',
	'Class:MailInboxStandard/Attribute:policy_attachment_max_size_behavior/Value:fallback_ignore_large_attachments' => 'Solution de repli : ignorer les pièces jointes volumineuses',
	'Class:MailInboxStandard/Attribute:policy_attachment_max_size_behavior/Value:inactive' => 'Inactif',
	'Class:MailInboxStandard/Attribute:policy_attachment_max_size_behavior/Value:mark_as_undesired' => 'Marquer comme indésirable / Garder l\'email temporairement',
	'Class:MailInboxStandard/Attribute:policy_attachment_max_size_max_size_MB' => 'Taille max. d\'une pièce jointe (Mo)',
	'Class:MailInboxStandard/Attribute:policy_attachment_max_size_max_size_MB+' => 'Taille maximale de chaque pièce jointe. Les pièces jointes plus grandes sont traitées selon le comportement. Mettre à 0 pour désactiver.',
	
	// attachment - forbidden MimeType
	'Class:MailInboxStandard/Attribute:policy_attachment_forbidden_mimetype_behavior' => 'Comportement en cas d\'infraction',
	'Class:MailInboxStandard/Attribute:policy_attachment_forbidden_mimetype_behavior/Value:fallback_ignore_forbidden_attachments' => 'Solution de secours : ignorer les PJs interdites',
	'Class:MailInboxStandard/Attribute:policy_attachment_forbidden_mimetype_behavior/Value:delete' => 'Supprimer',
	'Class:MailInboxStandard/Attribute:policy_attachment_forbidden_mimetype_behavior/Value:do_nothing' => 'Ne rien faire',
	'Class:MailInboxStandard/Attribute:policy_attachment_forbidden_mimetype_behavior/Value:inactive' => 'Inactif',
	'Class:MailInboxStandard/Attribute:policy_attachment_forbidden_mimetype_behavior/Value:mark_as_undesired' => 'Marquer comme indésirable / Garder l\'email temporairement',
	'Class:MailInboxStandard/Attribute:policy_attachment_forbidden_mimetype_mimetypes' => 'Types MIME (un par ligne)',

	// no subject
	'Class:MailInboxStandard/Attribute:policy_no_subject_behavior' => 'Comportement en cas d\'infraction',
	'Class:MailInboxStandard/Attribute:policy_no_subject_behavior/Value:fallback_default_subject' => 'Solution de secours : utiliser l\'objet par défaut',
	'Class:MailInboxStandard/Attribute:policy_no_subject_behavior/Value:delete' => 'Supprimer',
	'Class:MailInboxStandard/Attribute:policy_no_subject_behavior/Value:do_nothing' => 'Ne rien faire',
	'Class:MailInboxStandard/Attribute:policy_no_subject_behavior/Value:inactive' => 'Inactif',
	'Class:MailInboxStandard/Attribute:policy_no_subject_behavior/Value:mark_as_undesired' => 'Marquer comme indésirable / Garder l\'email temporairement',
	'Class:MailInboxStandard/Attribute:policy_no_subject_default_value' => 'Objet par défaut',
	
	// unknown caller
	'Class:MailInboxStandard/Attribute:policy_unknown_caller_behavior' => 'Comportement en cas d\'infraction',
	'Class:MailInboxStandard/Attribute:policy_unknown_caller_behavior/Value:fallback_create_person' => 'Solution de secours : créer la personne',
	'Class:MailInboxStandard/Attribute:policy_unknown_caller_behavior/Value:delete' => 'Supprimer',
	'Class:MailInboxStandard/Attribute:policy_unknown_caller_behavior/Value:mark_as_undesired' =>  'Marquer comme indésirable / Garder l\'email temporairement',
	'Class:MailInboxStandard/Attribute:policy_unknown_caller_default_values' => 'Valeurs par défaut pour une nouvelle personne (une par ligne, example : org_id:1)',
	
	// other recipients
	'Class:MailInboxStandard/Attribute:policy_other_recipients_behavior' => 'Comportement en cas d\'infraction',
	'Class:MailInboxStandard/Attribute:policy_other_recipients_behavior/Value:fallback_add_existing_other_contacts' => 'Solution de secours : ajouter un contact existant',
	'Class:MailInboxStandard/Attribute:policy_other_recipients_behavior/Value:fallback_add_other_contacts' => 'Solution de secours : ajouter le contact / le créer si besoin',
	'Class:MailInboxStandard/Attribute:policy_other_recipients_behavior/Value:fallback_ignore_other_contacts' => 'Solution de secours : ignorer les autres contacts',
	'Class:MailInboxStandard/Attribute:policy_other_recipients_behavior/Value:delete' => 'Supprimer',
	'Class:MailInboxStandard/Attribute:policy_other_recipients_behavior/Value:do_nothing' => 'Ne rien faire',
	'Class:MailInboxStandard/Attribute:policy_other_recipients_behavior/Value:inactive' => 'Inactif',
	'Class:MailInboxStandard/Attribute:policy_other_recipients_behavior/Value:mark_as_undesired' => 'Marquer comme indésirable / Garder l\'email temporairement',
	'Class:MailInboxStandard/Attribute:policy_other_recipients_default_values' => 'Valeurs par défaut pour une nouvelle personne (une par ligne, example : org_id:1)',
	
	// closed ticket
	'Class:MailInboxStandard/Attribute:policy_ticket_closed_behavior' => 'Comportement en cas d\'infraction',
	'Class:MailInboxStandard/Attribute:policy_ticket_closed_behavior+' => 'Astuce : par défaut, les tickets clôturés ne peuvent pas être rouverts. Cela nécessite des modifications du modèle de données.',
	'Class:MailInboxStandard/Attribute:policy_ticket_closed_behavior/Value:fallback_reopen' => 'Solution de secours : réouvrir le ticket',
	'Class:MailInboxStandard/Attribute:policy_ticket_closed_behavior/Value:delete' => 'Supprimer',
	'Class:MailInboxStandard/Attribute:policy_ticket_closed_behavior/Value:do_nothing' => 'Ne rien faire',
	'Class:MailInboxStandard/Attribute:policy_ticket_closed_behavior/Value:inactive' => 'Inactif',
	'Class:MailInboxStandard/Attribute:policy_ticket_closed_behavior/Value:mark_as_undesired' => 'Marquer comme indésirable / Garder l\'email temporairement',
	
	// resolved ticket
	'Class:MailInboxStandard/Attribute:policy_ticket_resolved_behavior' => 'Comportement en cas d\'infraction',
	'Class:MailInboxStandard/Attribute:policy_ticket_resolved_behavior/Value:fallback_reopen' => 'Solution de secours : réouvrir le ticket',
	'Class:MailInboxStandard/Attribute:policy_ticket_resolved_behavior/Value:delete' => 'Supprimer',
	'Class:MailInboxStandard/Attribute:policy_ticket_resolved_behavior/Value:do_nothing' => 'Ne rien faire',
	'Class:MailInboxStandard/Attribute:policy_ticket_resolved_behavior/Value:inactive' => 'Inactif',
	'Class:MailInboxStandard/Attribute:policy_ticket_resolved_behavior/Value:mark_as_undesired' => 'Marquer comme indésirable / Garder l\'email temporairement',
	 
	// unknown ticket
	'Class:MailInboxStandard/Attribute:policy_ticket_unknown_behavior' => 'Comportement en cas d\'infraction',
	'Class:MailInboxStandard/Attribute:policy_ticket_unknown_behavior/Value:delete' => 'Supprimer',
	'Class:MailInboxStandard/Attribute:policy_ticket_unknown_behavior/Value:do_nothing' => 'Ne rien faire',
	'Class:MailInboxStandard/Attribute:policy_ticket_unknown_behavior/Value:inactive' => 'Inactif',
	'Class:MailInboxStandard/Attribute:policy_ticket_unknown_behavior/Value:mark_as_undesired' => 'Marquer comme indésirable / Garder l\'email temporairement',
	
	// undesired title patterns
	'Class:MailInboxStandard/Attribute:policy_undesired_pattern_behavior' => 'Comportement en cas d\'infraction',
	'Class:MailInboxStandard/Attribute:policy_undesired_pattern_behavior/Value:delete' => 'Supprimer',
	'Class:MailInboxStandard/Attribute:policy_undesired_pattern_behavior/Value:do_nothing' => 'Ne rien faire',
	'Class:MailInboxStandard/Attribute:policy_undesired_pattern_behavior/Value:inactive' => 'Inactif',
	'Class:MailInboxStandard/Attribute:policy_undesired_pattern_behavior/Value:mark_as_undesired' => 'Marquer comme indésirable / Garder l\'email temporairement',
	'Class:MailInboxStandard/Attribute:policy_undesired_pattern_patterns' => 'Schémas indésirables dans l\'objet (Schémas en exp. rég., un par ligne)',
	
	
	// remove parts of title
	'Class:MailInboxStandard/Attribute:policy_remove_pattern_behavior' => 'Retirer les schémas de l\'objet',
	'Class:MailInboxStandard/Attribute:policy_remove_pattern_behavior/Value:do_nothing' => 'Ne rien faire',
	'Class:MailInboxStandard/Attribute:policy_remove_pattern_behavior/Value:inactive' => 'Inactif',
	'Class:MailInboxStandard/Attribute:policy_remove_pattern_behavior/Value:fallback_remove' => 'Retirer des parties de l\'objet',
	'Class:MailInboxStandard/Attribute:policy_remove_pattern_patterns' => 'Schémas à retirer du sujet (Schémas en exp. rég., un par ligne)',

	// Le bénéficiaire doit être le même que celui du ticket d'origine
	'Class:MailInboxStandard/Attribute:policy_other_email_caller_than_ticket_caller_behavior' => 'Comportement en cas d\'infraction',
	'Class:MailInboxStandard/Attribute:policy_other_email_caller_than_ticket_caller_behavior/Value:delete' => 'Supprimer',
	'Class:MailInboxStandard/Attribute:policy_other_email_caller_than_ticket_caller_behavior/Value:do_nothing' => 'Ne rien faire',
	'Class:MailInboxStandard/Attribute:policy_other_email_caller_than_ticket_caller_behavior/Value:inactive' => 'Inactif',
	'Class:MailInboxStandard/Attribute:policy_other_email_caller_than_ticket_caller_behavior/Value:mark_as_undesired' => 'Marquer comme indésirable / Garder l\'email temporairement',

	// Auto reply
	'Class:MailInboxStandard/Attribute:policy_autoreply_behavior' => 'Comportement en cas d\'infraction',
	'Class:MailInboxStandard/Attribute:policy_autoreply_behavior/Value:delete' => 'Supprimer',
	'Class:MailInboxStandard/Attribute:policy_autoreply_behavior/Value:do_nothing' => 'Ne rien faire',
	'Class:MailInboxStandard/Attribute:policy_autoreply_behavior/Value:inactive' => 'Inactif',
	'Class:MailInboxStandard/Attribute:policy_autoreply_behavior/Value:mark_as_undesired' => 'Marquer comme indésirable / Garder l\'email temporairement',
	
	// Policy: Non Delivery Report
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_behavior' => 'Comportement en cas d\'infraction',
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_behavior/Value:delete' => 'Supprimer',
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_behavior/Value:do_nothing' => 'Ne rien faire',
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_behavior/Value:inactive' => 'Inactif',
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_behavior/Value:mark_as_undesired' => 'Marquer comme indésirable',

	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_mark_caller_as_inactive' => 'Marquer l\'appelant comme inactif',
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_mark_caller_as_inactive+' => 'L\'appelant sera marqué comme inactif si l\'échec de livraison du mail semble permanent et qu\'il y a une forte probabilité que le destinataire ne soit plus joignable via cette adresse e-mail.',
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_mark_caller_as_inactive/Value:yes' => 'Oui',
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_mark_caller_as_inactive/Value:no' => 'Non',

	// Step: Update caller attributes
	'Class:MailInboxStandard/Attribute:step_update_caller_attributes' => 'Mettre à jour les attributs de l\'appelant (un par ligne, exemple : status:active)',
	'Class:MailInboxStandard/Attribute:step_update_caller_attributes+' => 'Appliqué à la fiche Person de l\'appelant lorsqu\'un e-mail traité avec succès correspond à un contact existant. Laisser vide pour ne rien mettre à jour. Les placeholders (par ex. $mail->caller_email$) peuvent être utilisés dans les valeurs.',

	// Policy: Sender Email Address
	'Class:MailInboxStandard/Attribute:policy_sender_email_address_behavior' => 'Comportement en cas d\'infraction',
	'Class:MailInboxStandard/Attribute:policy_sender_email_address_behavior/Value:delete' => 'Supprimer',
	'Class:MailInboxStandard/Attribute:policy_sender_email_address_behavior/Value:do_nothing' => 'Ne rien faire',
	'Class:MailInboxStandard/Attribute:policy_sender_email_address_behavior/Value:inactive' => 'Inactif',
	'Class:MailInboxStandard/Attribute:policy_sender_email_address_behavior/Value:mark_as_undesired' => 'Marquer comme indésirable',
	'Class:MailInboxStandard/Attribute:policy_sender_email_address_patterns' => 'Motifs',
	'Class:MailInboxStandard/Attribute:policy_sender_email_address_patterns+' => 'Tout e-mail dont l\'adresse de l\'expéditeur correspond à l\'un des motifs regex définis (un par ligne) sera considéré comme une violation.',

	// Headers
	'MailInbox:Server' => 'Configuration de la boîte mail',
	'MailInbox:Server+' => 'Connexion au serveur de messagerie. La connexion est chiffrée par défaut et le certificat du serveur est validé. Ne désactivez la validation que pour un serveur dont le certificat n\'est pas approuvé : les identifiants et le contenu des e-mails sont alors exposés aux attaques de type « homme du milieu ».',
	'MailInbox:Behavior' => 'Comportement pour les nouveaux emails',
	'MailInbox:Errors' => 'E-mails en erreur',
	'MailInbox:Settings' => 'Configuration',

	// Messages de validation
	'MailInbox:Error:TargetFolderRequired' => 'Le dossier cible doit être renseigné pour une boîte mail active.',
	'MailInbox:Error:CaseLogAttCodeRequired' => 'Le code de l\'attribut du journal des échanges (case log) doit être un attribut valide de la classe cible \'%1$s\'.',
	'MailInbox:Error:DescriptionOrCaseLogAttCodeRequired' => 'Le code de l\'attribut de la description ou celui du journal des échanges (case log) doit être un attribut valide de la classe cible \'%1$s\'.',
	'MailInbox:Error:DescriptionAttCodeMustHaveMaxSize' => 'L\'attribut de description \'%1$s\' de la classe cible \'%2$s\' n\'a pas de taille maximale et ne peut pas être utilisé pour stocker la description initiale du ticket.',

	// Steps
	'MailInbox:StepAttachmentCriteria' => 'Pièce jointe - criteria',
	'MailInbox:StepAttachmentCriteria+' => 'Règles pour les images des e-mails entrants : les images trop petites (comme les logos de signature) sont ignorées ; les images trop grandes sont redimensionnées si php-gd est disponible.',
	'MailInbox:PolicySenderAuthentication' => 'Authentification de l\'expéditeur (SPF/DKIM/DMARC)',
	'MailInbox:PolicySenderAuthentication+' => 'Se méfie des expéditeurs selon les résultats SPF, DKIM et DMARC signalés par le serveur de messagerie destinataire. Ne fonctionne que si ce serveur ajoute un en-tête Authentication-Results.',
	'MailInbox:PolicyMailSize' => 'Taille de l\'email',
	'MailInbox:PolicyMailSize+' => 'Traite les e-mails (pièces jointes comprises) dépassant la taille maximale.',
	'MailInbox:PolicyAttachmentMaxSize' => 'Pièce jointe - Taille maximale',
	'MailInbox:PolicyAttachmentMaxSize+' => 'Traite les e-mails dont une pièce jointe dépasse la taille maximale.',
	'MailInbox:PolicyAttachmentIgnoredMimeType' => 'Pièce jointe - type MIME ignoré',
	'MailInbox:PolicyAttachmentIgnoredMimeType+' => 'Les pièces jointes de ces types MIME sont ignorées. L\'e-mail lui-même est toujours traité.',
	'MailInbox:PolicyAttachmentForbiddenMimeType' => 'Pièce jointe - type MIME interdit',
	'MailInbox:PolicyAttachmentForbiddenMimeType+' => 'Traite les e-mails dont une pièce jointe a un type MIME interdit, d\'après le type déclaré et le contenu détecté.',
	'MailInbox:PolicyUndesiredPattern' => 'Schémas indésirables dans l\'objet',
	'MailInbox:PolicyUndesiredPattern+' => 'Les e-mails dont l\'objet correspond à l\'une des expressions régulières sont considérés comme indésirables.',
	'MailInbox:PolicyRemovePattern' => 'Schémas retirés dans l\'objet',
	'MailInbox:PolicyRemovePattern+' => 'Supprime les parties de l\'objet qui correspondent à ces expressions régulières, afin qu\'elles n\'apparaissent pas dans le titre du ticket.',
	'MailInbox:PolicyIgnorePattern' => 'Schémas ignorés dans l\'objet',
	'MailInbox:PolicyIgnorePattern+' => 'Les parties de l\'objet qui correspondent à ces expressions régulières sont ignorées lors de la recherche de la référence du ticket, par exemple si un autre service desk utilise une référence similaire.',
	'MailInbox:PolicyResolvedTicket' => 'Tickets résolus',
	'MailInbox:PolicyResolvedTicket+' => 'Traite les réponses à un ticket résolu : appliquer le comportement, ou rouvrir le ticket.',
	'MailInbox:PolicyClosedTicket' => 'Tickets clos',
	'MailInbox:PolicyClosedTicket+' => 'Traite les réponses à un ticket fermé. Par défaut, les tickets fermés ne peuvent pas être rouverts ; cela nécessite des modifications du modèle de données.',
	'MailInbox:PolicyUnknownTicket' => 'Tickets inconnus',
	'MailInbox:PolicyUnknownTicket+' => 'Traite les e-mails dont l\'objet contient une référence de ticket qui ne correspond à aucun ticket existant.',
	'MailInbox:PolicyNoSubject' => 'Pas d\'objet',
	'MailInbox:PolicyNoSubject+' => 'Traite les e-mails sans objet : appliquer le comportement, ou utiliser un objet par défaut.',
	'MailInbox:PolicyUnknownCaller' => 'Bénéficiaire inconnu',
	'MailInbox:PolicyUnknownCaller+' => 'Traite les e-mails d\'un expéditeur qui n\'est pas une personne connue : appliquer le comportement, ou créer une personne avec les valeurs par défaut.',
	'MailInbox:PolicyOtherRecipients' => 'Autres destinataires',
	'MailInbox:PolicyOtherRecipients+' => 'Traite les e-mails dont les destinataires en À : ou CC : ne se limitent pas à cette boîte. Ils peuvent être ignorés, ou liés au ticket (contacts existants uniquement, ou créés si nécessaire).',
	'MailInbox:PolicyOtherEmailCallerThanTicketCaller' => 'Limiter les réponses acceptées à l\'adresse e-mail du bénéficiaire original du ticket',
	'MailInbox:PolicyOtherEmailCallerThanTicketCaller+' => 'N\'accepte les réponses à un ticket que de la part de l\'appelant d\'origine. Les réponses d\'autres expéditeurs sont traitées selon le comportement, ce qui protège contre les réponses falsifiées.',
	'MailInbox:PolicyAutoReply' => 'Auto réponse',
	'MailInbox:PolicyAutoReply+' => 'Traite les e-mails générés automatiquement, comme les réponses d\'absence, afin d\'éviter les boucles de messages avec d\'autres systèmes.',
	'MailInbox:PolicyNonDeliveryReport' => 'Non Delivery Reports',
	'MailInbox:PolicyNonDeliveryReport+' => 'Traite les rapports de non-remise (rebonds). L\'appelant peut être marqué comme inactif si l\'échec semble permanent.',
	'MailInbox:StepUpdateCallerAttributes' => 'Mettre à jour les attributs de l\'appelant',
	'MailInbox:StepUpdateCallerAttributes+' => 'Met à jour des attributs de la personne de l\'appelant lorsqu\'un e-mail est associé à un contact existant.',
	'MailInbox:PolicySenderEmailAddress' => 'Bloquer les expéditeurs à l\'aide de motifs d\'adresses e-mail',
	'MailInbox:PolicySenderEmailAddress+' => 'Traite les e-mails dont l\'adresse de l\'expéditeur correspond à l\'une des expressions régulières.',

	// Messages de validation
	'MailInbox:Error:NotifyErrorsToMustTargetContact' => 'La requête pour sélectionner les %1$s doit cibler la classe \'Contact\' (ou une sous-classe telle que \'Person\' ou \'Team\'), et non \'%2$s\'.',
	'Class:TriggerOnMailUpdate/Error:InvalidFilterArgument' => '%1$s : argument de requête non pris en charge \':%2$s\'. Disponibles : :this->(attribut de la classe cible), :sender->(attribut de Person), :mail->(parmi : %3$s), %4$s.',

	'Menu:MailInboxes' => 'Boîtes emails de réception',
	'Menu:MailInboxes+' => 'Configuration des boîtes emails à scanner pour de nouveaux messages',
	 
	'MailInboxStandard:DebugTrace' => 'Trace de debug',
	'MailInboxStandard:DebugTraceNotActive' => 'Activer la trace de debug de cette boîte email pour avoir un journal détaillé de ce qui se produit.',
	'MailInboxStandard:DebugTraceAccessDenied' => 'Vous n\'êtes pas autorisé à consulter la trace de debug de cette boîte email.',
	
	'MailPolicy:CreateOrUpdateTicket:NoDescriptionProvided' => 'Aucune description',
	'UI:OAuthEmailSynchro:Wizard:ResultConf:Panel:Title' => 'Créer une boîte aux lettres',
	'UI:OAuthEmailSynchro:Wizard:ResultConf:Panel:Description' => 'Créer une nouvelle boîte aux lettres pour récupérer les e-mails d\'un fournisseur de messagerie distant en utilisant cette connexion OAuth comme méthode d\'authentification',
	'UI:OAuthEmailSynchro:Wizard:ResultConf:Panel:CreateNewMailbox' => 'Créer une nouvelle boîte aux lettres',
	'UI:OAuthEmailSynchro:Error:UnknownVendor' => 'Le fournisseur OAuth %1$s n\'existe pas',
	
	// lnkEmailUidToTicket
	'Class:lnkEmailUidToTicket' => 'Link Email UID / Ticket',
	'Class:lnkEmailUidToTicket/Attribute:message_uid' => 'Message UID',
	'Class:lnkEmailUidToTicket/Attribute:ticket_id' => 'Ticket ID',
	'Class:lnkEmailUidToTicket/Attribute:mailbox_id' => 'Mailbox ID',
	'Class:lnkEmailUidToTicket/UniquenessRule:unique_message_uid_and_mailbox_id_and_ticket_id' => 'La combinaison de l\'ID de boîte aux lettres, de l\'UID du message et de l\'ID du ticket doit être unique.',
	
));
