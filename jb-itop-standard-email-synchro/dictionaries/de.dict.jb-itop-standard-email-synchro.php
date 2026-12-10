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

Dict::Add('DE DE', 'German', 'Deutsch', array(

	// Dictionary entries go here
	'Class:MailInboxStandard' => 'IMAP-Postfach',
	'Class:MailInboxStandard+' => 'Quelle für eingehende E-Mails',
	'Class:MailInboxStandard/Attribute:behavior' => 'Verhalten bei der Verarbeitung einer E-Mail',
	'Class:MailInboxStandard/Attribute:behavior/Value:create_only' => 'Neue Tickets erstellen',
	'Class:MailInboxStandard/Attribute:behavior/Value:update_only' => 'Bestehende Tickets aktualisieren',
	'Class:MailInboxStandard/Attribute:behavior/Value:both' => 'Tickets erstellen oder aktualisieren',

	'Class:MailInboxStandard/Attribute:email_storage' => 'Nach der Verarbeitung der E-Mail',
	'Class:MailInboxStandard/Attribute:email_storage+' => 'Aktion, die nach der Verarbeitung der E-Mail ausgeführt werden soll. Für beste Leistung: wenn eine Archivierung gewünscht ist, wird empfohlen, erfolgreich verarbeitete E-Mails in einen anderen Ordner zu verschieben.',
	'Class:MailInboxStandard/Attribute:email_storage/Value:keep' => 'Im selben Ordner belassen',
	'Class:MailInboxStandard/Attribute:email_storage/Value:delete' => 'Sofort löschen',
	'Class:MailInboxStandard/Attribute:email_storage/Value:move' => 'In einen anderen Ordner verschieben',

	'Class:MailInboxStandard/Attribute:target_class' => 'Ticketklasse',
	'Class:MailInboxStandard/Attribute:target_class/Value:Incident' => 'Störung',
	'Class:MailInboxStandard/Attribute:target_class/Value:UserRequest' => 'Benutzeranfrage',
	'Class:MailInboxStandard/Attribute:target_class/Value:Change' => 'Änderung',
	'Class:MailInboxStandard/Attribute:target_class/Value:Change+' => '',
	'Class:MailInboxStandard/Attribute:target_class/Value:RoutineChange' => 'Routineänderung',
	'Class:MailInboxStandard/Attribute:target_class/Value:RoutineChange+' => '',
	'Class:MailInboxStandard/Attribute:target_class/Value:NormalChange' => 'Normale Änderung',
	'Class:MailInboxStandard/Attribute:target_class/Value:NormalChange+' => '',
	'Class:MailInboxStandard/Attribute:target_class/Value:EmergencyChange' => 'Notfalländerung',
	'Class:MailInboxStandard/Attribute:target_class/Value:EmergencyChange+' => '',
	'Class:MailInboxStandard/Attribute:target_class/Value:Problem' => 'Problem',
	'Class:MailInboxStandard/Attribute:target_class/Value:Problem+' => '',
	'Class:MailInboxStandard/Attribute:debug_trace' => 'Debug-Trace',
	'Class:MailInboxStandard/Attribute:debug_trace+' => '',
	'Class:MailInboxStandard/Attribute:target_folder' => 'Zielordner',
	'Class:MailInboxStandard/Attribute:target_folder+' => 'Die E-Mail wird nach der Verarbeitung (per IMAP-Protokoll) in diesen Zielordner verschoben. Denken Sie daran, die Einstellung "Nach der Verarbeitung der E-Mail" auf "In einen anderen Ordner verschieben" zu setzen.',

	'Class:MailInboxStandard/Attribute:attcode_description' => 'Beschreibungsattribut',
	'Class:MailInboxStandard/Attribute:attcode_description+' => 'Attributcode der Zielklasse, der die anfängliche Ticketbeschreibung erhalten soll. Standard: "description", wenn leer gelassen.',
	'Class:MailInboxStandard/Attribute:attcode_caselog' => 'Attribut des Journals (Case Log)',
	'Class:MailInboxStandard/Attribute:attcode_caselog+' => 'Attributcode der Zielklasse (Journal), der neue Einträge erhalten soll, wenn das Ticket erstellt und/oder aktualisiert wird. Standard: "public_log", wenn leer oder ungültig.',
	'Class:MailInboxStandard/Attribute:caselog_entry_on_create' => 'Fallprotokolleintrag beim Erstellen hinzufügen',
	'Class:MailInboxStandard/Attribute:caselog_entry_on_create+' => 'Gibt an, ob beim Erstellen des Tickets zusätzlich zur Beschreibung auch ein erster Fallprotokolleintrag (siehe „Fallprotokoll-Attribut“) hinzugefügt werden soll.',

	'Class:MailInboxStandard/Attribute:ticket_default_values' => 'Standardwerte für neues Ticket',
	'Class:MailInboxStandard/Attribute:ticket_default_title' => 'Standardtitel (wenn Betreff leer ist)',
	'Class:MailInboxStandard/Attribute:title_pattern+' => 'Im Betreff zu suchendes Muster',
	'Class:MailInboxStandard/Attribute:title_pattern' => 'Titelmuster',
	'Class:MailInboxStandard/Attribute:title_pattern?' => 'Verwenden Sie PCRE-Syntax einschließlich Start- und End-Trennzeichen, um festzulegen, wie die Ticketreferenz (Muster) aussieht, damit E-Mails mit Tickets verknüpft werden können.',
	'MailInbox:TitlePatternWarning' => 'Verlassen Sie sich nur auf ein Muster, das einer zufälligen, nicht erratbaren Kennung entspricht: Wer eine E-Mail an dieses Postfach senden kann und eine passende Referenz errät, kann dem Ticket eine Nachricht hinzufügen. Eine fortlaufende Referenz wie R-123456 ist vorhersehbar.',

	'Class:MailInboxStandard/Attribute:title_pattern_ignore_patterns' => 'Muster im Betreff ignorieren (reguläre Ausdrücke, einer pro Zeile)',

	'Class:MailInboxStandard/Attribute:stimuli' => 'Anzuwendende Stimuli bei Aktualisierung',
	'Class:MailInboxStandard/Attribute:stimuli+' => 'Einen Stimulus anwenden, wenn sich das Ticket in einem bestimmten Zustand befindet',
	'Class:MailInboxStandard/Attribute:stimuli?' => 'Eine Liste von Zustandscode:Stimuluscode (einer pro Zeile), um den anzuwendenden Stimulus festzulegen (nur nach der Aktualisierung eines bestehenden Tickets) für den jeweiligen Zustand des Tickets. Dies ist zum Beispiel nützlich, um ein Ticket, das sich im Zustand "wartend" befindet, automatisch neu zuzuweisen. Verwenden Sie das Format <zustandscode>:<stimuluscode>',
	'Class:MailInboxStandard/Attribute:ticket_update_values' => 'Werte für aktualisiertes Ticket',
	'Class:MailInboxStandard/Attribute:ticket_update_values+' => 'Werte, die auf ein bestehendes Ticket angewendet werden, wenn es durch eine eingehende E-Mail aktualisiert wird (ein Attributcode:Wert pro Zeile). Platzhalter wie $mail->subject$, $sender->name$, $this->ref$ und $current_datetime$ können verwendet werden.',
	'Class:MailInboxStandard/Attribute:stimuli_on_create' => 'Anzuwendende Stimuli bei Erstellung',
	'Class:MailInboxStandard/Attribute:stimuli_on_create+' => 'Einen Stimulus direkt nach der Erstellung eines Tickets anwenden, wenn es sich in einem bestimmten Zustand befindet',
	'Class:MailInboxStandard/Attribute:stimuli_on_create?' => 'Eine Liste von Zustandscode:Stimuluscode (einer pro Zeile), um den anzuwendenden Stimulus festzulegen (nur nach dem Erstellen eines neuen Tickets), für den jeweiligen Zustand des Tickets. Nützlich z. B., um ein neues Ticket automatisch zuzuweisen. Format: <Zustandscode>:<Stimuluscode>',
	'MailInbox:Error:StimuliInvalidLine' => '%1$s: Die Zeile "%2$s" ist ungültig. Verwenden Sie das Format <zustandscode>:<stimuluscode>.',
	'MailInbox:Error:StimuliUnknownState' => '%1$s: "%2$s" ist kein Zustand der Zielklasse "%3$s". Gültige Zustände: %4$s.',
	'MailInbox:Error:StimuliUnknownStimulus' => '%1$s: "%2$s" ist kein Stimulus der Zielklasse "%3$s". Gültige Stimuli: %4$s.',
	'MailInbox:Error:StimuliNoTransition' => '%1$s: Der Stimulus "%2$s" kann im Zustand "%3$s" der Zielklasse "%4$s" nicht angewendet werden.',
	'MailInbox:Error:StimuliDuplicateState' => '%1$s: Der Zustand "%2$s" ist mehr als einmal konfiguriert.',


	'Class:MailInboxStandard/Attribute:trace' => 'Debug-Trace',
	'Class:MailInboxStandard/Attribute:trace/Value:yes' => 'Ja',
	'Class:MailInboxStandard/Attribute:trace/Value:no' => 'Nein',

	'Class:MailInboxStandard/Attribute:debug_log' => 'Debug-Protokoll',

	'Class:MailInboxStandard/Attribute:error_behavior' => 'Verhalten bei einem Fehler während der Verarbeitung',
	'Class:MailInboxStandard/Attribute:error_behavior/Value:delete' => 'Die Nachricht aus dem Postfach löschen',
	'Class:MailInboxStandard/Attribute:error_behavior/Value:mark_as_error' => 'Als Fehler markieren',
	'Class:MailInboxStandard/Attribute:notify_errors_to' => 'Bei Fehlern zu benachrichtigende Kontakte',
	'Class:MailInboxStandard/Attribute:notify_errors_to+' => 'OQL-Abfrage, die die Person(en) zurückgibt (z. B. "SELECT Person WHERE email = \'admin@example.com\'"), an die fehlerhafte E-Mails weitergeleitet werden.',
	'Class:MailInboxStandard/Attribute:notify_from' => 'Absenderadresse',

	'Class:MailInboxStandard/Attribute:mail_aliases' => 'E-Mail-Aliasse',
	'Class:MailInboxStandard/Attribute:mail_aliases+' => 'E-Mail-Aliasse: einer pro Zeile. Reguläre Ausdrücke sind zulässig.',

	'Class:MailInboxStandard/Attribute:authentication_results_authserv_id' => 'Vertrauenswürdige Authentication-Results-Server-ID',
	'Class:MailInboxStandard/Attribute:authentication_results_authserv_id+' => 'Hostname (authserv-id) des Mailservers, der eingehende Post für dieses Postfach tatsächlich authentifiziert (z. B. "mx.google.com"). Wenn festgelegt, berücksichtigen SPF/DKIM-Prüfungen (mit denen der Absenderadresse vertraut wird) nur den von diesem Server hinzugefügten "Authentication-Results"-Header und ignorieren jedes andere Vorkommen, das andernfalls vom Absender gefälscht werden könnte. Leer lassen, um dem zuerst gefundenen Vorkommen zu vertrauen (bisheriges Verhalten).',

	'Class:MailInboxStandard/Attribute:oauth_provider' => 'OAuth-Anbieter',
	'Class:MailInboxStandard/Attribute:oauth_provider+' => '',
	'Class:MailInboxStandard/Attribute:oauth_client_id' => 'OAuth-Client',
	'Class:MailInboxStandard/Attribute:oauth_client_id+' => '',

	// Richtlinie: Anhangskriterien
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_image_min_width' => 'Min. Breite (px)',
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_image_min_width+' => 'Mindestbildbreite (px). Muss mindestens 1 sein. Zu kleine Bilder werden nicht verarbeitet.',
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_image_max_width' => 'Max. Breite (px)',
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_image_max_width+' => 'Maximale Bildbreite (px). Auf 0 setzen, um jede Breite zu akzeptieren. Wenn die php-gd-Erweiterung installiert ist, werden größere Bilder verkleinert. Andernfalls werden sie nicht verarbeitet.',
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_image_min_height' => 'Min. Höhe (px)',
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_image_min_height+' => 'Mindesthöhe (px). Muss mindestens 1 sein.',
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_image_max_height' => 'Max. Höhe (px)',
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_image_max_height+' => 'Maximale Höhe (px). Auf 0 setzen, um jede Höhe zu akzeptieren. Wenn die php-gd-Erweiterung installiert ist, werden größere Bilder verkleinert. Andernfalls werden sie nicht verarbeitet.',

	'Class:MailInboxStandard/Attribute:step_attachment_criteria_exclude_mimetypes' => 'MIME-Typen ausschließen',
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_exclude_mimetypes+' => 'Anhänge dieser MIME-Typen werden nicht verarbeitet. Geben Sie einen pro Zeile an.',

	// Absenderauthentifizierung (SPF/DKIM/DMARC)
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_failures' => 'Als Fehler gewertete Authentifizierungsergebnisse',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_failures+' => 'Vom empfangenden Mailserver gemeldete Ergebnisse (Authentication-Results), bei denen dem Absender nicht vertraut wird. Wird eines davon erkannt, wird das konfigurierte Verhalten angewendet und kein späterer Schritt vertraut der Absenderadresse (z. B. zum Zuordnen des Anrufers). Gilt nur, wenn diese Richtlinie nicht inaktiv ist.',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_failures/Value:spf_fail' => 'SPF: fail',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_failures/Value:spf_softfail' => 'SPF: softfail',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_failures/Value:dkim_fail' => 'DKIM: fail',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_failures/Value:dkim_softfail' => 'DKIM: softfail',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_failures/Value:dkim_permerror' => 'DKIM: permanenter Fehler',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_failures/Value:dmarc_fail' => 'DMARC: fail',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_behavior' => 'Verhalten bei Verstoß',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_behavior/Value:delete' => 'Die Nachricht aus dem Postfach löschen',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_behavior/Value:do_nothing' => 'Nichts tun',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_behavior/Value:inactive' => 'Inaktiv',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_behavior/Value:mark_as_undesired' => 'Als unerwünscht markieren / E-Mail vorübergehend behalten',

	// Richtlinie: E-Mail zu groß
	'Class:MailInboxStandard/Attribute:policy_mail_size_too_big_behavior' => 'Verhalten bei Verstoß',
	'Class:MailInboxStandard/Attribute:policy_mail_size_too_big_behavior/Value:delete' => 'Die Nachricht aus dem Postfach löschen',
	'Class:MailInboxStandard/Attribute:policy_mail_size_too_big_behavior/Value:do_nothing' => 'Nichts tun',
	'Class:MailInboxStandard/Attribute:policy_mail_size_too_big_behavior/Value:inactive' => 'Inaktiv',
	'Class:MailInboxStandard/Attribute:policy_mail_size_too_big_behavior/Value:mark_as_undesired' => 'Als unerwünscht markieren / E-Mail vorübergehend behalten',
	'Class:MailInboxStandard/Attribute:policy_mail_size_too_big_max_size_MB' => 'Max. Größe (MB)',
	'Error:MailInboxStandard/Attribute:policy_mail_size_too_big_max_size_MB+' => 'Maximale Größe der E-Mail und ihrer Anhänge. Größere E-Mails werden nicht verarbeitet. Auf 0 setzen, um zu deaktivieren.',
	'Class:MailInboxStandard/Attribute:policy_attachment_max_size_behavior' => 'Verhalten bei Verstoß',
	'Class:MailInboxStandard/Attribute:policy_attachment_max_size_behavior/Value:delete' => 'Die Nachricht aus dem Postfach löschen',
	'Class:MailInboxStandard/Attribute:policy_attachment_max_size_behavior/Value:do_nothing' => 'Nichts tun',
	'Class:MailInboxStandard/Attribute:policy_attachment_max_size_behavior/Value:fallback_ignore_large_attachments' => 'Rückfalloption: große Anhänge ignorieren',
	'Class:MailInboxStandard/Attribute:policy_attachment_max_size_behavior/Value:inactive' => 'Inaktiv',
	'Class:MailInboxStandard/Attribute:policy_attachment_max_size_behavior/Value:mark_as_undesired' => 'Als unerwünscht markieren / E-Mail vorübergehend behalten',
	'Class:MailInboxStandard/Attribute:policy_attachment_max_size_max_size_MB' => 'Max. Größe eines Anhangs (MB)',
	'Class:MailInboxStandard/Attribute:policy_attachment_max_size_max_size_MB+' => 'Maximale Größe jedes einzelnen Anhangs. Größere Anhänge werden gemäß dem Verhalten behandelt. Auf 0 setzen, um zu deaktivieren.',

	// Richtlinie: Anhang - verbotener MIME-Typ
	'Class:MailInboxStandard/Attribute:policy_attachment_forbidden_mimetype_behavior' => 'Verhalten bei Verstoß',
	'Class:MailInboxStandard/Attribute:policy_attachment_forbidden_mimetype_behavior/Value:fallback_ignore_forbidden_attachments' => 'Rückfalllösung: verbotene Anhänge ignorieren',
	'Class:MailInboxStandard/Attribute:policy_attachment_forbidden_mimetype_behavior/Value:delete' => 'Die Nachricht aus dem Postfach löschen',
	'Class:MailInboxStandard/Attribute:policy_attachment_forbidden_mimetype_behavior/Value:do_nothing' => 'Nichts tun',
	'Class:MailInboxStandard/Attribute:policy_attachment_forbidden_mimetype_behavior/Value:inactive' => 'Inaktiv',
	'Class:MailInboxStandard/Attribute:policy_attachment_forbidden_mimetype_behavior/Value:mark_as_undesired' => 'Als unerwünscht markieren / E-Mail vorübergehend behalten',
	'Class:MailInboxStandard/Attribute:policy_attachment_forbidden_mimetype_mimetypes' => 'MIME-Typen (einer pro Zeile)',

	// Richtlinie: kein Betreff
	'Class:MailInboxStandard/Attribute:policy_no_subject_behavior' => 'Verhalten bei Verstoß',
	'Class:MailInboxStandard/Attribute:policy_no_subject_behavior/Value:fallback_default_subject' => 'Rückfalllösung: Standardbetreff verwenden',
	'Class:MailInboxStandard/Attribute:policy_no_subject_behavior/Value:delete' => 'Die Nachricht aus dem Postfach löschen',
	'Class:MailInboxStandard/Attribute:policy_no_subject_behavior/Value:do_nothing' => 'Nichts tun',
	'Class:MailInboxStandard/Attribute:policy_no_subject_behavior/Value:inactive' => 'Inaktiv',
	'Class:MailInboxStandard/Attribute:policy_no_subject_behavior/Value:mark_as_undesired' => 'Als unerwünscht markieren / E-Mail vorübergehend behalten',
	'Class:MailInboxStandard/Attribute:policy_no_subject_default_value' => 'Standardbetreff',

	// Richtlinie: unbekannter Absender
	'Class:MailInboxStandard/Attribute:policy_unknown_caller_behavior' => 'Verhalten bei Verstoß',
	'Class:MailInboxStandard/Attribute:policy_unknown_caller_behavior/Value:fallback_create_person' => 'Rückfalllösung: Person erstellen',
	'Class:MailInboxStandard/Attribute:policy_unknown_caller_behavior/Value:delete' => 'Die Nachricht aus dem Postfach löschen',
	'Class:MailInboxStandard/Attribute:policy_unknown_caller_behavior/Value:mark_as_undesired' => 'Als unerwünscht markieren / E-Mail vorübergehend behalten',
	'Class:MailInboxStandard/Attribute:policy_unknown_caller_default_values' => 'Standardwerte für neue Person (einer pro Zeile, Beispiel: org_id:1)',

	// Richtlinie: andere Empfänger
	'Class:MailInboxStandard/Attribute:policy_other_recipients_behavior' => 'Verhalten bei Verstoß',
	'Class:MailInboxStandard/Attribute:policy_other_recipients_behavior/Value:fallback_add_existing_other_contacts' => 'Rückfalllösung: nur bestehende Kontakte verknüpfen',
	'Class:MailInboxStandard/Attribute:policy_other_recipients_behavior/Value:fallback_add_other_contacts' => 'Rückfalllösung: Kontakt immer verknüpfen, bei Bedarf erstellen',
	'Class:MailInboxStandard/Attribute:policy_other_recipients_behavior/Value:fallback_ignore_other_contacts' => 'Rückfalllösung: alle anderen Kontakte ignorieren',
	'Class:MailInboxStandard/Attribute:policy_other_recipients_behavior/Value:delete' => 'Die Nachricht aus dem Postfach löschen',
	'Class:MailInboxStandard/Attribute:policy_other_recipients_behavior/Value:do_nothing' => 'Nichts tun',
	'Class:MailInboxStandard/Attribute:policy_other_recipients_behavior/Value:inactive' => 'Inaktiv',
	'Class:MailInboxStandard/Attribute:policy_other_recipients_behavior/Value:mark_as_undesired' => 'Als unerwünscht markieren / E-Mail vorübergehend behalten',
	'Class:MailInboxStandard/Attribute:policy_other_recipients_default_values' => 'Standardwerte für neue Person (einer pro Zeile, Beispiel: org_id:1)',

	// Richtlinie: geschlossenes Ticket
	'Class:MailInboxStandard/Attribute:policy_ticket_closed_behavior' => 'Verhalten bei Verstoß',
	'Class:MailInboxStandard/Attribute:policy_ticket_closed_behavior+' => 'Hinweis: standardmäßig können geschlossene Tickets nicht wieder geöffnet werden. Dies erfordert Änderungen am Datenmodell.',
	'Class:MailInboxStandard/Attribute:policy_ticket_closed_behavior/Value:fallback_reopen' => 'Rückfalllösung: Ticket wieder öffnen',
	'Class:MailInboxStandard/Attribute:policy_ticket_closed_behavior/Value:delete' => 'Die Nachricht aus dem Postfach löschen',
	'Class:MailInboxStandard/Attribute:policy_ticket_closed_behavior/Value:do_nothing' => 'Nichts tun',
	'Class:MailInboxStandard/Attribute:policy_ticket_closed_behavior/Value:inactive' => 'Inaktiv',
	'Class:MailInboxStandard/Attribute:policy_ticket_closed_behavior/Value:mark_as_undesired' => 'Als unerwünscht markieren / E-Mail vorübergehend behalten',

	// Richtlinie: gelöstes Ticket
	'Class:MailInboxStandard/Attribute:policy_ticket_resolved_behavior' => 'Verhalten bei Verstoß',
	'Class:MailInboxStandard/Attribute:policy_ticket_resolved_behavior/Value:fallback_reopen' => 'Rückfalllösung: Ticket wieder öffnen',
	'Class:MailInboxStandard/Attribute:policy_ticket_resolved_behavior/Value:delete' => 'Die Nachricht aus dem Postfach löschen',
	'Class:MailInboxStandard/Attribute:policy_ticket_resolved_behavior/Value:do_nothing' => 'Nichts tun',
	'Class:MailInboxStandard/Attribute:policy_ticket_resolved_behavior/Value:inactive' => 'Inaktiv',
	'Class:MailInboxStandard/Attribute:policy_ticket_resolved_behavior/Value:mark_as_undesired' => 'Als unerwünscht markieren / E-Mail vorübergehend behalten',

	// Richtlinie: unbekanntes Ticket
	'Class:MailInboxStandard/Attribute:policy_ticket_unknown_behavior' => 'Verhalten bei Verstoß',
	'Class:MailInboxStandard/Attribute:policy_ticket_unknown_behavior/Value:delete' => 'Die Nachricht aus dem Postfach löschen',
	'Class:MailInboxStandard/Attribute:policy_ticket_unknown_behavior/Value:do_nothing' => 'Nichts tun',
	'Class:MailInboxStandard/Attribute:policy_ticket_unknown_behavior/Value:inactive' => 'Inaktiv',
	'Class:MailInboxStandard/Attribute:policy_ticket_unknown_behavior/Value:mark_as_undesired' => 'Als unerwünscht markieren / E-Mail vorübergehend behalten',

	// Richtlinie: unerwünschte Titelmuster
	'Class:MailInboxStandard/Attribute:policy_undesired_pattern_behavior' => 'Verhalten bei Verstoß',
	'Class:MailInboxStandard/Attribute:policy_undesired_pattern_behavior/Value:delete' => 'Die Nachricht aus dem Postfach löschen',
	'Class:MailInboxStandard/Attribute:policy_undesired_pattern_behavior/Value:do_nothing' => 'Nichts tun',
	'Class:MailInboxStandard/Attribute:policy_undesired_pattern_behavior/Value:inactive' => 'Inaktiv',
	'Class:MailInboxStandard/Attribute:policy_undesired_pattern_behavior/Value:mark_as_undesired' => 'Als unerwünscht markieren / E-Mail vorübergehend behalten',
	'Class:MailInboxStandard/Attribute:policy_undesired_pattern_patterns' => 'Unerwünschte Muster im Betreff (reguläre Ausdrücke, einer pro Zeile)',


	// Richtlinie: Teile des Titels entfernen
	'Class:MailInboxStandard/Attribute:policy_remove_pattern_behavior' => 'Muster aus dem Betreff entfernen',
	'Class:MailInboxStandard/Attribute:policy_remove_pattern_behavior/Value:do_nothing' => 'Nichts tun',
	'Class:MailInboxStandard/Attribute:policy_remove_pattern_behavior/Value:inactive' => 'Inaktiv',
	'Class:MailInboxStandard/Attribute:policy_remove_pattern_behavior/Value:fallback_remove' => 'Teil(e) aus dem Betreff entfernen',
	'Class:MailInboxStandard/Attribute:policy_remove_pattern_patterns' => 'Aus dem Betreff zu entfernende Muster (reguläre Ausdrücke, einer pro Zeile)',

	// Richtlinie: Absender muss mit dem des ursprünglichen Tickets übereinstimmen
	'Class:MailInboxStandard/Attribute:policy_other_email_caller_than_ticket_caller_behavior' => 'Verhalten bei Verstoß',
	'Class:MailInboxStandard/Attribute:policy_other_email_caller_than_ticket_caller_behavior/Value:delete' => 'Die Nachricht aus dem Postfach löschen',
	'Class:MailInboxStandard/Attribute:policy_other_email_caller_than_ticket_caller_behavior/Value:do_nothing' => 'Nichts tun',
	'Class:MailInboxStandard/Attribute:policy_other_email_caller_than_ticket_caller_behavior/Value:inactive' => 'Inaktiv',
	'Class:MailInboxStandard/Attribute:policy_other_email_caller_than_ticket_caller_behavior/Value:mark_as_undesired' => 'Als unerwünscht markieren / E-Mail vorübergehend behalten',

	// Richtlinie: automatische Antwort
	'Class:MailInboxStandard/Attribute:policy_autoreply_behavior' => 'Verhalten bei Verstoß',
	'Class:MailInboxStandard/Attribute:policy_autoreply_behavior/Value:delete' => 'Die Nachricht aus dem Postfach löschen',
	'Class:MailInboxStandard/Attribute:policy_autoreply_behavior/Value:do_nothing' => 'Nichts tun',
	'Class:MailInboxStandard/Attribute:policy_autoreply_behavior/Value:inactive' => 'Inaktiv',
	'Class:MailInboxStandard/Attribute:policy_autoreply_behavior/Value:mark_as_undesired' => 'Als unerwünscht markieren / E-Mail vorübergehend behalten',

	// Richtlinie: Unzustellbarkeitsbenachrichtigung
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_behavior' => 'Verhalten bei Verstoß',
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_behavior/Value:delete' => 'Die Nachricht aus dem Postfach löschen',
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_behavior/Value:do_nothing' => 'Nichts tun',
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_behavior/Value:inactive' => 'Inaktiv',
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_behavior/Value:mark_as_undesired' => 'Als unerwünscht markieren',
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_mark_caller_as_inactive' => 'Absender als inaktiv markieren',
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_mark_caller_as_inactive+' => 'Der Absender wird als inaktiv markiert, wenn der Zustellfehler dauerhaft zu sein scheint und mit hoher Sicherheit davon ausgegangen werden kann, dass der Empfänger über diese E-Mail-Adresse nicht mehr erreichbar ist.',
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_mark_caller_as_inactive/Value:yes' => 'Ja',
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_mark_caller_as_inactive/Value:no' => 'Nein',

	// Schritt: Attribute des Absenders aktualisieren
	'Class:MailInboxStandard/Attribute:step_update_caller_attributes' => 'Attribute des Absenders aktualisieren (einer pro Zeile, Beispiel: status:active)',
	'Class:MailInboxStandard/Attribute:step_update_caller_attributes+' => 'Wird auf den Personendatensatz des Absenders angewendet, wann immer eine erfolgreich verarbeitete E-Mail einem bestehenden Kontakt zugeordnet wird. Leer lassen, um nichts zu aktualisieren. In den Werten können Mail-Platzhalter (z. B. $mail->caller_email$) verwendet werden.',

	// Richtlinie: E-Mail-Adresse des Absenders
	'Class:MailInboxStandard/Attribute:policy_sender_email_address_behavior' => 'Verhalten bei Verstoß',
	'Class:MailInboxStandard/Attribute:policy_sender_email_address_behavior/Value:delete' => 'Die Nachricht aus dem Postfach löschen',
	'Class:MailInboxStandard/Attribute:policy_sender_email_address_behavior/Value:do_nothing' => 'Nichts tun',
	'Class:MailInboxStandard/Attribute:policy_sender_email_address_behavior/Value:inactive' => 'Inaktiv',
	'Class:MailInboxStandard/Attribute:policy_sender_email_address_behavior/Value:mark_as_undesired' => 'Als unerwünscht markieren',
	'Class:MailInboxStandard/Attribute:policy_sender_email_address_patterns' => 'Muster',
	'Class:MailInboxStandard/Attribute:policy_sender_email_address_patterns+' => 'Jede E-Mail, deren Absenderadresse mit einem der definierten regulären Ausdrücke (einer pro Zeile) übereinstimmt, wird als Verstoß betrachtet.',



	// Überschriften
	'MailInbox:Server' => 'Postfachkonfiguration',
	'MailInbox:Server+' => 'Verbindung zum Mailserver. Die Verbindung ist standardmäßig verschlüsselt und das Zertifikat des Servers wird geprüft. Die Prüfung nur für einen Server mit nicht vertrauenswürdigem Zertifikat deaktivieren: Zugangsdaten und Mailinhalte sind dann Man-in-the-Middle-Angriffen ausgesetzt.',
	'MailInbox:Behavior' => 'Verhalten bei eingehenden E-Mails',
	'MailInbox:Errors' => 'E-Mails mit Fehlern',
	'MailInbox:Settings' => 'Einstellungen',

	// Validierungsmeldungen
	'MailInbox:Error:TargetFolderRequired' => 'Für ein aktives Postfach muss der Zielordner angegeben werden.',
	'MailInbox:Error:CaseLogAttCodeRequired' => 'Der Attributcode des Journals muss ein gültiges Attribut der Zielklasse \'%1$s\' sein.',
	'MailInbox:Error:DescriptionOrCaseLogAttCodeRequired' => 'Entweder der Attributcode der Beschreibung oder der Attributcode des Journals muss ein gültiges Attribut der Zielklasse \'%1$s\' sein.',
	'MailInbox:Error:DescriptionAttCodeMustHaveMaxSize' => 'Das Beschreibungsattribut \'%1$s\' der Zielklasse \'%2$s\' hat keine maximale Größe und kann nicht zur Speicherung der anfänglichen Ticketbeschreibung verwendet werden.',

	// Schritte
	'MailInbox:StepAttachmentCriteria' => 'Eingebettete E-Mail-Bilder',
	'MailInbox:StepAttachmentCriteria+' => 'Regeln für Bilder in eingehenden E-Mails: zu kleine Bilder (z. B. Logos in Signaturen) werden ignoriert; zu große Bilder werden verkleinert, wenn php-gd verfügbar ist.',
	'MailInbox:PolicySenderAuthentication' => 'Absenderauthentifizierung (SPF/DKIM/DMARC)',
	'MailInbox:PolicySenderAuthentication+' => 'Misstraut Absendern anhand der SPF-, DKIM- und DMARC-Ergebnisse, die der empfangende Mailserver meldet. Funktioniert nur, wenn dieser Server einen Authentication-Results-Header hinzufügt.',
	'MailInbox:PolicyMailSize' => 'E-Mail-Größe',
	'MailInbox:PolicyMailSize+' => 'Behandelt E-Mails (einschließlich Anhängen), die größer als die maximale Größe sind.',
	'MailInbox:PolicyAttachmentMaxSize' => 'Anhang - Maximale Größe',
	'MailInbox:PolicyAttachmentMaxSize+' => 'Behandelt E-Mails mit einem Anhang, der größer als die maximale Größe ist.',
	'MailInbox:PolicyAttachmentForbiddenMimeType' => 'Anhang - Verbotener MIME-Typ',
	'MailInbox:PolicyAttachmentForbiddenMimeType+' => 'Behandelt E-Mails mit einem Anhang eines verbotenen MIME-Typs, anhand des angegebenen Typs und des erkannten Inhalts.',
	'MailInbox:PolicyAttachmentIgnoredMimeType' => 'Anhang - Ignorierter MIME-Typ',
	'MailInbox:PolicyAttachmentIgnoredMimeType+' => 'Anhänge dieser MIME-Typen werden übersprungen. Die E-Mail selbst wird weiterhin verarbeitet.',
	'MailInbox:PolicyUndesiredPattern' => 'Unerwünschte Titelmuster',
	'MailInbox:PolicyUndesiredPattern+' => 'E-Mails mit einem Betreff, der zu einem der regulären Ausdrücke passt, gelten als unerwünscht.',
	'MailInbox:PolicyRemovePattern' => 'Unerwünschte Titelmuster entfernen',
	'MailInbox:PolicyRemovePattern+' => 'Entfernt die Teile des Betreffs, die zu diesen regulären Ausdrücken passen, damit sie nicht im Tickettitel landen.',
	'MailInbox:PolicyIgnorePattern' => 'Unerwünschte Titelmuster ignorieren',
	'MailInbox:PolicyIgnorePattern+' => 'Teile des Betreffs, die zu diesen regulären Ausdrücken passen, werden bei der Suche nach der Ticketreferenz ignoriert, z. B. wenn ein anderer Service Desk eine ähnliche Referenz verwendet.',
	'MailInbox:PolicyResolvedTicket' => 'Gelöste Tickets',
	'MailInbox:PolicyResolvedTicket+' => 'Behandelt Antworten auf ein gelöstes Ticket: das Verhalten anwenden oder das Ticket wieder öffnen.',
	'MailInbox:PolicyClosedTicket' => 'Geschlossene Tickets',
	'MailInbox:PolicyClosedTicket+' => 'Behandelt Antworten auf ein geschlossenes Ticket. Standardmäßig können geschlossene Tickets nicht wieder geöffnet werden; dafür sind Änderungen am Datenmodell nötig.',
	'MailInbox:PolicyUnknownTicket' => 'Unbekannte Tickets',
	'MailInbox:PolicyUnknownTicket+' => 'Behandelt E-Mails mit einer Ticketreferenz im Betreff, die zu keinem vorhandenen Ticket passt.',
	'MailInbox:PolicyNoSubject' => 'Kein Betreff',
	'MailInbox:PolicyNoSubject+' => 'Behandelt E-Mails ohne Betreff: das Verhalten anwenden oder einen Standardbetreff verwenden.',
	'MailInbox:PolicyUnknownCaller' => 'Unbekannter Absender',
	'MailInbox:PolicyUnknownCaller+' => 'Behandelt E-Mails von einem Absender, der keine bekannte Person ist: das Verhalten anwenden oder eine Person mit den Standardwerten anlegen.',
	'MailInbox:PolicyOtherRecipients' => 'Andere Empfänger, die in An: oder CC: angegeben sind',
	'MailInbox:PolicyOtherRecipients+' => 'Behandelt E-Mails mit anderen Empfängern als diesem Postfach in An: oder CC:. Sie können ignoriert oder mit dem Ticket verknüpft werden (nur vorhandene Kontakte oder bei Bedarf neu angelegt).',
	'MailInbox:PolicyOtherEmailCallerThanTicketCaller' => 'Akzeptierte E-Mail-Antworten auf die E-Mail-Adresse des ursprünglichen Ticket-Absenders beschränken',
	'MailInbox:PolicyOtherEmailCallerThanTicketCaller+' => 'Akzeptiert Antworten auf ein Ticket nur vom ursprünglichen Anrufer. Antworten anderer Absender werden gemäß dem Verhalten behandelt, was gegen gefälschte Antworten hilft.',
	'MailInbox:PolicyAutoReply' => 'Automatische Antwort',
	'MailInbox:PolicyAutoReply+' => 'Behandelt automatisch erzeugte E-Mails, etwa Abwesenheitsnachrichten, um Mailschleifen mit anderen Systemen zu vermeiden.',
	'MailInbox:PolicyNonDeliveryReport' => 'Unzustellbarkeitsbenachrichtigungen',
	'MailInbox:PolicyNonDeliveryReport+' => 'Behandelt Unzustellbarkeitsberichte (Bounces). Der Anrufer kann als inaktiv markiert werden, wenn der Fehler dauerhaft zu sein scheint.',
	'MailInbox:StepUpdateCallerAttributes' => 'Attribute des Absenders aktualisieren',
	'MailInbox:StepUpdateCallerAttributes+' => 'Aktualisiert Attribute der Person des Anrufers, sobald eine E-Mail einem vorhandenen Kontakt zugeordnet wird.',
	'MailInbox:PolicySenderEmailAddress' => 'Absender anhand von E-Mail-Adressmustern blockieren',
	'MailInbox:PolicySenderEmailAddress+' => 'Behandelt E-Mails, bei denen die E-Mail-Adresse des Absenders zu einem der regulären Ausdrücke passt.',

	// Validierungsmeldungen
	'MailInbox:Error:NotifyErrorsToMustTargetContact' => 'Die Abfrage zur Auswahl von %1$s muss auf die Klasse \'Contact\' (oder eine Unterklasse wie \'Person\' oder \'Team\') abzielen, nicht auf \'%2$s\'.',
	'Class:TriggerOnMailUpdate/Error:InvalidFilterArgument' => '%1$s: nicht unterstütztes Abfrageargument \':%2$s\'. Verfügbar: :this->(Attribut der Zielklasse), :sender->(Attribut von Person), :mail->(eines von: %3$s), %4$s.',

	'Menu:MailInboxes' => 'Postfächer für eingehende E-Mail',
	'Menu:MailInboxes+' => 'Konfiguration der Postfächer, die nach eingehenden E-Mails durchsucht werden',

	'MailInboxStandard:DebugTrace' => 'Debug-Trace',
	'MailInboxStandard:DebugTraceNotActive' => 'Aktivieren Sie den Debug-Trace für dieses Postfach, um ein detailliertes Protokoll der Vorgänge zu sehen.',
	'MailInboxStandard:DebugTraceAccessDenied' => 'Sie sind nicht berechtigt, den Debug-Trace dieses Postfachs anzuzeigen.',

	'MailPolicy:CreateOrUpdateTicket:NoDescriptionProvided' => 'Keine Beschreibung angegeben',

	// OAuth2
	'UI:OAuthEmailSynchro:Wizard:ResultConf:Panel:Title' => 'Ein Postfach erstellen',
	'UI:OAuthEmailSynchro:Wizard:ResultConf:Panel:Description' => 'Ein neues Postfach erstellen, um E-Mails von einem entfernten Mailanbieter mit dieser OAuth-Verbindung als Authentifizierungsmethode abzurufen',
	'UI:OAuthEmailSynchro:Wizard:ResultConf:Panel:CreateNewMailbox' => 'Ein neues Postfach erstellen',
	'UI:OAuthEmailSynchro:Error:UnknownVendor' => 'Der OAuth-Anbieter %1$s existiert nicht',

	// lnkEmailUidToTicket
	'Class:lnkEmailUidToTicket' => 'Verknüpfung E-Mail-UID / Ticket',
	'Class:lnkEmailUidToTicket/Attribute:message_uid' => 'Nachrichten-UID',
	'Class:lnkEmailUidToTicket/Attribute:ticket_id' => 'Ticket-ID',
	'Class:lnkEmailUidToTicket/Attribute:mailbox_id' => 'Postfach-ID',
	'Class:lnkEmailUidToTicket/UniquenessRule:unique_message_uid_and_mailbox_id_and_ticket_id' => 'Die Kombination aus Postfach-ID, Nachrichten-UID und Ticket-ID muss eindeutig sein.',


));
