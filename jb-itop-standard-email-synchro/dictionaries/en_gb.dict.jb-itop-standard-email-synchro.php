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

Dict::Add('EN GB', 'British English', 'British English', array(

	// Dictionary entries go here
	'Class:MailInboxStandard' => 'IMAP Mail Inbox',
	'Class:MailInboxStandard+' => 'Source of incoming e-mails',
	'Class:MailInboxStandard/Attribute:behavior' => 'Behaviour when processing an e-mail',
	'Class:MailInboxStandard/Attribute:behavior/Value:create_only' => 'Create new Tickets',
	'Class:MailInboxStandard/Attribute:behavior/Value:update_only' => 'Update existing Tickets',
	'Class:MailInboxStandard/Attribute:behavior/Value:both' => 'Create or Update Tickets',

	'Class:MailInboxStandard/Attribute:email_storage' => 'After processing the e-mail',
	'Class:MailInboxStandard/Attribute:email_storage+' => 'Action to take after processing the e-mail. For best performance: if archiving is desired, it is recommended to move successfully processed e-mails to another folder.',
	'Class:MailInboxStandard/Attribute:email_storage/Value:keep' => 'Keep it in the same folder',
	'Class:MailInboxStandard/Attribute:email_storage/Value:delete' => 'Delete it immediately',
	'Class:MailInboxStandard/Attribute:email_storage/Value:move' => 'Move to another folder',

	'Class:MailInboxStandard/Attribute:target_class' => 'Ticket Class',
	'Class:MailInboxStandard/Attribute:target_class/Value:Incident' => 'Incident',
	'Class:MailInboxStandard/Attribute:target_class/Value:UserRequest' => 'User Request',
	'Class:MailInboxStandard/Attribute:target_class/Value:Change' => 'Change',
	'Class:MailInboxStandard/Attribute:target_class/Value:Change+' => '',
	'Class:MailInboxStandard/Attribute:target_class/Value:RoutineChange' => 'RoutineChange',
	'Class:MailInboxStandard/Attribute:target_class/Value:RoutineChange+' => '',
	'Class:MailInboxStandard/Attribute:target_class/Value:NormalChange' => 'NormalChange',
	'Class:MailInboxStandard/Attribute:target_class/Value:NormalChange+' => '',
	'Class:MailInboxStandard/Attribute:target_class/Value:EmergencyChange' => 'EmergencyChange',
	'Class:MailInboxStandard/Attribute:target_class/Value:EmergencyChange+' => '',
	'Class:MailInboxStandard/Attribute:target_class/Value:Problem' => 'Problem',
	'Class:MailInboxStandard/Attribute:target_class/Value:Problem+' => '',
	'Class:MailInboxStandard/Attribute:debug_trace' => 'Debug trace',
	'Class:MailInboxStandard/Attribute:debug_trace+' => '',
	'Class:MailInboxStandard/Attribute:target_folder' => 'Target folder',
	'Class:MailInboxStandard/Attribute:target_folder+' => 'The e-mail will be moved (IMAP protocol) to this target folder after being processed. Mind to update the setting for "After processing the e-mail" to "Move to another folder".',

	'Class:MailInboxStandard/Attribute:attcode_description' => 'Description attribute',
	'Class:MailInboxStandard/Attribute:attcode_description+' => 'Attribute code of the target class that should receive the initial ticket description. Defaults to "description" when left empty.',
	'Class:MailInboxStandard/Attribute:attcode_caselog' => 'Case log attribute',
	'Class:MailInboxStandard/Attribute:attcode_caselog+' => 'Attribute code of the target class (case log) that should receive new entries when the ticket is created and/or updated. Defaults to "public_log" when left empty or invalid.',
	'Class:MailInboxStandard/Attribute:caselog_entry_on_create' => 'Add case log entry upon creation',
	'Class:MailInboxStandard/Attribute:caselog_entry_on_create+' => 'Whether an initial case log entry (see "Case log attribute") should also be added when the ticket is created, in addition to the description.',

	'Class:MailInboxStandard/Attribute:ticket_default_values' => 'Default values for new ticket',
	'Class:MailInboxStandard/Attribute:ticket_default_title' => 'Default title (if subject is empty)',
	'Class:MailInboxStandard/Attribute:title_pattern+' => 'Pattern to match in the subject',
	'Class:MailInboxStandard/Attribute:title_pattern' => 'Title Pattern',
	'Class:MailInboxStandard/Attribute:title_pattern?' => 'Use PCRE syntax, including starting and ending delimiters to specify what the ticket reference (pattern) looks like so e-mails can be linked to tickets.',
	'MailInbox:TitlePatternWarning' => 'Only rely on a pattern that matches a random, unguessable identifier: anyone who can send an e-mail to this mailbox and guesses a matching reference can add a message to that ticket. A sequential reference such as R-123456 is predictable.',

	'Class:MailInboxStandard/Attribute:title_pattern_ignore_patterns' => 'Ignore patterns in subject (regex patterns, one per line)', 
	
	'Class:MailInboxStandard/Attribute:stimuli' => 'Stimuli to apply on update',
	'Class:MailInboxStandard/Attribute:stimuli+' => 'Apply a stimulus when the ticket is in a given state',
	'Class:MailInboxStandard/Attribute:stimuli?' => 'A list of state_code:stimulus_code (one per line) to define the stimulus to apply (only after updating an existing ticket), for the given state of the ticket. This is useful for example to automatically reassign a ticket which is in the state “pending”. Use the format <state_code>:<stimulus_code>',
	'Class:MailInboxStandard/Attribute:ticket_update_values' => 'Values for updated ticket',
	'Class:MailInboxStandard/Attribute:ticket_update_values+' => 'Values applied to an existing ticket when it is updated by an incoming e-mail (one attcode:value per line). Placeholders such as $mail->subject$, $sender->name$, $this->ref$ and $current_datetime$ can be used.',
	'Class:MailInboxStandard/Attribute:stimuli_on_create' => 'Stimuli to apply on creation',
	'Class:MailInboxStandard/Attribute:stimuli_on_create+' => 'Apply a stimulus right after a ticket has been created, when it is in a given state',
	'Class:MailInboxStandard/Attribute:stimuli_on_create?' => 'A list of state_code:stimulus_code (one per line) to define the stimulus to apply (only after creating a new ticket), for the given state of the ticket. This is useful for example to automatically assign a new ticket. Use the format <state_code>:<stimulus_code>',
	'MailInbox:Error:StimuliInvalidLine' => '%1$s: the line "%2$s" is invalid. Use the format <state_code>:<stimulus_code>.',
	'MailInbox:Error:StimuliUnknownState' => '%1$s: "%2$s" is not a state of the target class "%3$s". Valid states: %4$s.',
	'MailInbox:Error:StimuliUnknownStimulus' => '%1$s: "%2$s" is not a stimulus of the target class "%3$s". Valid stimuli: %4$s.',
	'MailInbox:Error:StimuliNoTransition' => '%1$s: the stimulus "%2$s" cannot be applied in the state "%3$s" of the target class "%4$s".',
	'MailInbox:Error:StimuliDuplicateState' => '%1$s: the state "%2$s" is configured more than once.',


	'Class:MailInboxStandard/Attribute:trace' => 'Debug trace',
	'Class:MailInboxStandard/Attribute:trace/Value:yes' => 'Yes',
	'Class:MailInboxStandard/Attribute:trace/Value:no' => 'No',
	  
	   
	'Class:MailInboxStandard/Attribute:debug_log' => 'Debug Log',
	
	'Class:MailInboxStandard/Attribute:error_behavior' => 'Behaviour when error occurs during processing',
	'Class:MailInboxStandard/Attribute:error_behavior/Value:delete' => 'Delete the message from the mailbox',
	'Class:MailInboxStandard/Attribute:error_behavior/Value:mark_as_error' => 'Mark as Error', 
	'Class:MailInboxStandard/Attribute:notify_errors_to' => 'Contacts to notify on error',
	'Class:MailInboxStandard/Attribute:notify_errors_to+' => 'OQL query returning the Person(s) (e.g. "SELECT Person WHERE email = \'admin@example.com\'") to whom e-mails in error will be forwarded.',
	'Class:MailInboxStandard/Attribute:notify_from' => 'Mail From Address',
	
	'Class:MailInboxStandard/Attribute:mail_aliases' => 'Mail Aliases',
	'Class:MailInboxStandard/Attribute:mail_aliases+' => 'Mail Aliases: one per line. Regex patterns are allowed.',

	'Class:MailInboxStandard/Attribute:authentication_results_authserv_id' => 'Trusted Authentication-Results server ID',
	'Class:MailInboxStandard/Attribute:authentication_results_authserv_id+' => 'Hostname (authserv-id) of the mail server that actually authenticates incoming mail for this mailbox (e.g. "mx.google.com"). When set, SPF/DKIM checks (used to trust the caller\'s address) only consider the "Authentication-Results" header added by this server, ignoring any other occurrence - which could otherwise be forged by the sender. Leave empty to trust whichever occurrence comes first (previous behaviour).',

	'Class:MailInboxStandard/Attribute:oauth_provider' => 'Oauth provider',
	'Class:MailInboxStandard/Attribute:oauth_provider+' => '',
	'Class:MailInboxStandard/Attribute:oauth_client_id' => 'OAuth client',
	'Class:MailInboxStandard/Attribute:oauth_client_id+' => '',
	
	// Policy: Attachments - Criteria
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_image_min_width' => 'Min. width (px)',
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_image_min_width+' => 'Minimum image width (px). Must be at least 1. Images which are too small, will not be processed.',
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_image_max_width' => 'Max. width (px)',
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_image_max_width+' => 'Maximum image width (px). Set to 0 to accept any width. If the php-gd extension is installed, larger images will be resized. Otherwise, they will not be processed.',
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_image_min_height' => 'Min. height (px)',
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_image_min_height+' => 'Minimum height (px). Must be at least 1.',
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_image_max_height' => 'Max. height (px)',
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_image_max_height+' => 'Maximum height (px). Set to 0 to accept any height. If the php-gd extension is installed, larger images will be resized. Otherwise, they will not be processed.',

	'Class:MailInboxStandard/Attribute:step_attachment_criteria_exclude_mimetypes' => 'Exclude MIME types',
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_exclude_mimetypes+' => 'Attachments of these MIME types will not be processed. Specify one per line.',
	
	// Sender authentication (SPF/DKIM/DMARC)
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_failures' => 'Authentication results treated as failure',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_failures+' => 'Results reported by the receiving mail server (Authentication-Results) for which the sender is not trusted. When any of these is detected, the configured behaviour is applied and no later step trusts the sender\'s address (e.g. to match the caller). Only applies when this policy is not inactive.',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_failures/Value:spf_fail' => 'SPF: fail',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_failures/Value:spf_softfail' => 'SPF: softfail',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_failures/Value:dkim_fail' => 'DKIM: fail',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_failures/Value:dkim_softfail' => 'DKIM: softfail',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_failures/Value:dkim_permerror' => 'DKIM: permanent error',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_failures/Value:dmarc_fail' => 'DMARC: fail',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_behavior' => 'Behaviour on violation',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_behavior/Value:delete' => 'Delete the message from the mailbox',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_behavior/Value:do_nothing' => 'Do nothing',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_behavior/Value:inactive' => 'Inactive',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_behavior/Value:mark_as_undesired' => 'Mark as Undesired / Temporarily keep the e-mail',

	// Policy: mail size too large
	'Class:MailInboxStandard/Attribute:policy_mail_size_too_big_behavior' => 'Behaviour on violation',
	'Class:MailInboxStandard/Attribute:policy_mail_size_too_big_behavior/Value:delete' => 'Delete the message from the mailbox',
	'Class:MailInboxStandard/Attribute:policy_mail_size_too_big_behavior/Value:do_nothing' => 'Do nothing',
	'Class:MailInboxStandard/Attribute:policy_mail_size_too_big_behavior/Value:inactive' => 'Inactive',
	'Class:MailInboxStandard/Attribute:policy_mail_size_too_big_behavior/Value:mark_as_undesired' => 'Mark as Undesired / Temporarily keep the e-mail',
	'Class:MailInboxStandard/Attribute:policy_mail_size_too_big_max_size_MB' => 'Max size (MB)',
	'Error:MailInboxStandard/Attribute:policy_mail_size_too_big_max_size_MB+' => 'Maximum size of e-mail and its attachments. Larger e-mails will not be processed. Set to 0 to disable.',
	'Class:MailInboxStandard/Attribute:policy_attachment_max_size_behavior' => 'Behaviour on violation',
	'Class:MailInboxStandard/Attribute:policy_attachment_max_size_behavior/Value:delete' => 'Delete the message from the mailbox',
	'Class:MailInboxStandard/Attribute:policy_attachment_max_size_behavior/Value:do_nothing' => 'Do nothing',
	'Class:MailInboxStandard/Attribute:policy_attachment_max_size_behavior/Value:fallback_ignore_large_attachments' => 'Fallback: ignore large attachments',
	'Class:MailInboxStandard/Attribute:policy_attachment_max_size_behavior/Value:inactive' => 'Inactive',
	'Class:MailInboxStandard/Attribute:policy_attachment_max_size_behavior/Value:mark_as_undesired' => 'Mark as Undesired / Temporarily keep the e-mail',
	'Class:MailInboxStandard/Attribute:policy_attachment_max_size_max_size_MB' => 'Max attachment size (MB)',
	'Class:MailInboxStandard/Attribute:policy_attachment_max_size_max_size_MB+' => 'Maximum size of each individual attachment. Larger attachments are handled according to the behavior. Set to 0 to disable.',
	
	// Policy: attachment - forbidden MIME type
	'Class:MailInboxStandard/Attribute:policy_attachment_forbidden_mimetype_behavior' => 'Behaviour on violation',
	'Class:MailInboxStandard/Attribute:policy_attachment_forbidden_mimetype_behavior/Value:fallback_ignore_forbidden_attachments' => 'Fallback: ignore forbidden attachments',
	'Class:MailInboxStandard/Attribute:policy_attachment_forbidden_mimetype_behavior/Value:delete' => 'Delete the message from the mailbox',
	'Class:MailInboxStandard/Attribute:policy_attachment_forbidden_mimetype_behavior/Value:do_nothing' => 'Do nothing',
	'Class:MailInboxStandard/Attribute:policy_attachment_forbidden_mimetype_behavior/Value:inactive' => 'Inactive',
	'Class:MailInboxStandard/Attribute:policy_attachment_forbidden_mimetype_behavior/Value:mark_as_undesired' => 'Mark as Undesired / Temporarily keep the e-mail',
	'Class:MailInboxStandard/Attribute:policy_attachment_forbidden_mimetype_mimetypes' => 'MIME Types (one per line)',
	
	// Policy: no subject
	'Class:MailInboxStandard/Attribute:policy_no_subject_behavior' => 'Behaviour on violation',
	'Class:MailInboxStandard/Attribute:policy_no_subject_behavior/Value:fallback_default_subject' => 'Fallback: use default subject',
	'Class:MailInboxStandard/Attribute:policy_no_subject_behavior/Value:delete' => 'Delete the message from the mailbox',
	'Class:MailInboxStandard/Attribute:policy_no_subject_behavior/Value:do_nothing' => 'Do nothing',
	'Class:MailInboxStandard/Attribute:policy_no_subject_behavior/Value:inactive' => 'Inactive',
	'Class:MailInboxStandard/Attribute:policy_no_subject_behavior/Value:mark_as_undesired' => 'Mark as Undesired / Temporarily keep the e-mail',
	'Class:MailInboxStandard/Attribute:policy_no_subject_default_value' => 'Default subject',
	
	// Policy: unknown caller
	'Class:MailInboxStandard/Attribute:policy_unknown_caller_behavior' => 'Behaviour on violation',
	'Class:MailInboxStandard/Attribute:policy_unknown_caller_behavior/Value:fallback_create_person' => 'Fallback: create person',
	'Class:MailInboxStandard/Attribute:policy_unknown_caller_behavior/Value:delete' => 'Delete the message from the mailbox',
	'Class:MailInboxStandard/Attribute:policy_unknown_caller_behavior/Value:mark_as_undesired' =>  'Mark as Undesired / Temporarily keep the e-mail',
	'Class:MailInboxStandard/Attribute:policy_unknown_caller_default_values' => 'Default values for new person (one per line, example: org_id:1)',
	
	// Policy: other recipients
	'Class:MailInboxStandard/Attribute:policy_other_recipients_behavior' => 'Behaviour on violation',
	'Class:MailInboxStandard/Attribute:policy_other_recipients_behavior/Value:fallback_add_existing_other_contacts' => 'Fallback: link only existing contacts',
	'Class:MailInboxStandard/Attribute:policy_other_recipients_behavior/Value:fallback_add_other_contacts' => 'Fallback: always link contact, create contact if necessary',
	'Class:MailInboxStandard/Attribute:policy_other_recipients_behavior/Value:fallback_ignore_other_contacts' => 'Fallback: ignore all other contacts',
	'Class:MailInboxStandard/Attribute:policy_other_recipients_behavior/Value:delete' => 'Delete the message from the mailbox',
	'Class:MailInboxStandard/Attribute:policy_other_recipients_behavior/Value:do_nothing' => 'Do nothing',
	'Class:MailInboxStandard/Attribute:policy_other_recipients_behavior/Value:inactive' => 'Inactive',
	'Class:MailInboxStandard/Attribute:policy_other_recipients_behavior/Value:mark_as_undesired' => 'Mark as Undesired / Temporarily keep the e-mail',
	'Class:MailInboxStandard/Attribute:policy_other_recipients_default_values' => 'Default values for new person (one per line, example: org_id:1)',
	
	// Policy: closed ticket
	'Class:MailInboxStandard/Attribute:policy_ticket_closed_behavior' => 'Behaviour on violation',
	'Class:MailInboxStandard/Attribute:policy_ticket_closed_behavior+' => 'Hint: by default closed tickets can not be reopened. This requires datamodel changes.',
	'Class:MailInboxStandard/Attribute:policy_ticket_closed_behavior/Value:fallback_reopen' => 'Fallback: reopen ticket',
	'Class:MailInboxStandard/Attribute:policy_ticket_closed_behavior/Value:delete' => 'Delete the message from the mailbox',
	'Class:MailInboxStandard/Attribute:policy_ticket_closed_behavior/Value:do_nothing' => 'Do nothing',
	'Class:MailInboxStandard/Attribute:policy_ticket_closed_behavior/Value:inactive' => 'Inactive',
	'Class:MailInboxStandard/Attribute:policy_ticket_closed_behavior/Value:mark_as_undesired' => 'Mark as Undesired / Temporarily keep the e-mail',
	
	// Policy: resolved ticket
	'Class:MailInboxStandard/Attribute:policy_ticket_resolved_behavior' => 'Behaviour on violation',
	'Class:MailInboxStandard/Attribute:policy_ticket_resolved_behavior/Value:fallback_reopen' => 'Fallback: reopen ticket',
	'Class:MailInboxStandard/Attribute:policy_ticket_resolved_behavior/Value:delete' => 'Delete the message from the mailbox',
	'Class:MailInboxStandard/Attribute:policy_ticket_resolved_behavior/Value:do_nothing' => 'Do nothing',
	'Class:MailInboxStandard/Attribute:policy_ticket_resolved_behavior/Value:inactive' => 'Inactive',
	'Class:MailInboxStandard/Attribute:policy_ticket_resolved_behavior/Value:mark_as_undesired' => 'Mark as Undesired / Temporarily keep the e-mail',
	 
	// Policy: unknown ticket
	'Class:MailInboxStandard/Attribute:policy_ticket_unknown_behavior' => 'Behaviour on violation', 
	'Class:MailInboxStandard/Attribute:policy_ticket_unknown_behavior/Value:delete' => 'Delete the message from the mailbox',
	'Class:MailInboxStandard/Attribute:policy_ticket_unknown_behavior/Value:do_nothing' => 'Do nothing',
	'Class:MailInboxStandard/Attribute:policy_ticket_unknown_behavior/Value:inactive' => 'Inactive',
	'Class:MailInboxStandard/Attribute:policy_ticket_unknown_behavior/Value:mark_as_undesired' => 'Mark as Undesired / Temporarily keep the e-mail',
	
	// Policy: undesired title patterns
	'Class:MailInboxStandard/Attribute:policy_undesired_pattern_behavior' => 'Behaviour on violation', 
	'Class:MailInboxStandard/Attribute:policy_undesired_pattern_behavior/Value:delete' => 'Delete the message from the mailbox',
	'Class:MailInboxStandard/Attribute:policy_undesired_pattern_behavior/Value:do_nothing' => 'Do nothing',
	'Class:MailInboxStandard/Attribute:policy_undesired_pattern_behavior/Value:inactive' => 'Inactive',
	'Class:MailInboxStandard/Attribute:policy_undesired_pattern_behavior/Value:mark_as_undesired' => 'Mark as Undesired / Temporarily keep the e-mail',
	'Class:MailInboxStandard/Attribute:policy_undesired_pattern_patterns' => 'Undesired patterns in subject (regex patterns, one per line)', 
	
	
	// Policy: remove parts of title
	'Class:MailInboxStandard/Attribute:policy_remove_pattern_behavior' => 'Remove patterns from subject', 
	'Class:MailInboxStandard/Attribute:policy_remove_pattern_behavior/Value:do_nothing' => 'Do nothing',
	'Class:MailInboxStandard/Attribute:policy_remove_pattern_behavior/Value:inactive' => 'Inactive',
	'Class:MailInboxStandard/Attribute:policy_remove_pattern_behavior/Value:fallback_remove' => 'Remove part(s) from subject',
	'Class:MailInboxStandard/Attribute:policy_remove_pattern_patterns' => 'Patterns to remove from subject (regex patterns, one per line)', 
	
	// Policy: Caller must be same as original ticket caller
	'Class:MailInboxStandard/Attribute:policy_other_email_caller_than_ticket_caller_behavior' => 'Behaviour on violation',
	'Class:MailInboxStandard/Attribute:policy_other_email_caller_than_ticket_caller_behavior/Value:delete' => 'Delete the message from the mailbox',
	'Class:MailInboxStandard/Attribute:policy_other_email_caller_than_ticket_caller_behavior/Value:do_nothing' => 'Do nothing',
	'Class:MailInboxStandard/Attribute:policy_other_email_caller_than_ticket_caller_behavior/Value:inactive' => 'Inactive',
	'Class:MailInboxStandard/Attribute:policy_other_email_caller_than_ticket_caller_behavior/Value:mark_as_undesired' => 'Mark as Undesired / Temporarily keep the e-mail',
	
	// Policy: Auto reply
	'Class:MailInboxStandard/Attribute:policy_autoreply_behavior' => 'Behaviour on violation',
	'Class:MailInboxStandard/Attribute:policy_autoreply_behavior/Value:delete' => 'Delete the message from the mailbox',
	'Class:MailInboxStandard/Attribute:policy_autoreply_behavior/Value:do_nothing' => 'Do nothing',
	'Class:MailInboxStandard/Attribute:policy_autoreply_behavior/Value:inactive' => 'Inactive',
	'Class:MailInboxStandard/Attribute:policy_autoreply_behavior/Value:mark_as_undesired' => 'Mark as Undesired / Temporarily keep the e-mail',
	
	// Policy: Non Delivery Report
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_behavior' => 'Behaviour on violation',
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_behavior/Value:delete' => 'Delete the message from the mailbox',
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_behavior/Value:do_nothing' => 'Do nothing',
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_behavior/Value:inactive' => 'Inactive',
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_behavior/Value:mark_as_undesired' => 'Mark as undesired',
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_mark_caller_as_inactive' => 'Mark caller as inactive',
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_mark_caller_as_inactive+' => 'The caller will be marked as inactive, if the mail delivery failure seems to be permanent and there is high confidence the recipient is no longer reachable through this e-mail address.',
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_mark_caller_as_inactive/Value:yes' => 'Yes',
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_mark_caller_as_inactive/Value:no' => 'No',

	// Step: Update caller attributes
	'Class:MailInboxStandard/Attribute:step_update_caller_attributes' => 'Update caller attributes (one per line, example: status:active)',
	'Class:MailInboxStandard/Attribute:step_update_caller_attributes+' => 'Applied to the caller\'s Person record whenever a successfully processed e-mail is matched to an existing contact. Leave empty to not update anything. Mail placeholders (e.g. $mail->caller_email$) can be used in the values.',

	// Policy: Sender Email Address
	'Class:MailInboxStandard/Attribute:policy_sender_email_address_behavior' => 'Behaviour on violation',
	'Class:MailInboxStandard/Attribute:policy_sender_email_address_behavior/Value:delete' => 'Delete the message from the mailbox',
	'Class:MailInboxStandard/Attribute:policy_sender_email_address_behavior/Value:do_nothing' => 'Do nothing',
	'Class:MailInboxStandard/Attribute:policy_sender_email_address_behavior/Value:inactive' => 'Inactive',
	'Class:MailInboxStandard/Attribute:policy_sender_email_address_behavior/Value:mark_as_undesired' => 'Mark as undesired',
	'Class:MailInboxStandard/Attribute:policy_sender_email_address_patterns' => 'Patterns',
	'Class:MailInboxStandard/Attribute:policy_sender_email_address_patterns+' => 'Any e-mail where the sender\'s e-mail address matches one of the defined regex patterns (one per line), will be considered a violation.',

	
	
	// Headers
	'MailInbox:Server' => 'Mailbox Configuration',
	'MailInbox:Server+' => 'Connection to the mail server. The connection is encrypted by default and the certificate of the server is validated. Only disable the validation for a server with an untrusted certificate: credentials and mail content are then exposed to man-in-the-middle attacks.',
	'MailInbox:Behavior' => 'Behaviour on Incoming e-mails',
	'MailInbox:Errors' => 'E-mails in error',
	'MailInbox:Settings' => 'Settings',

	// Validation messages
	'MailInbox:Error:TargetFolderRequired' => 'The target folder must be specified for an active mailbox.',
	'MailInbox:Error:CaseLogAttCodeRequired' => 'The case log attribute code must be a valid attribute of the target class \'%1$s\'.',
	'MailInbox:Error:DescriptionOrCaseLogAttCodeRequired' => 'Either the description attribute code or the case log attribute code must be a valid attribute of the target class \'%1$s\'.',
	'MailInbox:Error:DescriptionAttCodeMustHaveMaxSize' => 'The description attribute \'%1$s\' of the target class \'%2$s\' does not have a maximum size, and can not be used to store the initial ticket description.',

	// Steps
	'MailInbox:StepAttachmentCriteria' => 'Embedded e-mail images',
	'MailInbox:StepAttachmentCriteria+' => 'Rules for images in incoming e-mails: images that are too small (such as signature logos) are ignored; images that are too large are resized if php-gd is available.',
	'MailInbox:PolicySenderAuthentication' => 'Sender authentication (SPF/DKIM/DMARC)',
	'MailInbox:PolicySenderAuthentication+' => 'Distrusts senders based on the SPF, DKIM and DMARC results reported by the receiving mail server. Only works if that server adds an Authentication-Results header.',
	'MailInbox:PolicyMailSize' => 'Mail Size',
	'MailInbox:PolicyMailSize+' => 'Handles e-mails (including attachments) that are larger than the maximum size.',
	'MailInbox:PolicyAttachmentMaxSize' => 'Attachment - Maximum size',
	'MailInbox:PolicyAttachmentMaxSize+' => 'Handles e-mails with an attachment that is larger than the maximum size.',
	'MailInbox:PolicyAttachmentForbiddenMimeType' => 'Attachment - Forbidden MIME type',
	'MailInbox:PolicyAttachmentForbiddenMimeType+' => 'Handles e-mails with an attachment of a forbidden MIME type, based on both the declared type and the detected content.',
	'MailInbox:PolicyAttachmentIgnoredMimeType' => 'Attachment - Ignored MIME type',
	'MailInbox:PolicyAttachmentIgnoredMimeType+' => 'Attachments of these MIME types are skipped. The e-mail itself is still processed.',
	'MailInbox:PolicyUndesiredPattern' => 'Undesired title patterns',
	'MailInbox:PolicyUndesiredPattern+' => 'E-mails with a subject that matches one of the regular expressions are considered undesired.',
	'MailInbox:PolicyRemovePattern' => 'Remove unwanted title patterns',
	'MailInbox:PolicyRemovePattern+' => 'Removes the parts of the subject that match these regular expressions, so they do not end up in the ticket title.',
	'MailInbox:PolicyIgnorePattern' => 'Ignore unwanted title patterns',
	'MailInbox:PolicyIgnorePattern+' => 'Parts of the subject that match these regular expressions are ignored when the ticket reference is searched, for example when another service desk uses a similar reference.',
	'MailInbox:PolicyResolvedTicket' => 'Resolved tickets',
	'MailInbox:PolicyResolvedTicket+' => 'Handles replies to a resolved ticket: apply the behaviour, or reopen the ticket.',
	'MailInbox:PolicyClosedTicket' => 'Closed tickets',
	'MailInbox:PolicyClosedTicket+' => 'Handles replies to a closed ticket. By default closed tickets can not be reopened; this requires datamodel changes.',
	'MailInbox:PolicyUnknownTicket' => 'Unknown tickets',
	'MailInbox:PolicyUnknownTicket+' => 'Handles e-mails with a ticket reference in the subject that does not match an existing ticket.',
	'MailInbox:PolicyNoSubject' => 'No subject',
	'MailInbox:PolicyNoSubject+' => 'Handles e-mails without a subject: apply the behaviour, or use a default subject.',
	'MailInbox:PolicyUnknownCaller' => 'Unknown caller',
	'MailInbox:PolicyUnknownCaller+' => 'Handles e-mails from a sender who is not a known person: apply the behaviour, or create a person with the default values.',
	'MailInbox:PolicyOtherRecipients' => 'Other recipients specified in To: or CC:',
	'MailInbox:PolicyOtherRecipients+' => 'Handles e-mails with other recipients than this mailbox in To: or CC:. They can be ignored, or linked to the ticket (existing contacts only, or created when necessary).',
	'MailInbox:PolicyOtherEmailCallerThanTicketCaller' => 'Limit accepted e-mail replies to original ticket caller\'s e-mail address',
	'MailInbox:PolicyOtherEmailCallerThanTicketCaller+' => 'Only accepts replies to a ticket from the original caller. Replies from other senders are handled according to the behaviour, which helps against forged replies.',
	'MailInbox:PolicyAutoReply' => 'Auto reply',
	'MailInbox:PolicyAutoReply+' => 'Handles automatically generated e-mails, such as out-of-office replies, to avoid mail loops with other systems.',
	'MailInbox:PolicyNonDeliveryReport' => 'Non Delivery Reports',
	'MailInbox:PolicyNonDeliveryReport+' => 'Handles non-delivery reports (bounces). The caller can be marked as inactive if the failure appears to be permanent.',
	'MailInbox:StepUpdateCallerAttributes' => 'Update caller attributes',
	'MailInbox:StepUpdateCallerAttributes+' => 'Updates attributes of the caller\'s person whenever an e-mail is matched to an existing contact.',
	'MailInbox:PolicySenderEmailAddress' => 'Block senders using e-mail address patterns',
	'MailInbox:PolicySenderEmailAddress+' => 'Handles e-mails where the sender\'s e-mail address matches one of the regular expressions.',

	// Validation messages
	'MailInbox:Error:NotifyErrorsToMustTargetContact' => 'The query to select the %1$s must target the \'Contact\' class (or a subclass such as \'Person\' or \'Team\'), not \'%2$s\'.',
	'Class:TriggerOnMailUpdate/Error:InvalidFilterArgument' => '%1$s: unsupported query argument \':%2$s\'. Available: :this->(attribute of the target class), :sender->(attribute of Person), :mail->(one of: %3$s), %4$s.',

	'Menu:MailInboxes' => 'Incoming E-mail Inboxes',
	'Menu:MailInboxes+' => 'Configuration of Inboxes to scan for incoming e-mails',
	 
	'MailInboxStandard:DebugTrace' => 'Debug Trace',
	'MailInboxStandard:DebugTraceNotActive' => 'Activate the debug trace on this Inbox to see a detailed log of what happens.',
	'MailInboxStandard:DebugTraceAccessDenied' => 'You are not allowed to view the debug trace of this Inbox.',
	
	'MailPolicy:CreateOrUpdateTicket:NoDescriptionProvided' => 'No description provided',
	
	// OAuth2
	'UI:OAuthEmailSynchro:Wizard:ResultConf:Panel:Title' => 'Create a Mailbox',
	'UI:OAuthEmailSynchro:Wizard:ResultConf:Panel:Description' => 'Create a new Mailbox to fetch e-mails from a remote mail provider using this OAuth connection as authentication method',
	'UI:OAuthEmailSynchro:Wizard:ResultConf:Panel:CreateNewMailbox' => 'Create a new mailbox',
	'UI:OAuthEmailSynchro:Error:UnknownVendor' => 'OAuth provider %1$s does not exist',
	
	// lnkEmailUidToTicket
	'Class:lnkEmailUidToTicket' => 'Link Email UID / Ticket',
	'Class:lnkEmailUidToTicket/Attribute:message_uid' => 'Message UID',
	'Class:lnkEmailUidToTicket/Attribute:ticket_id' => 'Ticket ID',
	'Class:lnkEmailUidToTicket/Attribute:mailbox_id' => 'Mailbox ID',
	'Class:lnkEmailUidToTicket/UniquenessRule:unique_message_uid_and_mailbox_id_and_ticket_id' => 'The combination of mailbox ID, message UID and ticket ID must be unique.',
	
	
));
