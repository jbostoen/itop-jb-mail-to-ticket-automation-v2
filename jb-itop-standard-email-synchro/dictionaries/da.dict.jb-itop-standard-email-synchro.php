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

Dict::Add('DA DA', 'Danish', 'Dansk', array(

	// Dictionary entries go here
	'Class:MailInboxStandard' => 'IMAP-mailboks',
	'Class:MailInboxStandard+' => 'Kilde til indgående e-mails',
	'Class:MailInboxStandard/Attribute:behavior' => 'Adfærd ved behandling af en e-mail',
	'Class:MailInboxStandard/Attribute:behavior/Value:create_only' => 'Opret nye sager',
	'Class:MailInboxStandard/Attribute:behavior/Value:update_only' => 'Opdater eksisterende sager',
	'Class:MailInboxStandard/Attribute:behavior/Value:both' => 'Opret eller opdater sager',

	'Class:MailInboxStandard/Attribute:email_storage' => 'Efter behandling af e-mailen',
	'Class:MailInboxStandard/Attribute:email_storage+' => 'Handling der skal udføres efter behandling af e-mailen. For bedst ydeevne: hvis arkivering ønskes, anbefales det at flytte succesfuldt behandlede e-mails til en anden mappe.',
	'Class:MailInboxStandard/Attribute:email_storage/Value:keep' => 'Behold den i samme mappe',
	'Class:MailInboxStandard/Attribute:email_storage/Value:delete' => 'Slet den med det samme',
	'Class:MailInboxStandard/Attribute:email_storage/Value:move' => 'Flyt til en anden mappe',

	'Class:MailInboxStandard/Attribute:target_class' => 'Sagstype',
	'Class:MailInboxStandard/Attribute:target_class/Value:Incident' => 'Hændelse',
	'Class:MailInboxStandard/Attribute:target_class/Value:UserRequest' => 'Brugeranmodning',
	'Class:MailInboxStandard/Attribute:target_class/Value:Change' => 'Ændring',
	'Class:MailInboxStandard/Attribute:target_class/Value:Change+' => '',
	'Class:MailInboxStandard/Attribute:target_class/Value:RoutineChange' => 'Rutineændring',
	'Class:MailInboxStandard/Attribute:target_class/Value:RoutineChange+' => '',
	'Class:MailInboxStandard/Attribute:target_class/Value:NormalChange' => 'Normal ændring',
	'Class:MailInboxStandard/Attribute:target_class/Value:NormalChange+' => '',
	'Class:MailInboxStandard/Attribute:target_class/Value:EmergencyChange' => 'Nødændring',
	'Class:MailInboxStandard/Attribute:target_class/Value:EmergencyChange+' => '',
	'Class:MailInboxStandard/Attribute:target_class/Value:Problem' => 'Problem',
	'Class:MailInboxStandard/Attribute:target_class/Value:Problem+' => '',
	'Class:MailInboxStandard/Attribute:debug_trace' => 'Fejlfindingsspor',
	'Class:MailInboxStandard/Attribute:debug_trace+' => '',
	'Class:MailInboxStandard/Attribute:target_folder' => 'Målmappe',
	'Class:MailInboxStandard/Attribute:target_folder+' => 'E-mailen flyttes (IMAP-protokol) til denne målmappe, efter den er behandlet. Husk at opdatere indstillingen "Efter behandling af e-mailen" til "Flyt til en anden mappe".',

	'Class:MailInboxStandard/Attribute:attcode_description' => 'Beskrivelsesattribut',
	'Class:MailInboxStandard/Attribute:attcode_description+' => 'Attributkoden for målklassen, der skal modtage sagens oprindelige beskrivelse. Standard: "description", hvis tomt.',
	'Class:MailInboxStandard/Attribute:attcode_caselog' => 'Sagsloggens attribut',
	'Class:MailInboxStandard/Attribute:attcode_caselog+' => 'Attributkoden for målklassen (sagslog), der skal modtage nye posteringer, når sagen oprettes og/eller opdateres. Standard: "public_log", hvis tomt eller ugyldigt.',
	'Class:MailInboxStandard/Attribute:caselog_entry_on_create' => 'Tilføj sagslogindgang ved oprettelse',
	'Class:MailInboxStandard/Attribute:caselog_entry_on_create+' => 'Om der også skal tilføjes en indledende indgang i sagsloggen (se "Sagslogattribut"), når sagen oprettes, ud over beskrivelsen.',

	'Class:MailInboxStandard/Attribute:ticket_default_values' => 'Standardværdier for ny sag',
	'Class:MailInboxStandard/Attribute:ticket_default_title' => 'Standardtitel (hvis emnet er tomt)',
	'Class:MailInboxStandard/Attribute:title_pattern+' => 'Mønster, der skal matches i emnet',
	'Class:MailInboxStandard/Attribute:title_pattern' => 'Titelmønster',
	'Class:MailInboxStandard/Attribute:title_pattern?' => 'Brug PCRE-syntaks, inklusive start- og slutafgrænsere, for at angive hvordan sagsreferencen (mønsteret) ser ud, så e-mails kan knyttes til sager.',
	'MailInbox:TitlePatternWarning' => 'Stol kun på et mønster, der matcher en tilfældig identifikator, som ikke kan gættes: enhver, der kan sende en e-mail til denne postkasse og gætter en matchende reference, kan tilføje en besked til sagen. En fortløbende reference som R-123456 er forudsigelig.',

	'Class:MailInboxStandard/Attribute:title_pattern_ignore_patterns' => 'Ignorer mønstre i emnet (regex-mønstre, ét pr. linje)',

	'Class:MailInboxStandard/Attribute:stimuli' => 'Stimuli der skal anvendes ved opdatering',
	'Class:MailInboxStandard/Attribute:stimuli+' => 'Anvend en stimulus, når sagen er i en given tilstand',
	'Class:MailInboxStandard/Attribute:stimuli?' => 'En liste af tilstandskode:stimuluskode (én pr. linje), der definerer hvilken stimulus der skal anvendes (kun efter opdatering af en eksisterende sag), for den givne tilstand af sagen. Dette er f.eks. nyttigt til automatisk at gentildele en sag, der er i tilstanden "afventer". Brug formatet <tilstandskode>:<stimuluskode>',
	'Class:MailInboxStandard/Attribute:ticket_update_values' => 'Værdier for opdateret sag',
	'Class:MailInboxStandard/Attribute:ticket_update_values+' => 'Værdier, der anvendes på en eksisterende sag, når den opdateres af en indgående e-mail (én attributkode:værdi pr. linje). Pladsholdere som $mail->subject$, $sender->name$, $this->ref$ og $current_datetime$ kan bruges.',
	'Class:MailInboxStandard/Attribute:stimuli_on_create' => 'Stimuli der skal anvendes ved oprettelse',
	'Class:MailInboxStandard/Attribute:stimuli_on_create+' => 'Anvend en stimulus lige efter en sag er oprettet, når den er i en given tilstand',
	'Class:MailInboxStandard/Attribute:stimuli_on_create?' => 'En liste af tilstandskode:stimuluskode (én pr. linje), der definerer hvilken stimulus der skal anvendes (kun efter oprettelse af en ny sag), for sagens givne tilstand. Nyttigt fx til automatisk at tildele en ny sag. Brug formatet <tilstandskode>:<stimuluskode>',
	'MailInbox:Error:StimuliInvalidLine' => '%1$s: linjen "%2$s" er ugyldig. Brug formatet <tilstandskode>:<stimuluskode>.',
	'MailInbox:Error:StimuliUnknownState' => '%1$s: "%2$s" er ikke en tilstand i målklassen "%3$s". Gyldige tilstande: %4$s.',
	'MailInbox:Error:StimuliUnknownStimulus' => '%1$s: "%2$s" er ikke en stimulus i målklassen "%3$s". Gyldige stimuli: %4$s.',
	'MailInbox:Error:StimuliNoTransition' => '%1$s: stimulus "%2$s" kan ikke anvendes i tilstanden "%3$s" i målklassen "%4$s".',
	'MailInbox:Error:StimuliDuplicateState' => '%1$s: tilstanden "%2$s" er konfigureret mere end én gang.',


	'Class:MailInboxStandard/Attribute:trace' => 'Fejlfindingsspor',
	'Class:MailInboxStandard/Attribute:trace/Value:yes' => 'Ja',
	'Class:MailInboxStandard/Attribute:trace/Value:no' => 'Nej',

	'Class:MailInboxStandard/Attribute:debug_log' => 'Fejlfindingslog',

	'Class:MailInboxStandard/Attribute:error_behavior' => 'Adfærd når der opstår en fejl under behandling',
	'Class:MailInboxStandard/Attribute:error_behavior/Value:delete' => 'Slet beskeden fra mailboksen',
	'Class:MailInboxStandard/Attribute:error_behavior/Value:mark_as_error' => 'Marker som fejl',
	'Class:MailInboxStandard/Attribute:notify_errors_to' => 'Kontakter der skal underrettes ved fejl',
	'Class:MailInboxStandard/Attribute:notify_errors_to+' => 'OQL-forespørgsel der returnerer den/de person(er) (fx "SELECT Person WHERE email = \'admin@example.com\'"), som fejlede e-mails skal videresendes til.',
	'Class:MailInboxStandard/Attribute:notify_from' => 'Afsenderadresse',

	'Class:MailInboxStandard/Attribute:mail_aliases' => 'E-mail-aliaser',
	'Class:MailInboxStandard/Attribute:mail_aliases+' => 'E-mail-aliaser: ét pr. linje. Regex-mønstre er tilladt.',

	'Class:MailInboxStandard/Attribute:authentication_results_authserv_id' => 'Betroet Authentication-Results-server-ID',
	'Class:MailInboxStandard/Attribute:authentication_results_authserv_id+' => 'Værtsnavn (authserv-id) for den mailserver, der reelt autentificerer indgående post for denne mailboks (fx "mx.google.com"). Hvis angivet, tager SPF/DKIM-kontroller (bruges til at stole på afsenderens adresse) kun hensyn til "Authentication-Results"-headeren tilføjet af denne server og ignorerer alle andre forekomster, som ellers kunne forfalskes af afsenderen. Lad stå tomt for at stole på den første forekomst (tidligere adfærd).',

	'Class:MailInboxStandard/Attribute:oauth_provider' => 'OAuth-udbyder',
	'Class:MailInboxStandard/Attribute:oauth_provider+' => '',
	'Class:MailInboxStandard/Attribute:oauth_client_id' => 'OAuth-klient',
	'Class:MailInboxStandard/Attribute:oauth_client_id+' => '',

	// Politik: Vedhæftningskriterier
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_image_min_width' => 'Min. bredde (px)',
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_image_min_width+' => 'Minimal billedbredde (px). Skal være mindst 1. For små billeder behandles ikke.',
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_image_max_width' => 'Maks. bredde (px)',
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_image_max_width+' => 'Maksimal billedbredde (px). Sæt til 0 for at acceptere enhver bredde. Hvis php-gd-udvidelsen er installeret, ændres størrelsen på større billeder. Ellers behandles de ikke.',
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_image_min_height' => 'Min. højde (px)',
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_image_min_height+' => 'Minimal højde (px). Skal være mindst 1.',
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_image_max_height' => 'Maks. højde (px)',
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_image_max_height+' => 'Maksimal højde (px). Sæt til 0 for at acceptere enhver højde. Hvis php-gd-udvidelsen er installeret, ændres størrelsen på større billeder. Ellers behandles de ikke.',

	'Class:MailInboxStandard/Attribute:step_attachment_criteria_exclude_mimetypes' => 'Udeluk MIME-typer',
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_exclude_mimetypes+' => 'Vedhæftninger af disse MIME-typer behandles ikke. Angiv én pr. linje.',

	// Afsenderautentificering (SPF/DKIM/DMARC)
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_failures' => 'Autentificeringsresultater, der regnes som fejl',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_failures+' => 'Resultater rapporteret af den modtagende mailserver (Authentication-Results), hvor afsenderen ikke stoles på. Hvis et af dem registreres, anvendes den konfigurerede adfærd, og intet senere trin stoler på afsenderens adresse (fx til at finde den, der ringer). Gælder kun, når denne politik ikke er inaktiv.',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_failures/Value:spf_fail' => 'SPF: fail',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_failures/Value:spf_softfail' => 'SPF: softfail',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_failures/Value:dkim_fail' => 'DKIM: fail',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_failures/Value:dkim_softfail' => 'DKIM: softfail',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_failures/Value:dkim_permerror' => 'DKIM: permanent fejl',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_failures/Value:dmarc_fail' => 'DMARC: fail',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_behavior' => 'Adfærd ved overtrædelse',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_behavior/Value:delete' => 'Slet beskeden fra mailboksen',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_behavior/Value:do_nothing' => 'Gør intet',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_behavior/Value:inactive' => 'Inaktiv',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_behavior/Value:mark_as_undesired' => 'Marker som uønsket / Behold e-mailen midlertidigt',

	// Politik: for stor e-mail
	'Class:MailInboxStandard/Attribute:policy_mail_size_too_big_behavior' => 'Adfærd ved overtrædelse',
	'Class:MailInboxStandard/Attribute:policy_mail_size_too_big_behavior/Value:delete' => 'Slet beskeden fra mailboksen',
	'Class:MailInboxStandard/Attribute:policy_mail_size_too_big_behavior/Value:do_nothing' => 'Gør intet',
	'Class:MailInboxStandard/Attribute:policy_mail_size_too_big_behavior/Value:inactive' => 'Inaktiv',
	'Class:MailInboxStandard/Attribute:policy_mail_size_too_big_behavior/Value:mark_as_undesired' => 'Marker som uønsket / Behold e-mailen midlertidigt',
	'Class:MailInboxStandard/Attribute:policy_mail_size_too_big_max_size_MB' => 'Maks. størrelse (MB)',
	'Error:MailInboxStandard/Attribute:policy_mail_size_too_big_max_size_MB+' => 'Maksimal størrelse på e-mailen og dens vedhæftninger. Større e-mails behandles ikke. Sæt til 0 for at deaktivere.',
	'Class:MailInboxStandard/Attribute:policy_attachment_max_size_behavior' => 'Adfærd ved overtrædelse',
	'Class:MailInboxStandard/Attribute:policy_attachment_max_size_behavior/Value:delete' => 'Slet beskeden fra mailboksen',
	'Class:MailInboxStandard/Attribute:policy_attachment_max_size_behavior/Value:do_nothing' => 'Gør intet',
	'Class:MailInboxStandard/Attribute:policy_attachment_max_size_behavior/Value:fallback_ignore_large_attachments' => 'Reserveløsning: ignorer store vedhæftede filer',
	'Class:MailInboxStandard/Attribute:policy_attachment_max_size_behavior/Value:inactive' => 'Inaktiv',
	'Class:MailInboxStandard/Attribute:policy_attachment_max_size_behavior/Value:mark_as_undesired' => 'Marker som uønsket / Behold e-mailen midlertidigt',
	'Class:MailInboxStandard/Attribute:policy_attachment_max_size_max_size_MB' => 'Maks. størrelse på en vedhæftet fil (MB)',
	'Class:MailInboxStandard/Attribute:policy_attachment_max_size_max_size_MB+' => 'Maksimal størrelse på hver enkelt vedhæftet fil. Større vedhæftede filer håndteres i henhold til adfærden. Sæt til 0 for at deaktivere.',

	// Politik: vedhæftning - forbudt MIME-type
	'Class:MailInboxStandard/Attribute:policy_attachment_forbidden_mimetype_behavior' => 'Adfærd ved overtrædelse',
	'Class:MailInboxStandard/Attribute:policy_attachment_forbidden_mimetype_behavior/Value:fallback_ignore_forbidden_attachments' => 'Reserveløsning: ignorer forbudte vedhæftninger',
	'Class:MailInboxStandard/Attribute:policy_attachment_forbidden_mimetype_behavior/Value:delete' => 'Slet beskeden fra mailboksen',
	'Class:MailInboxStandard/Attribute:policy_attachment_forbidden_mimetype_behavior/Value:do_nothing' => 'Gør intet',
	'Class:MailInboxStandard/Attribute:policy_attachment_forbidden_mimetype_behavior/Value:inactive' => 'Inaktiv',
	'Class:MailInboxStandard/Attribute:policy_attachment_forbidden_mimetype_behavior/Value:mark_as_undesired' => 'Marker som uønsket / Behold e-mailen midlertidigt',
	'Class:MailInboxStandard/Attribute:policy_attachment_forbidden_mimetype_mimetypes' => 'MIME-typer (én pr. linje)',

	// Politik: intet emne
	'Class:MailInboxStandard/Attribute:policy_no_subject_behavior' => 'Adfærd ved overtrædelse',
	'Class:MailInboxStandard/Attribute:policy_no_subject_behavior/Value:fallback_default_subject' => 'Reserveløsning: brug standardemne',
	'Class:MailInboxStandard/Attribute:policy_no_subject_behavior/Value:delete' => 'Slet beskeden fra mailboksen',
	'Class:MailInboxStandard/Attribute:policy_no_subject_behavior/Value:do_nothing' => 'Gør intet',
	'Class:MailInboxStandard/Attribute:policy_no_subject_behavior/Value:inactive' => 'Inaktiv',
	'Class:MailInboxStandard/Attribute:policy_no_subject_behavior/Value:mark_as_undesired' => 'Marker som uønsket / Behold e-mailen midlertidigt',
	'Class:MailInboxStandard/Attribute:policy_no_subject_default_value' => 'Standardemne',

	// Politik: ukendt afsender
	'Class:MailInboxStandard/Attribute:policy_unknown_caller_behavior' => 'Adfærd ved overtrædelse',
	'Class:MailInboxStandard/Attribute:policy_unknown_caller_behavior/Value:fallback_create_person' => 'Reserveløsning: opret person',
	'Class:MailInboxStandard/Attribute:policy_unknown_caller_behavior/Value:delete' => 'Slet beskeden fra mailboksen',
	'Class:MailInboxStandard/Attribute:policy_unknown_caller_behavior/Value:mark_as_undesired' => 'Marker som uønsket / Behold e-mailen midlertidigt',
	'Class:MailInboxStandard/Attribute:policy_unknown_caller_default_values' => 'Standardværdier for ny person (én pr. linje, eksempel: org_id:1)',

	// Politik: andre modtagere
	'Class:MailInboxStandard/Attribute:policy_other_recipients_behavior' => 'Adfærd ved overtrædelse',
	'Class:MailInboxStandard/Attribute:policy_other_recipients_behavior/Value:fallback_add_existing_other_contacts' => 'Reserveløsning: knyt kun eksisterende kontakter',
	'Class:MailInboxStandard/Attribute:policy_other_recipients_behavior/Value:fallback_add_other_contacts' => 'Reserveløsning: knyt altid kontakt, opret kontakt om nødvendigt',
	'Class:MailInboxStandard/Attribute:policy_other_recipients_behavior/Value:fallback_ignore_other_contacts' => 'Reserveløsning: ignorer alle andre kontakter',
	'Class:MailInboxStandard/Attribute:policy_other_recipients_behavior/Value:delete' => 'Slet beskeden fra mailboksen',
	'Class:MailInboxStandard/Attribute:policy_other_recipients_behavior/Value:do_nothing' => 'Gør intet',
	'Class:MailInboxStandard/Attribute:policy_other_recipients_behavior/Value:inactive' => 'Inaktiv',
	'Class:MailInboxStandard/Attribute:policy_other_recipients_behavior/Value:mark_as_undesired' => 'Marker som uønsket / Behold e-mailen midlertidigt',
	'Class:MailInboxStandard/Attribute:policy_other_recipients_default_values' => 'Standardværdier for ny person (én pr. linje, eksempel: org_id:1)',

	// Politik: lukket sag
	'Class:MailInboxStandard/Attribute:policy_ticket_closed_behavior' => 'Adfærd ved overtrædelse',
	'Class:MailInboxStandard/Attribute:policy_ticket_closed_behavior+' => 'Bemærk: som standard kan lukkede sager ikke genåbnes. Dette kræver ændringer i datamodellen.',
	'Class:MailInboxStandard/Attribute:policy_ticket_closed_behavior/Value:fallback_reopen' => 'Reserveløsning: genåbn sag',
	'Class:MailInboxStandard/Attribute:policy_ticket_closed_behavior/Value:delete' => 'Slet beskeden fra mailboksen',
	'Class:MailInboxStandard/Attribute:policy_ticket_closed_behavior/Value:do_nothing' => 'Gør intet',
	'Class:MailInboxStandard/Attribute:policy_ticket_closed_behavior/Value:inactive' => 'Inaktiv',
	'Class:MailInboxStandard/Attribute:policy_ticket_closed_behavior/Value:mark_as_undesired' => 'Marker som uønsket / Behold e-mailen midlertidigt',

	// Politik: løst sag
	'Class:MailInboxStandard/Attribute:policy_ticket_resolved_behavior' => 'Adfærd ved overtrædelse',
	'Class:MailInboxStandard/Attribute:policy_ticket_resolved_behavior/Value:fallback_reopen' => 'Reserveløsning: genåbn sag',
	'Class:MailInboxStandard/Attribute:policy_ticket_resolved_behavior/Value:delete' => 'Slet beskeden fra mailboksen',
	'Class:MailInboxStandard/Attribute:policy_ticket_resolved_behavior/Value:do_nothing' => 'Gør intet',
	'Class:MailInboxStandard/Attribute:policy_ticket_resolved_behavior/Value:inactive' => 'Inaktiv',
	'Class:MailInboxStandard/Attribute:policy_ticket_resolved_behavior/Value:mark_as_undesired' => 'Marker som uønsket / Behold e-mailen midlertidigt',

	// Politik: ukendt sag
	'Class:MailInboxStandard/Attribute:policy_ticket_unknown_behavior' => 'Adfærd ved overtrædelse',
	'Class:MailInboxStandard/Attribute:policy_ticket_unknown_behavior/Value:delete' => 'Slet beskeden fra mailboksen',
	'Class:MailInboxStandard/Attribute:policy_ticket_unknown_behavior/Value:do_nothing' => 'Gør intet',
	'Class:MailInboxStandard/Attribute:policy_ticket_unknown_behavior/Value:inactive' => 'Inaktiv',
	'Class:MailInboxStandard/Attribute:policy_ticket_unknown_behavior/Value:mark_as_undesired' => 'Marker som uønsket / Behold e-mailen midlertidigt',

	// Politik: uønskede titelmønstre
	'Class:MailInboxStandard/Attribute:policy_undesired_pattern_behavior' => 'Adfærd ved overtrædelse',
	'Class:MailInboxStandard/Attribute:policy_undesired_pattern_behavior/Value:delete' => 'Slet beskeden fra mailboksen',
	'Class:MailInboxStandard/Attribute:policy_undesired_pattern_behavior/Value:do_nothing' => 'Gør intet',
	'Class:MailInboxStandard/Attribute:policy_undesired_pattern_behavior/Value:inactive' => 'Inaktiv',
	'Class:MailInboxStandard/Attribute:policy_undesired_pattern_behavior/Value:mark_as_undesired' => 'Marker som uønsket / Behold e-mailen midlertidigt',
	'Class:MailInboxStandard/Attribute:policy_undesired_pattern_patterns' => 'Uønskede mønstre i emnet (regex-mønstre, ét pr. linje)',


	// Politik: fjern dele af titlen
	'Class:MailInboxStandard/Attribute:policy_remove_pattern_behavior' => 'Fjern mønstre fra emnet',
	'Class:MailInboxStandard/Attribute:policy_remove_pattern_behavior/Value:do_nothing' => 'Gør intet',
	'Class:MailInboxStandard/Attribute:policy_remove_pattern_behavior/Value:inactive' => 'Inaktiv',
	'Class:MailInboxStandard/Attribute:policy_remove_pattern_behavior/Value:fallback_remove' => 'Fjern del(e) af emnet',
	'Class:MailInboxStandard/Attribute:policy_remove_pattern_patterns' => 'Mønstre der skal fjernes fra emnet (regex-mønstre, ét pr. linje)',

	// Politik: afsender skal være den samme som sagens oprindelige afsender
	'Class:MailInboxStandard/Attribute:policy_other_email_caller_than_ticket_caller_behavior' => 'Adfærd ved overtrædelse',
	'Class:MailInboxStandard/Attribute:policy_other_email_caller_than_ticket_caller_behavior/Value:delete' => 'Slet beskeden fra mailboksen',
	'Class:MailInboxStandard/Attribute:policy_other_email_caller_than_ticket_caller_behavior/Value:do_nothing' => 'Gør intet',
	'Class:MailInboxStandard/Attribute:policy_other_email_caller_than_ticket_caller_behavior/Value:inactive' => 'Inaktiv',
	'Class:MailInboxStandard/Attribute:policy_other_email_caller_than_ticket_caller_behavior/Value:mark_as_undesired' => 'Marker som uønsket / Behold e-mailen midlertidigt',

	// Politik: autosvar
	'Class:MailInboxStandard/Attribute:policy_autoreply_behavior' => 'Adfærd ved overtrædelse',
	'Class:MailInboxStandard/Attribute:policy_autoreply_behavior/Value:delete' => 'Slet beskeden fra mailboksen',
	'Class:MailInboxStandard/Attribute:policy_autoreply_behavior/Value:do_nothing' => 'Gør intet',
	'Class:MailInboxStandard/Attribute:policy_autoreply_behavior/Value:inactive' => 'Inaktiv',
	'Class:MailInboxStandard/Attribute:policy_autoreply_behavior/Value:mark_as_undesired' => 'Marker som uønsket / Behold e-mailen midlertidigt',

	// Politik: kvitteringsrapport for manglende levering
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_behavior' => 'Adfærd ved overtrædelse',
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_behavior/Value:delete' => 'Slet beskeden fra mailboksen',
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_behavior/Value:do_nothing' => 'Gør intet',
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_behavior/Value:inactive' => 'Inaktiv',
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_behavior/Value:mark_as_undesired' => 'Marker som uønsket',
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_mark_caller_as_inactive' => 'Marker afsender som inaktiv',
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_mark_caller_as_inactive+' => 'Afsenderen markeres som inaktiv, hvis leveringsfejlen ser ud til at være permanent, og der er høj tillid til, at modtageren ikke længere kan nås via denne e-mailadresse.',
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_mark_caller_as_inactive/Value:yes' => 'Ja',
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_mark_caller_as_inactive/Value:no' => 'Nej',

	// Trin: opdater afsenderens attributter
	'Class:MailInboxStandard/Attribute:step_update_caller_attributes' => 'Opdater afsenderens attributter (én pr. linje, eksempel: status:active)',
	'Class:MailInboxStandard/Attribute:step_update_caller_attributes+' => 'Anvendes på afsenderens person-post, hver gang en succesfuldt behandlet e-mail matches til en eksisterende kontakt. Lad stå tomt for ikke at opdatere noget. Mail-pladsholdere (fx $mail->caller_email$) kan bruges i værdierne.',

	// Politik: afsenderens e-mailadresse
	'Class:MailInboxStandard/Attribute:policy_sender_email_address_behavior' => 'Adfærd ved overtrædelse',
	'Class:MailInboxStandard/Attribute:policy_sender_email_address_behavior/Value:delete' => 'Slet beskeden fra mailboksen',
	'Class:MailInboxStandard/Attribute:policy_sender_email_address_behavior/Value:do_nothing' => 'Gør intet',
	'Class:MailInboxStandard/Attribute:policy_sender_email_address_behavior/Value:inactive' => 'Inaktiv',
	'Class:MailInboxStandard/Attribute:policy_sender_email_address_behavior/Value:mark_as_undesired' => 'Marker som uønsket',
	'Class:MailInboxStandard/Attribute:policy_sender_email_address_patterns' => 'Mønstre',
	'Class:MailInboxStandard/Attribute:policy_sender_email_address_patterns+' => 'Enhver e-mail, hvor afsenderens e-mailadresse matcher et af de definerede regex-mønstre (ét pr. linje), betragtes som en overtrædelse.',



	// Overskrifter
	'MailInbox:Server' => 'Mailbokskonfiguration',
	'MailInbox:Server+' => 'Forbindelse til mailserveren. Forbindelsen er som standard krypteret, og serverens certifikat valideres. Deaktiver kun valideringen for en server med et ikke-betroet certifikat: loginoplysninger og mailindhold er så udsat for man-in-the-middle-angreb.',
	'MailInbox:Behavior' => 'Adfærd for indgående e-mails',
	'MailInbox:Errors' => 'E-mails med fejl',
	'MailInbox:Settings' => 'Indstillinger',

	// Valideringsbeskeder
	'MailInbox:Error:TargetFolderRequired' => 'Målmappen skal angives for en aktiv mailboks.',
	'MailInbox:Error:CaseLogAttCodeRequired' => 'Sagsloggens attributkode skal være en gyldig attribut for målklassen \'%1$s\'.',
	'MailInbox:Error:DescriptionOrCaseLogAttCodeRequired' => 'Enten beskrivelsesattributkoden eller sagsloggens attributkode skal være en gyldig attribut for målklassen \'%1$s\'.',
	'MailInbox:Error:DescriptionAttCodeMustHaveMaxSize' => 'Beskrivelsesattributten \'%1$s\' for målklassen \'%2$s\' har ikke en maksimal størrelse og kan ikke bruges til at gemme sagens oprindelige beskrivelse.',

	// Trin
	'MailInbox:StepAttachmentCriteria' => 'Indlejrede billeder i e-mail',
	'MailInbox:StepAttachmentCriteria+' => 'Regler for billeder i indgående mails: for små billeder (som logoer i signaturer) ignoreres; for store billeder skaleres ned, hvis php-gd er tilgængelig.',
	'MailInbox:PolicySenderAuthentication' => 'Afsenderautentificering (SPF/DKIM/DMARC)',
	'MailInbox:PolicySenderAuthentication+' => 'Mistror afsendere ud fra de SPF-, DKIM- og DMARC-resultater, som den modtagende mailserver rapporterer. Virker kun, hvis serveren tilføjer en Authentication-Results-header.',
	'MailInbox:PolicyMailSize' => 'E-mailstørrelse',
	'MailInbox:PolicyMailSize+' => 'Håndterer mails (inklusive vedhæftede filer), der er større end den maksimale størrelse.',
	'MailInbox:PolicyAttachmentMaxSize' => 'Vedhæftet fil - Maksimal størrelse',
	'MailInbox:PolicyAttachmentMaxSize+' => 'Håndterer e-mails med en vedhæftet fil, der er større end den maksimale størrelse.',
	'MailInbox:PolicyAttachmentForbiddenMimeType' => 'Vedhæftning - Forbudt MIME-type',
	'MailInbox:PolicyAttachmentForbiddenMimeType+' => 'Håndterer mails med en vedhæftet fil af en forbudt MIME-type, ud fra både den angivne type og det registrerede indhold.',
	'MailInbox:PolicyAttachmentIgnoredMimeType' => 'Vedhæftning - Ignoreret MIME-type',
	'MailInbox:PolicyAttachmentIgnoredMimeType+' => 'Vedhæftede filer af disse MIME-typer springes over. Selve mailen behandles stadig.',
	'MailInbox:PolicyUndesiredPattern' => 'Uønskede titelmønstre',
	'MailInbox:PolicyUndesiredPattern+' => 'Mails med et emne, der matcher et af de regulære udtryk, betragtes som uønskede.',
	'MailInbox:PolicyRemovePattern' => 'Fjern uønskede titelmønstre',
	'MailInbox:PolicyRemovePattern+' => 'Fjerner de dele af emnet, der matcher disse regulære udtryk, så de ikke ender i sagens titel.',
	'MailInbox:PolicyIgnorePattern' => 'Ignorer uønskede titelmønstre',
	'MailInbox:PolicyIgnorePattern+' => 'Dele af emnet, der matcher disse regulære udtryk, ignoreres, når sagsreferencen søges, for eksempel hvis en anden servicedesk bruger en lignende reference.',
	'MailInbox:PolicyResolvedTicket' => 'Løste sager',
	'MailInbox:PolicyResolvedTicket+' => 'Håndterer svar på en løst sag: anvend adfærden, eller genåbn sagen.',
	'MailInbox:PolicyClosedTicket' => 'Lukkede sager',
	'MailInbox:PolicyClosedTicket+' => 'Håndterer svar på en lukket sag. Som standard kan lukkede sager ikke genåbnes; det kræver ændringer i datamodellen.',
	'MailInbox:PolicyUnknownTicket' => 'Ukendte sager',
	'MailInbox:PolicyUnknownTicket+' => 'Håndterer mails med en sagsreference i emnet, som ikke svarer til en eksisterende sag.',
	'MailInbox:PolicyNoSubject' => 'Intet emne',
	'MailInbox:PolicyNoSubject+' => 'Håndterer mails uden emne: anvend adfærden, eller brug et standardemne.',
	'MailInbox:PolicyUnknownCaller' => 'Ukendt afsender',
	'MailInbox:PolicyUnknownCaller+' => 'Håndterer mails fra en afsender, der ikke er en kendt person: anvend adfærden, eller opret en person med standardværdierne.',
	'MailInbox:PolicyOtherRecipients' => 'Andre modtagere angivet i Til: eller CC:',
	'MailInbox:PolicyOtherRecipients+' => 'Håndterer mails med andre modtagere end denne postkasse i Til: eller Cc:. De kan ignoreres eller knyttes til sagen (kun eksisterende kontakter, eller oprettes efter behov).',
	'MailInbox:PolicyOtherEmailCallerThanTicketCaller' => 'Begræns accepterede e-mailsvar til den oprindelige afsenders e-mailadresse',
	'MailInbox:PolicyOtherEmailCallerThanTicketCaller+' => 'Accepterer kun svar på en sag fra den oprindelige anmelder. Svar fra andre afsendere håndteres efter adfærden, hvilket hjælper mod forfalskede svar.',
	'MailInbox:PolicyAutoReply' => 'Autosvar',
	'MailInbox:PolicyAutoReply+' => 'Håndterer automatisk genererede mails, som fraværsbeskeder, for at undgå mailloops med andre systemer.',
	'MailInbox:PolicyNonDeliveryReport' => 'Kvitteringsrapporter for manglende levering',
	'MailInbox:PolicyNonDeliveryReport+' => 'Håndterer leveringsfejlrapporter (bounces). Anmelderen kan markeres som inaktiv, hvis fejlen ser ud til at være permanent.',
	'MailInbox:StepUpdateCallerAttributes' => 'Opdater afsenderens attributter',
	'MailInbox:StepUpdateCallerAttributes+' => 'Opdaterer attributter på anmelderens person, når en mail knyttes til en eksisterende kontakt.',
	'MailInbox:PolicySenderEmailAddress' => 'Bloker afsendere ved hjælp af mønstre for e-mailadresser',
	'MailInbox:PolicySenderEmailAddress+' => 'Håndterer mails, hvor afsenderens mailadresse matcher et af de regulære udtryk.',

	// Valideringsbeskeder
	'MailInbox:Error:NotifyErrorsToMustTargetContact' => 'Forespørgslen til at vælge %1$s skal målrette klassen \'Contact\' (eller en underklasse som \'Person\' eller \'Team\'), ikke \'%2$s\'.',
	'Class:TriggerOnMailUpdate/Error:InvalidFilterArgument' => '%1$s: ikke-understøttet forespørgselsargument \':%2$s\'. Tilgængelige: :this->(attribut for målklassen), :sender->(attribut for Person), :mail->(en af: %3$s), %4$s.',

	'Menu:MailInboxes' => 'Mailbokse for indgående e-mail',
	'Menu:MailInboxes+' => 'Konfiguration af mailbokse, der skal gennemsøges for indgående e-mails',

	'MailInboxStandard:DebugTrace' => 'Fejlfindingsspor',
	'MailInboxStandard:DebugTraceNotActive' => 'Aktiver fejlfindingssporet på denne mailboks for at se en detaljeret log over, hvad der sker.',
	'MailInboxStandard:DebugTraceAccessDenied' => 'Du har ikke tilladelse til at se fejlfindingssporet for denne mailboks.',

	'MailPolicy:CreateOrUpdateTicket:NoDescriptionProvided' => 'Ingen beskrivelse angivet',

	// OAuth2
	'UI:OAuthEmailSynchro:Wizard:ResultConf:Panel:Title' => 'Opret en mailboks',
	'UI:OAuthEmailSynchro:Wizard:ResultConf:Panel:Description' => 'Opret en ny mailboks til at hente e-mails fra en ekstern mailudbyder ved hjælp af denne OAuth-forbindelse som autentificeringsmetode',
	'UI:OAuthEmailSynchro:Wizard:ResultConf:Panel:CreateNewMailbox' => 'Opret en ny mailboks',
	'UI:OAuthEmailSynchro:Error:UnknownVendor' => 'OAuth-udbyderen %1$s findes ikke',

	// lnkEmailUidToTicket
	'Class:lnkEmailUidToTicket' => 'Kobling af e-mail-UID / sag',
	'Class:lnkEmailUidToTicket/Attribute:message_uid' => 'Beskedens UID',
	'Class:lnkEmailUidToTicket/Attribute:ticket_id' => 'Sags-ID',
	'Class:lnkEmailUidToTicket/Attribute:mailbox_id' => 'Mailboks-ID',
	'Class:lnkEmailUidToTicket/UniquenessRule:unique_message_uid_and_mailbox_id_and_ticket_id' => 'Kombinationen af mailboks-ID, besked-UID og sags-ID skal være unik.',


));
