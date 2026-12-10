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

Dict::Add('NO NO', 'Norwegian', 'Norsk', array(

	// Dictionary entries go here
	'Class:MailInboxStandard' => 'IMAP-postboks',
	'Class:MailInboxStandard+' => 'Kilde for innkommende e-poster',
	'Class:MailInboxStandard/Attribute:behavior' => 'Oppførsel ved behandling av en e-post',
	'Class:MailInboxStandard/Attribute:behavior/Value:create_only' => 'Opprett nye saker',
	'Class:MailInboxStandard/Attribute:behavior/Value:update_only' => 'Oppdater eksisterende saker',
	'Class:MailInboxStandard/Attribute:behavior/Value:both' => 'Opprett eller oppdater saker',

	'Class:MailInboxStandard/Attribute:email_storage' => 'Etter behandling av e-posten',
	'Class:MailInboxStandard/Attribute:email_storage+' => 'Handling som skal utføres etter at e-posten er behandlet. For best ytelse: hvis arkivering er ønsket, anbefales det å flytte vellykket behandlede e-poster til en annen mappe.',
	'Class:MailInboxStandard/Attribute:email_storage/Value:keep' => 'Behold i samme mappe',
	'Class:MailInboxStandard/Attribute:email_storage/Value:delete' => 'Slett umiddelbart',
	'Class:MailInboxStandard/Attribute:email_storage/Value:move' => 'Flytt til en annen mappe',

	'Class:MailInboxStandard/Attribute:target_class' => 'Saksklasse',
	'Class:MailInboxStandard/Attribute:target_class/Value:Incident' => 'Hendelse',
	'Class:MailInboxStandard/Attribute:target_class/Value:UserRequest' => 'Brukerforespørsel',
	'Class:MailInboxStandard/Attribute:target_class/Value:Change' => 'Endring',
	'Class:MailInboxStandard/Attribute:target_class/Value:Change+' => '',
	'Class:MailInboxStandard/Attribute:target_class/Value:RoutineChange' => 'Rutineendring',
	'Class:MailInboxStandard/Attribute:target_class/Value:RoutineChange+' => '',
	'Class:MailInboxStandard/Attribute:target_class/Value:NormalChange' => 'Normal endring',
	'Class:MailInboxStandard/Attribute:target_class/Value:NormalChange+' => '',
	'Class:MailInboxStandard/Attribute:target_class/Value:EmergencyChange' => 'Nødendring',
	'Class:MailInboxStandard/Attribute:target_class/Value:EmergencyChange+' => '',
	'Class:MailInboxStandard/Attribute:target_class/Value:Problem' => 'Problem',
	'Class:MailInboxStandard/Attribute:target_class/Value:Problem+' => '',
	'Class:MailInboxStandard/Attribute:debug_trace' => 'Feilsøkingsspor',
	'Class:MailInboxStandard/Attribute:debug_trace+' => '',
	'Class:MailInboxStandard/Attribute:target_folder' => 'Målmappe',
	'Class:MailInboxStandard/Attribute:target_folder+' => 'E-posten flyttes (IMAP-protokollen) til denne målmappen etter behandling. Husk å sette «Etter behandling av e-posten» til «Flytt til en annen mappe».',

	'Class:MailInboxStandard/Attribute:attcode_description' => 'Beskrivelsesattributt',
	'Class:MailInboxStandard/Attribute:attcode_description+' => 'Attributtkode for målklassen som skal motta den innledende saksbeskrivelsen. Standard er «description» hvis feltet er tomt.',
	'Class:MailInboxStandard/Attribute:attcode_caselog' => 'Saksloggattributt',
	'Class:MailInboxStandard/Attribute:attcode_caselog+' => 'Attributtkode for målklassen (sakslogg) som skal motta nye oppføringer når saken opprettes og/eller oppdateres. Standard er «public_log» hvis feltet er tomt eller ugyldig.',
	'Class:MailInboxStandard/Attribute:caselog_entry_on_create' => 'Legg til saksloggoppføring ved opprettelse',
	'Class:MailInboxStandard/Attribute:caselog_entry_on_create+' => 'Om en innledende saksloggoppføring (se «Saksloggattributt») også skal legges til når saken opprettes, i tillegg til beskrivelsen.',

	'Class:MailInboxStandard/Attribute:ticket_default_values' => 'Standardverdier for ny sak',
	'Class:MailInboxStandard/Attribute:ticket_default_title' => 'Standardtittel (hvis emnet er tomt)',
	'Class:MailInboxStandard/Attribute:title_pattern+' => 'Mønster som skal samsvare i emnet',
	'Class:MailInboxStandard/Attribute:title_pattern' => 'Tittelmønster',
	'Class:MailInboxStandard/Attribute:title_pattern?' => 'Bruk PCRE-syntaks, inkludert start- og sluttavgrenser, for å angi hvordan saksreferansen (mønsteret) ser ut slik at e-poster kan knyttes til saker.',
	'MailInbox:TitlePatternWarning' => 'Bruk kun et mønster som samsvarer med en tilfeldig identifikator som ikke kan gjettes: alle som kan sende en e-post til denne postboksen og gjetter en samsvarende referanse, kan legge til en melding i den saken. En sekvensiell referanse som R-123456 er forutsigbar.',

	'Class:MailInboxStandard/Attribute:title_pattern_ignore_patterns' => 'Ignorer mønstre i emnet (regulære uttrykk, ett per linje)', 
	
	'Class:MailInboxStandard/Attribute:stimuli' => 'Stimuli som skal brukes ved oppdatering',
	'Class:MailInboxStandard/Attribute:stimuli+' => 'Bruk en stimulus når saken er i en gitt tilstand',
	'Class:MailInboxStandard/Attribute:stimuli?' => 'En liste over state_code:stimulus_code (én per linje) som definerer stimulusen som skal brukes (kun etter oppdatering av en eksisterende sak) for den gitte tilstanden til saken. Dette er nyttig for eksempel for å automatisk omfordele en sak som er i tilstanden «venter». Bruk formatet <state_code>:<stimulus_code>',
	'Class:MailInboxStandard/Attribute:ticket_update_values' => 'Verdier for oppdatert sak',
	'Class:MailInboxStandard/Attribute:ticket_update_values+' => 'Verdier som brukes på en eksisterende sak når den oppdateres av en innkommende e-post (én attcode:value per linje). Plassholdere som $mail->subject$, $sender->name$, $this->ref$ og $current_datetime$ kan brukes.',
	'Class:MailInboxStandard/Attribute:stimuli_on_create' => 'Stimuli som skal brukes ved opprettelse',
	'Class:MailInboxStandard/Attribute:stimuli_on_create+' => 'Bruk en stimulus rett etter at en sak er opprettet, når den er i en gitt tilstand',
	'Class:MailInboxStandard/Attribute:stimuli_on_create?' => 'En liste over state_code:stimulus_code (én per linje) som definerer stimulusen som skal brukes (kun etter opprettelse av en ny sak) for den gitte tilstanden til saken. Dette er nyttig for eksempel for å automatisk tildele en ny sak. Bruk formatet <state_code>:<stimulus_code>',
	'MailInbox:Error:StimuliInvalidLine' => '%1$s: linjen "%2$s" er ugyldig. Bruk formatet <tilstandskode>:<stimuluskode>.',
	'MailInbox:Error:StimuliUnknownState' => '%1$s: "%2$s" er ikke en tilstand i målklassen "%3$s". Gyldige tilstander: %4$s.',
	'MailInbox:Error:StimuliUnknownStimulus' => '%1$s: "%2$s" er ikke en stimulus i målklassen "%3$s". Gyldige stimuli: %4$s.',
	'MailInbox:Error:StimuliNoTransition' => '%1$s: stimulus "%2$s" kan ikke brukes i tilstanden "%3$s" i målklassen "%4$s".',
	'MailInbox:Error:StimuliDuplicateState' => '%1$s: tilstanden "%2$s" er konfigurert mer enn én gang.',


	'Class:MailInboxStandard/Attribute:trace' => 'Feilsøkingsspor',
	'Class:MailInboxStandard/Attribute:trace/Value:yes' => 'Ja',
	'Class:MailInboxStandard/Attribute:trace/Value:no' => 'Nei',
	  
	   
	'Class:MailInboxStandard/Attribute:debug_log' => 'Feilsøkingslogg',
	
	'Class:MailInboxStandard/Attribute:error_behavior' => 'Oppførsel når en feil oppstår under behandling',
	'Class:MailInboxStandard/Attribute:error_behavior/Value:delete' => 'Slett meldingen fra postboksen',
	'Class:MailInboxStandard/Attribute:error_behavior/Value:mark_as_error' => 'Merk som feil', 
	'Class:MailInboxStandard/Attribute:notify_errors_to' => 'Kontakter som skal varsles ved feil',
	'Class:MailInboxStandard/Attribute:notify_errors_to+' => 'OQL-spørring som returnerer personene (f.eks. "SELECT Person WHERE email = \'admin@example.com\'") som e-poster med feil skal videresendes til.',
	'Class:MailInboxStandard/Attribute:notify_from' => 'Avsenderadresse',
	
	'Class:MailInboxStandard/Attribute:mail_aliases' => 'E-postaliaser',
	'Class:MailInboxStandard/Attribute:mail_aliases+' => 'E-postaliaser: ett per linje. Regulære uttrykk er tillatt.',

	'Class:MailInboxStandard/Attribute:authentication_results_authserv_id' => 'Pålitelig server-ID for Authentication-Results',
	'Class:MailInboxStandard/Attribute:authentication_results_authserv_id+' => 'Vertsnavn (authserv-id) for e-postserveren som faktisk autentiserer innkommende e-post for denne postboksen (f.eks. "mx.google.com"). Når dette er angitt, tar SPF/DKIM-kontrollene (brukt for å stole på oppringerens adresse) kun hensyn til «Authentication-Results»-hodet som legges til av denne serveren, og ignorerer alle andre forekomster, som ellers kunne vært forfalsket av avsenderen. La stå tomt for å stole på den første forekomsten (tidligere oppførsel).',

	'Class:MailInboxStandard/Attribute:oauth_provider' => 'OAuth-leverandør',
	'Class:MailInboxStandard/Attribute:oauth_provider+' => '',
	'Class:MailInboxStandard/Attribute:oauth_client_id' => 'OAuth-klient',
	'Class:MailInboxStandard/Attribute:oauth_client_id+' => '',
	
	// Policy: Attachments - Criteria
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_image_min_width' => 'Min. bredde (px)',
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_image_min_width+' => 'Minste bildebredde (px). Må være minst 1. Bilder som er for små, blir ikke behandlet.',
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_image_max_width' => 'Maks. bredde (px)',
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_image_max_width+' => 'Største bildebredde (px). Sett til 0 for å akseptere hvilken som helst bredde. Hvis php-gd-utvidelsen er installert, endres størrelsen på større bilder. Ellers blir de ikke behandlet.',
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_image_min_height' => 'Min. høyde (px)',
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_image_min_height+' => 'Minste høyde (px). Må være minst 1.',
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_image_max_height' => 'Maks. høyde (px)',
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_image_max_height+' => 'Største høyde (px). Sett til 0 for å akseptere hvilken som helst høyde. Hvis php-gd-utvidelsen er installert, endres størrelsen på større bilder. Ellers blir de ikke behandlet.',

	'Class:MailInboxStandard/Attribute:step_attachment_criteria_exclude_mimetypes' => 'Ekskluder MIME-typer',
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_exclude_mimetypes+' => 'Vedlegg av disse MIME-typene blir ikke behandlet. Angi én per linje.',
	
	// Sender authentication (SPF/DKIM/DMARC)
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_failures' => 'Autentiseringsresultater som behandles som feil',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_failures+' => 'Resultater rapportert av den mottakende e-postserveren (Authentication-Results) der avsenderen ikke er pålitelig. Når noen av disse oppdages, brukes den konfigurerte oppførselen, og ingen senere trinn stoler på avsenderens adresse (f.eks. for å finne oppringeren). Gjelder kun når denne retningslinjen ikke er inaktiv.',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_failures/Value:spf_fail' => 'SPF: feil',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_failures/Value:spf_softfail' => 'SPF: mykt avvik',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_failures/Value:dkim_fail' => 'DKIM: feil',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_failures/Value:dkim_softfail' => 'DKIM: mykt avvik',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_failures/Value:dkim_permerror' => 'DKIM: permanent feil',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_failures/Value:dmarc_fail' => 'DMARC: feil',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_behavior' => 'Oppførsel ved brudd',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_behavior/Value:delete' => 'Slett meldingen fra postboksen',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_behavior/Value:do_nothing' => 'Ikke gjør noe',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_behavior/Value:inactive' => 'Inaktiv',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_behavior/Value:mark_as_undesired' => 'Merk som uønsket / Behold e-posten midlertidig',

	// Policy: mail size too large
	'Class:MailInboxStandard/Attribute:policy_mail_size_too_big_behavior' => 'Oppførsel ved brudd',
	'Class:MailInboxStandard/Attribute:policy_mail_size_too_big_behavior/Value:delete' => 'Slett meldingen fra postboksen',
	'Class:MailInboxStandard/Attribute:policy_mail_size_too_big_behavior/Value:do_nothing' => 'Ikke gjør noe',
	'Class:MailInboxStandard/Attribute:policy_mail_size_too_big_behavior/Value:inactive' => 'Inaktiv',
	'Class:MailInboxStandard/Attribute:policy_mail_size_too_big_behavior/Value:mark_as_undesired' => 'Merk som uønsket / Behold e-posten midlertidig',
	'Class:MailInboxStandard/Attribute:policy_mail_size_too_big_max_size_MB' => 'Maks. størrelse (MB)',
	'Error:MailInboxStandard/Attribute:policy_mail_size_too_big_max_size_MB+' => 'Maksimal størrelse på e-posten og vedleggene. Større e-poster blir ikke behandlet. Sett til 0 for å deaktivere.',
	'Class:MailInboxStandard/Attribute:policy_attachment_max_size_behavior' => 'Oppførsel ved brudd',
	'Class:MailInboxStandard/Attribute:policy_attachment_max_size_behavior/Value:delete' => 'Slett meldingen fra postboksen',
	'Class:MailInboxStandard/Attribute:policy_attachment_max_size_behavior/Value:do_nothing' => 'Ikke gjør noe',
	'Class:MailInboxStandard/Attribute:policy_attachment_max_size_behavior/Value:fallback_ignore_large_attachments' => 'Reserveløsning: ignorer store vedlegg',
	'Class:MailInboxStandard/Attribute:policy_attachment_max_size_behavior/Value:inactive' => 'Inaktiv',
	'Class:MailInboxStandard/Attribute:policy_attachment_max_size_behavior/Value:mark_as_undesired' => 'Merk som uønsket / Behold e-posten midlertidig',
	'Class:MailInboxStandard/Attribute:policy_attachment_max_size_max_size_MB' => 'Maks. størrelse på et vedlegg (MB)',
	'Class:MailInboxStandard/Attribute:policy_attachment_max_size_max_size_MB+' => 'Maksimal størrelse på hvert enkelt vedlegg. Større vedlegg håndteres i henhold til atferden. Sett til 0 for å deaktivere.',
	
	// Policy: attachment - forbidden MIME type
	'Class:MailInboxStandard/Attribute:policy_attachment_forbidden_mimetype_behavior' => 'Oppførsel ved brudd',
	'Class:MailInboxStandard/Attribute:policy_attachment_forbidden_mimetype_behavior/Value:fallback_ignore_forbidden_attachments' => 'Reserveløsning: ignorer forbudte vedlegg',
	'Class:MailInboxStandard/Attribute:policy_attachment_forbidden_mimetype_behavior/Value:delete' => 'Slett meldingen fra postboksen',
	'Class:MailInboxStandard/Attribute:policy_attachment_forbidden_mimetype_behavior/Value:do_nothing' => 'Ikke gjør noe',
	'Class:MailInboxStandard/Attribute:policy_attachment_forbidden_mimetype_behavior/Value:inactive' => 'Inaktiv',
	'Class:MailInboxStandard/Attribute:policy_attachment_forbidden_mimetype_behavior/Value:mark_as_undesired' => 'Merk som uønsket / Behold e-posten midlertidig',
	'Class:MailInboxStandard/Attribute:policy_attachment_forbidden_mimetype_mimetypes' => 'MIME-typer (én per linje)',
	
	// Policy: no subject
	'Class:MailInboxStandard/Attribute:policy_no_subject_behavior' => 'Oppførsel ved brudd',
	'Class:MailInboxStandard/Attribute:policy_no_subject_behavior/Value:fallback_default_subject' => 'Reserveløsning: bruk standardemne',
	'Class:MailInboxStandard/Attribute:policy_no_subject_behavior/Value:delete' => 'Slett meldingen fra postboksen',
	'Class:MailInboxStandard/Attribute:policy_no_subject_behavior/Value:do_nothing' => 'Ikke gjør noe',
	'Class:MailInboxStandard/Attribute:policy_no_subject_behavior/Value:inactive' => 'Inaktiv',
	'Class:MailInboxStandard/Attribute:policy_no_subject_behavior/Value:mark_as_undesired' => 'Merk som uønsket / Behold e-posten midlertidig',
	'Class:MailInboxStandard/Attribute:policy_no_subject_default_value' => 'Standardemne',
	
	// Policy: unknown caller
	'Class:MailInboxStandard/Attribute:policy_unknown_caller_behavior' => 'Oppførsel ved brudd',
	'Class:MailInboxStandard/Attribute:policy_unknown_caller_behavior/Value:fallback_create_person' => 'Reserveløsning: opprett person',
	'Class:MailInboxStandard/Attribute:policy_unknown_caller_behavior/Value:delete' => 'Slett meldingen fra postboksen',
	'Class:MailInboxStandard/Attribute:policy_unknown_caller_behavior/Value:mark_as_undesired' =>  'Merk som uønsket / Behold e-posten midlertidig',
	'Class:MailInboxStandard/Attribute:policy_unknown_caller_default_values' => 'Standardverdier for ny person (én per linje, eksempel: org_id:1)',
	
	// Policy: other recipients
	'Class:MailInboxStandard/Attribute:policy_other_recipients_behavior' => 'Oppførsel ved brudd',
	'Class:MailInboxStandard/Attribute:policy_other_recipients_behavior/Value:fallback_add_existing_other_contacts' => 'Reserveløsning: koble kun til eksisterende kontakter',
	'Class:MailInboxStandard/Attribute:policy_other_recipients_behavior/Value:fallback_add_other_contacts' => 'Reserveløsning: koble alltid til kontakt, opprett kontakt om nødvendig',
	'Class:MailInboxStandard/Attribute:policy_other_recipients_behavior/Value:fallback_ignore_other_contacts' => 'Reserveløsning: ignorer alle andre kontakter',
	'Class:MailInboxStandard/Attribute:policy_other_recipients_behavior/Value:delete' => 'Slett meldingen fra postboksen',
	'Class:MailInboxStandard/Attribute:policy_other_recipients_behavior/Value:do_nothing' => 'Ikke gjør noe',
	'Class:MailInboxStandard/Attribute:policy_other_recipients_behavior/Value:inactive' => 'Inaktiv',
	'Class:MailInboxStandard/Attribute:policy_other_recipients_behavior/Value:mark_as_undesired' => 'Merk som uønsket / Behold e-posten midlertidig',
	'Class:MailInboxStandard/Attribute:policy_other_recipients_default_values' => 'Standardverdier for ny person (én per linje, eksempel: org_id:1)',
	
	// Policy: closed ticket
	'Class:MailInboxStandard/Attribute:policy_ticket_closed_behavior' => 'Oppførsel ved brudd',
	'Class:MailInboxStandard/Attribute:policy_ticket_closed_behavior+' => 'Tips: som standard kan ikke lukkede saker gjenåpnes. Dette krever endringer i datamodellen.',
	'Class:MailInboxStandard/Attribute:policy_ticket_closed_behavior/Value:fallback_reopen' => 'Reserveløsning: gjenåpne sak',
	'Class:MailInboxStandard/Attribute:policy_ticket_closed_behavior/Value:delete' => 'Slett meldingen fra postboksen',
	'Class:MailInboxStandard/Attribute:policy_ticket_closed_behavior/Value:do_nothing' => 'Ikke gjør noe',
	'Class:MailInboxStandard/Attribute:policy_ticket_closed_behavior/Value:inactive' => 'Inaktiv',
	'Class:MailInboxStandard/Attribute:policy_ticket_closed_behavior/Value:mark_as_undesired' => 'Merk som uønsket / Behold e-posten midlertidig',
	
	// Policy: resolved ticket
	'Class:MailInboxStandard/Attribute:policy_ticket_resolved_behavior' => 'Oppførsel ved brudd',
	'Class:MailInboxStandard/Attribute:policy_ticket_resolved_behavior/Value:fallback_reopen' => 'Reserveløsning: gjenåpne sak',
	'Class:MailInboxStandard/Attribute:policy_ticket_resolved_behavior/Value:delete' => 'Slett meldingen fra postboksen',
	'Class:MailInboxStandard/Attribute:policy_ticket_resolved_behavior/Value:do_nothing' => 'Ikke gjør noe',
	'Class:MailInboxStandard/Attribute:policy_ticket_resolved_behavior/Value:inactive' => 'Inaktiv',
	'Class:MailInboxStandard/Attribute:policy_ticket_resolved_behavior/Value:mark_as_undesired' => 'Merk som uønsket / Behold e-posten midlertidig',
	 
	// Policy: unknown ticket
	'Class:MailInboxStandard/Attribute:policy_ticket_unknown_behavior' => 'Oppførsel ved brudd', 
	'Class:MailInboxStandard/Attribute:policy_ticket_unknown_behavior/Value:delete' => 'Slett meldingen fra postboksen',
	'Class:MailInboxStandard/Attribute:policy_ticket_unknown_behavior/Value:do_nothing' => 'Ikke gjør noe',
	'Class:MailInboxStandard/Attribute:policy_ticket_unknown_behavior/Value:inactive' => 'Inaktiv',
	'Class:MailInboxStandard/Attribute:policy_ticket_unknown_behavior/Value:mark_as_undesired' => 'Merk som uønsket / Behold e-posten midlertidig',
	
	// Policy: undesired title patterns
	'Class:MailInboxStandard/Attribute:policy_undesired_pattern_behavior' => 'Oppførsel ved brudd', 
	'Class:MailInboxStandard/Attribute:policy_undesired_pattern_behavior/Value:delete' => 'Slett meldingen fra postboksen',
	'Class:MailInboxStandard/Attribute:policy_undesired_pattern_behavior/Value:do_nothing' => 'Ikke gjør noe',
	'Class:MailInboxStandard/Attribute:policy_undesired_pattern_behavior/Value:inactive' => 'Inaktiv',
	'Class:MailInboxStandard/Attribute:policy_undesired_pattern_behavior/Value:mark_as_undesired' => 'Merk som uønsket / Behold e-posten midlertidig',
	'Class:MailInboxStandard/Attribute:policy_undesired_pattern_patterns' => 'Uønskede mønstre i emnet (regulære uttrykk, ett per linje)', 
	
	
	// Policy: remove parts of title
	'Class:MailInboxStandard/Attribute:policy_remove_pattern_behavior' => 'Fjern mønstre fra emnet', 
	'Class:MailInboxStandard/Attribute:policy_remove_pattern_behavior/Value:do_nothing' => 'Ikke gjør noe',
	'Class:MailInboxStandard/Attribute:policy_remove_pattern_behavior/Value:inactive' => 'Inaktiv',
	'Class:MailInboxStandard/Attribute:policy_remove_pattern_behavior/Value:fallback_remove' => 'Fjern deler av emnet',
	'Class:MailInboxStandard/Attribute:policy_remove_pattern_patterns' => 'Mønstre som skal fjernes fra emnet (regulære uttrykk, ett per linje)', 
	
	// Policy: Caller must be same as original ticket caller
	'Class:MailInboxStandard/Attribute:policy_other_email_caller_than_ticket_caller_behavior' => 'Oppførsel ved brudd',
	'Class:MailInboxStandard/Attribute:policy_other_email_caller_than_ticket_caller_behavior/Value:delete' => 'Slett meldingen fra postboksen',
	'Class:MailInboxStandard/Attribute:policy_other_email_caller_than_ticket_caller_behavior/Value:do_nothing' => 'Ikke gjør noe',
	'Class:MailInboxStandard/Attribute:policy_other_email_caller_than_ticket_caller_behavior/Value:inactive' => 'Inaktiv',
	'Class:MailInboxStandard/Attribute:policy_other_email_caller_than_ticket_caller_behavior/Value:mark_as_undesired' => 'Merk som uønsket / Behold e-posten midlertidig',
	
	// Policy: Auto reply
	'Class:MailInboxStandard/Attribute:policy_autoreply_behavior' => 'Oppførsel ved brudd',
	'Class:MailInboxStandard/Attribute:policy_autoreply_behavior/Value:delete' => 'Slett meldingen fra postboksen',
	'Class:MailInboxStandard/Attribute:policy_autoreply_behavior/Value:do_nothing' => 'Ikke gjør noe',
	'Class:MailInboxStandard/Attribute:policy_autoreply_behavior/Value:inactive' => 'Inaktiv',
	'Class:MailInboxStandard/Attribute:policy_autoreply_behavior/Value:mark_as_undesired' => 'Merk som uønsket / Behold e-posten midlertidig',
	
	// Policy: Non Delivery Report
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_behavior' => 'Oppførsel ved brudd',
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_behavior/Value:delete' => 'Slett meldingen fra postboksen',
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_behavior/Value:do_nothing' => 'Ikke gjør noe',
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_behavior/Value:inactive' => 'Inaktiv',
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_behavior/Value:mark_as_undesired' => 'Merk som uønsket',
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_mark_caller_as_inactive' => 'Merk oppringer som inaktiv',
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_mark_caller_as_inactive+' => 'Oppringeren merkes som inaktiv hvis leveringsfeilen ser ut til å være permanent og det er stor sikkerhet for at mottakeren ikke lenger kan nås på denne e-postadressen.',
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_mark_caller_as_inactive/Value:yes' => 'Ja',
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_mark_caller_as_inactive/Value:no' => 'Nei',

	// Step: Update caller attributes
	'Class:MailInboxStandard/Attribute:step_update_caller_attributes' => 'Oppdater oppringerens attributter (ett per linje, eksempel: status:active)',
	'Class:MailInboxStandard/Attribute:step_update_caller_attributes+' => 'Brukes på oppringerens personpost hver gang en vellykket behandlet e-post samsvarer med en eksisterende kontakt. La stå tomt for ikke å oppdatere noe. E-postplassholdere (f.eks. $mail->caller_email$) kan brukes i verdiene.',

	// Policy: Sender Email Address
	'Class:MailInboxStandard/Attribute:policy_sender_email_address_behavior' => 'Oppførsel ved brudd',
	'Class:MailInboxStandard/Attribute:policy_sender_email_address_behavior/Value:delete' => 'Slett meldingen fra postboksen',
	'Class:MailInboxStandard/Attribute:policy_sender_email_address_behavior/Value:do_nothing' => 'Ikke gjør noe',
	'Class:MailInboxStandard/Attribute:policy_sender_email_address_behavior/Value:inactive' => 'Inaktiv',
	'Class:MailInboxStandard/Attribute:policy_sender_email_address_behavior/Value:mark_as_undesired' => 'Merk som uønsket',
	'Class:MailInboxStandard/Attribute:policy_sender_email_address_patterns' => 'Mønstre',
	'Class:MailInboxStandard/Attribute:policy_sender_email_address_patterns+' => 'Enhver e-post der avsenderens e-postadresse samsvarer med ett av de definerte regulære uttrykkene (ett per linje), regnes som et brudd.',

	
	
	// Headers
	'MailInbox:Server' => 'Postboksoppsett',
	'MailInbox:Server+' => 'Tilkobling til e-postserveren. Tilkoblingen er kryptert som standard, og serverens sertifikat valideres. Deaktiver kun valideringen for en server med et ikke-klarert sertifikat: påloggingsdata og e-postinnhold er da utsatt for man-in-the-middle-angrep.',
	'MailInbox:Behavior' => 'Oppførsel ved innkommende e-poster',
	'MailInbox:Errors' => 'E-poster med feil',
	'MailInbox:Settings' => 'Innstillinger',

	// Validation messages
	'MailInbox:Error:TargetFolderRequired' => 'Målmappen må angis for en aktiv postboks.',
	'MailInbox:Error:CaseLogAttCodeRequired' => 'Saksloggens attributtkode må være et gyldig attributt for målklassen \'%1$s\'.',
	'MailInbox:Error:DescriptionOrCaseLogAttCodeRequired' => 'Enten beskrivelsens attributtkode eller saksloggens attributtkode må være et gyldig attributt for målklassen \'%1$s\'.',
	'MailInbox:Error:DescriptionAttCodeMustHaveMaxSize' => 'Beskrivelsesattributtet \'%1$s\' i målklassen \'%2$s\' har ingen maksimal størrelse og kan ikke brukes til å lagre den innledende saksbeskrivelsen.',

	// Steps
	'MailInbox:StepAttachmentCriteria' => 'Innebygde e-postbilder',
	'MailInbox:StepAttachmentCriteria+' => 'Regler for bilder i innkommende e-poster: bilder som er for små (for eksempel signaturlogoer) ignoreres; bilder som er for store endres i størrelse hvis php-gd er tilgjengelig.',
	'MailInbox:PolicySenderAuthentication' => 'Avsenderautentisering (SPF/DKIM/DMARC)',
	'MailInbox:PolicySenderAuthentication+' => 'Mistror avsendere basert på SPF-, DKIM- og DMARC-resultatene som rapporteres av den mottakende e-postserveren. Fungerer kun hvis serveren legger til et Authentication-Results-hode.',
	'MailInbox:PolicyMailSize' => 'E-poststørrelse',
	'MailInbox:PolicyMailSize+' => 'Håndterer e-poster (inkludert vedlegg) som er større enn maksimal størrelse.',
	'MailInbox:PolicyAttachmentMaxSize' => 'Vedlegg - Maksimal størrelse',
	'MailInbox:PolicyAttachmentMaxSize+' => 'Håndterer e-poster med et vedlegg som er større enn den maksimale størrelsen.',
	'MailInbox:PolicyAttachmentForbiddenMimeType' => 'Vedlegg - forbudt MIME-type',
	'MailInbox:PolicyAttachmentForbiddenMimeType+' => 'Håndterer e-poster med et vedlegg av en forbudt MIME-type, basert på både den oppgitte typen og det oppdagede innholdet.',
	'MailInbox:PolicyAttachmentIgnoredMimeType' => 'Vedlegg - ignorert MIME-type',
	'MailInbox:PolicyAttachmentIgnoredMimeType+' => 'Vedlegg av disse MIME-typene hoppes over. Selve e-posten behandles fortsatt.',
	'MailInbox:PolicyUndesiredPattern' => 'Uønskede tittelmønstre',
	'MailInbox:PolicyUndesiredPattern+' => 'E-poster med et emne som samsvarer med ett av de regulære uttrykkene, regnes som uønskede.',
	'MailInbox:PolicyRemovePattern' => 'Fjern uønskede tittelmønstre',
	'MailInbox:PolicyRemovePattern+' => 'Fjerner delene av emnet som samsvarer med disse regulære uttrykkene, slik at de ikke havner i sakstittelen.',
	'MailInbox:PolicyIgnorePattern' => 'Ignorer uønskede tittelmønstre',
	'MailInbox:PolicyIgnorePattern+' => 'Deler av emnet som samsvarer med disse regulære uttrykkene, ignoreres når saksreferansen søkes etter, for eksempel når en annen servicedesk bruker en lignende referanse.',
	'MailInbox:PolicyResolvedTicket' => 'Løste saker',
	'MailInbox:PolicyResolvedTicket+' => 'Håndterer svar på en løst sak: bruk oppførselen, eller gjenåpne saken.',
	'MailInbox:PolicyClosedTicket' => 'Lukkede saker',
	'MailInbox:PolicyClosedTicket+' => 'Håndterer svar på en lukket sak. Som standard kan ikke lukkede saker gjenåpnes; dette krever endringer i datamodellen.',
	'MailInbox:PolicyUnknownTicket' => 'Ukjente saker',
	'MailInbox:PolicyUnknownTicket+' => 'Håndterer e-poster med en saksreferanse i emnet som ikke samsvarer med noen eksisterende sak.',
	'MailInbox:PolicyNoSubject' => 'Uten emne',
	'MailInbox:PolicyNoSubject+' => 'Håndterer e-poster uten emne: bruk oppførselen, eller bruk et standardemne.',
	'MailInbox:PolicyUnknownCaller' => 'Ukjent oppringer',
	'MailInbox:PolicyUnknownCaller+' => 'Håndterer e-poster fra en avsender som ikke er en kjent person: bruk oppførselen, eller opprett en person med standardverdiene.',
	'MailInbox:PolicyOtherRecipients' => 'Andre mottakere angitt i Til: eller Kopi:',
	'MailInbox:PolicyOtherRecipients+' => 'Håndterer e-poster med andre mottakere enn denne postboksen i Til: eller Kopi:. De kan ignoreres eller kobles til saken (kun eksisterende kontakter, eller opprettet ved behov).',
	'MailInbox:PolicyOtherEmailCallerThanTicketCaller' => 'Begrens aksepterte e-postsvar til e-postadressen til sakens opprinnelige oppringer',
	'MailInbox:PolicyOtherEmailCallerThanTicketCaller+' => 'Godtar kun svar på en sak fra den opprinnelige oppringeren. Svar fra andre avsendere håndteres i henhold til oppførselen, noe som hjelper mot forfalskede svar.',
	'MailInbox:PolicyAutoReply' => 'Autosvar',
	'MailInbox:PolicyAutoReply+' => 'Håndterer automatisk genererte e-poster, for eksempel fraværsmeldinger, for å unngå e-postløkker med andre systemer.',
	'MailInbox:PolicyNonDeliveryReport' => 'Rapporter om leveringsfeil',
	'MailInbox:PolicyNonDeliveryReport+' => 'Håndterer rapporter om leveringsfeil (returer). Oppringeren kan merkes som inaktiv hvis feilen ser ut til å være permanent.',
	'MailInbox:StepUpdateCallerAttributes' => 'Oppdater oppringerens attributter',
	'MailInbox:StepUpdateCallerAttributes+' => 'Oppdaterer attributter for oppringerens person hver gang en e-post samsvarer med en eksisterende kontakt.',
	'MailInbox:PolicySenderEmailAddress' => 'Blokker avsendere med mønstre for e-postadresse',
	'MailInbox:PolicySenderEmailAddress+' => 'Håndterer e-poster der avsenderens e-postadresse samsvarer med ett av de regulære uttrykkene.',

	// Validation messages
	'MailInbox:Error:NotifyErrorsToMustTargetContact' => 'Spørringen som velger %1$s må peke på klassen \'Contact\' (eller en underklasse som \'Person\' eller \'Team\'), ikke \'%2$s\'.',
	'Class:TriggerOnMailUpdate/Error:InvalidFilterArgument' => '%1$s: spørringsargumentet \':%2$s\' støttes ikke. Tilgjengelig: :this->(attributt i målklassen), :sender->(attributt i Person), :mail->(ett av: %3$s), %4$s.',

	'Menu:MailInboxes' => 'Innkommende e-postbokser',
	'Menu:MailInboxes+' => 'Oppsett av bokser som skannes etter innkommende e-poster',
	 
	'MailInboxStandard:DebugTrace' => 'Feilsøkingsspor',
	'MailInboxStandard:DebugTraceNotActive' => 'Aktiver feilsøkingssporet i denne boksen for å se en detaljert logg over hva som skjer.',
	'MailInboxStandard:DebugTraceAccessDenied' => 'Du har ikke tillatelse til å se feilsøkingssporet for denne boksen.',
	
	'MailPolicy:CreateOrUpdateTicket:NoDescriptionProvided' => 'Ingen beskrivelse oppgitt',
	
	// OAuth2
	'UI:OAuthEmailSynchro:Wizard:ResultConf:Panel:Title' => 'Opprett en postboks',
	'UI:OAuthEmailSynchro:Wizard:ResultConf:Panel:Description' => 'Opprett en ny postboks for å hente e-poster fra en ekstern e-postleverandør ved å bruke denne OAuth-tilkoblingen som autentiseringsmetode',
	'UI:OAuthEmailSynchro:Wizard:ResultConf:Panel:CreateNewMailbox' => 'Opprett en ny postboks',
	'UI:OAuthEmailSynchro:Error:UnknownVendor' => 'OAuth-leverandøren %1$s finnes ikke',
	
	// lnkEmailUidToTicket
	'Class:lnkEmailUidToTicket' => 'Kobling e-post-UID / sak',
	'Class:lnkEmailUidToTicket/Attribute:message_uid' => 'Meldings-UID',
	'Class:lnkEmailUidToTicket/Attribute:ticket_id' => 'Saks-ID',
	'Class:lnkEmailUidToTicket/Attribute:mailbox_id' => 'Postboks-ID',
	'Class:lnkEmailUidToTicket/UniquenessRule:unique_message_uid_and_mailbox_id_and_ticket_id' => 'Kombinasjonen av postboks-ID, meldings-UID og saks-ID må være unik.',
	
	
));
