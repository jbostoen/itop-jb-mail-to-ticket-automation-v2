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

Dict::Add('SL SI', 'Slovenian', 'Slovenščina', array(

	// Dictionary entries go here
	'Class:MailInboxStandard' => 'IMAP poštni predal',
	'Class:MailInboxStandard+' => 'Vir dohodne e-pošte',
	'Class:MailInboxStandard/Attribute:behavior' => 'Obnašanje pri obdelavi e-pošte',
	'Class:MailInboxStandard/Attribute:behavior/Value:create_only' => 'Ustvari nove zahtevke',
	'Class:MailInboxStandard/Attribute:behavior/Value:update_only' => 'Posodobi obstoječe zahtevke',
	'Class:MailInboxStandard/Attribute:behavior/Value:both' => 'Ustvari ali posodobi zahtevke',

	'Class:MailInboxStandard/Attribute:email_storage' => 'Po obdelavi e-pošte',
	'Class:MailInboxStandard/Attribute:email_storage+' => 'Dejanje po obdelavi e-pošte. Za najboljšo zmogljivost: če je želena arhivacija, je priporočljivo uspešno obdelana e-poštna sporočila premakniti v drugo mapo.',
	'Class:MailInboxStandard/Attribute:email_storage/Value:keep' => 'Obdrži v isti mapi',
	'Class:MailInboxStandard/Attribute:email_storage/Value:delete' => 'Takoj izbriši',
	'Class:MailInboxStandard/Attribute:email_storage/Value:move' => 'Premakni v drugo mapo',

	'Class:MailInboxStandard/Attribute:target_class' => 'Razred zahtevka',
	'Class:MailInboxStandard/Attribute:target_class/Value:Incident' => 'Incident',
	'Class:MailInboxStandard/Attribute:target_class/Value:UserRequest' => 'Uporabniška zahteva',
	'Class:MailInboxStandard/Attribute:target_class/Value:Change' => 'Sprememba',
	'Class:MailInboxStandard/Attribute:target_class/Value:Change+' => '',
	'Class:MailInboxStandard/Attribute:target_class/Value:RoutineChange' => 'Rutinska sprememba',
	'Class:MailInboxStandard/Attribute:target_class/Value:RoutineChange+' => '',
	'Class:MailInboxStandard/Attribute:target_class/Value:NormalChange' => 'Običajna sprememba',
	'Class:MailInboxStandard/Attribute:target_class/Value:NormalChange+' => '',
	'Class:MailInboxStandard/Attribute:target_class/Value:EmergencyChange' => 'Nujna sprememba',
	'Class:MailInboxStandard/Attribute:target_class/Value:EmergencyChange+' => '',
	'Class:MailInboxStandard/Attribute:target_class/Value:Problem' => 'Problem',
	'Class:MailInboxStandard/Attribute:target_class/Value:Problem+' => '',
	'Class:MailInboxStandard/Attribute:debug_trace' => 'Sled razhroščevanja',
	'Class:MailInboxStandard/Attribute:debug_trace+' => '',
	'Class:MailInboxStandard/Attribute:target_folder' => 'Ciljna mapa',
	'Class:MailInboxStandard/Attribute:target_folder+' => 'E-poštno sporočilo bo po obdelavi premaknjeno (protokol IMAP) v to ciljno mapo. Ne pozabite nastavitve „Po obdelavi e-pošte“ nastaviti na „Premakni v drugo mapo“.',

	'Class:MailInboxStandard/Attribute:attcode_description' => 'Atribut opisa',
	'Class:MailInboxStandard/Attribute:attcode_description+' => 'Koda atributa ciljnega razreda, ki naj prejme začetni opis zahtevka. Če je prazna, se uporabi „description“.',
	'Class:MailInboxStandard/Attribute:attcode_caselog' => 'Atribut dnevnika primera',
	'Class:MailInboxStandard/Attribute:attcode_caselog+' => 'Koda atributa ciljnega razreda (dnevnik primera), ki naj prejema nove vnose ob ustvarjanju in/ali posodabljanju zahtevka. Če je prazna ali neveljavna, se uporabi „public_log“.',
	'Class:MailInboxStandard/Attribute:caselog_entry_on_create' => 'Dodaj vnos v dnevnik primera ob ustvarjanju',
	'Class:MailInboxStandard/Attribute:caselog_entry_on_create+' => 'Določa, ali naj se ob ustvarjanju zahtevka poleg opisa doda tudi začetni vnos v dnevnik primera (glejte „Atribut dnevnika primera“).',

	'Class:MailInboxStandard/Attribute:ticket_default_values' => 'Privzete vrednosti za nov zahtevek',
	'Class:MailInboxStandard/Attribute:ticket_default_title' => 'Privzeti naslov (če je zadeva prazna)',
	'Class:MailInboxStandard/Attribute:title_pattern+' => 'Vzorec za ujemanje v zadevi',
	'Class:MailInboxStandard/Attribute:title_pattern' => 'Vzorec naslova',
	'Class:MailInboxStandard/Attribute:title_pattern?' => 'Uporabite sintakso PCRE, vključno z začetnim in končnim ločilom, da določite, kako izgleda sklic zahtevka (vzorec), da je mogoče e-poštna sporočila povezati z zahtevki.',
	'MailInbox:TitlePatternWarning' => 'Zanašajte se samo na vzorec, ki se ujema z naključnim, nepredvidljivim identifikatorjem: vsakdo, ki lahko pošlje e-pošto v ta predal in ugane ustrezen sklic, lahko doda sporočilo k temu zahtevku. Zaporedni sklic, kot je R-123456, je predvidljiv.',

	'Class:MailInboxStandard/Attribute:title_pattern_ignore_patterns' => 'Prezri vzorce v zadevi (regularni izrazi, eden na vrstico)', 
	
	'Class:MailInboxStandard/Attribute:stimuli' => 'Dražljaji, ki se uporabijo ob posodobitvi',
	'Class:MailInboxStandard/Attribute:stimuli+' => 'Uporabi dražljaj, ko je zahtevek v določenem stanju',
	'Class:MailInboxStandard/Attribute:stimuli?' => 'Seznam state_code:stimulus_code (eden na vrstico), ki določa dražljaj za uporabo (samo po posodobitvi obstoječega zahtevka) za dano stanje zahtevka. To je uporabno na primer za samodejno ponovno dodelitev zahtevka v stanju „na čakanju“. Uporabite obliko <state_code>:<stimulus_code>',
	'Class:MailInboxStandard/Attribute:ticket_update_values' => 'Vrednosti za posodobljen zahtevek',
	'Class:MailInboxStandard/Attribute:ticket_update_values+' => 'Vrednosti, uporabljene na obstoječem zahtevku, ko ga posodobi dohodno e-poštno sporočilo (en attcode:value na vrstico). Uporabite lahko označbe mesta, kot so $mail->subject$, $sender->name$, $this->ref$ in $current_datetime$.',
	'Class:MailInboxStandard/Attribute:stimuli_on_create' => 'Dražljaji, ki se uporabijo ob ustvarjanju',
	'Class:MailInboxStandard/Attribute:stimuli_on_create+' => 'Uporabi dražljaj takoj po ustvarjanju zahtevka, ko je v določenem stanju',
	'Class:MailInboxStandard/Attribute:stimuli_on_create?' => 'Seznam state_code:stimulus_code (eden na vrstico), ki določa dražljaj za uporabo (samo po ustvarjanju novega zahtevka) za dano stanje zahtevka. To je uporabno na primer za samodejno dodelitev novega zahtevka. Uporabite obliko <state_code>:<stimulus_code>',
	'MailInbox:Error:StimuliInvalidLine' => '%1$s: vrstica "%2$s" ni veljavna. Uporabite obliko <koda_stanja>:<koda_dražljaja>.',
	'MailInbox:Error:StimuliUnknownState' => '%1$s: "%2$s" ni stanje ciljnega razreda "%3$s". Veljavna stanja: %4$s.',
	'MailInbox:Error:StimuliUnknownStimulus' => '%1$s: "%2$s" ni dražljaj ciljnega razreda "%3$s". Veljavni dražljaji: %4$s.',
	'MailInbox:Error:StimuliNoTransition' => '%1$s: dražljaja "%2$s" ni mogoče uporabiti v stanju "%3$s" ciljnega razreda "%4$s".',
	'MailInbox:Error:StimuliDuplicateState' => '%1$s: stanje "%2$s" je nastavljeno večkrat.',


	'Class:MailInboxStandard/Attribute:trace' => 'Sled razhroščevanja',
	'Class:MailInboxStandard/Attribute:trace/Value:yes' => 'Da',
	'Class:MailInboxStandard/Attribute:trace/Value:no' => 'Ne',
	  
	   
	'Class:MailInboxStandard/Attribute:debug_log' => 'Dnevnik razhroščevanja',
	
	'Class:MailInboxStandard/Attribute:error_behavior' => 'Obnašanje ob napaki med obdelavo',
	'Class:MailInboxStandard/Attribute:error_behavior/Value:delete' => 'Izbriši sporočilo iz poštnega predala',
	'Class:MailInboxStandard/Attribute:error_behavior/Value:mark_as_error' => 'Označi kot napako', 
	'Class:MailInboxStandard/Attribute:notify_errors_to' => 'Stiki za obveščanje ob napaki',
	'Class:MailInboxStandard/Attribute:notify_errors_to+' => 'Poizvedba OQL, ki vrne osebe (npr. "SELECT Person WHERE email = \'admin@example.com\'"), ki jim bodo posredovana e-poštna sporočila z napako.',
	'Class:MailInboxStandard/Attribute:notify_from' => 'Naslov pošiljatelja',
	
	'Class:MailInboxStandard/Attribute:mail_aliases' => 'Vzdevki pošte',
	'Class:MailInboxStandard/Attribute:mail_aliases+' => 'Vzdevki pošte: eden na vrstico. Dovoljeni so regularni izrazi.',

	'Class:MailInboxStandard/Attribute:authentication_results_authserv_id' => 'Zaupanja vreden ID strežnika Authentication-Results',
	'Class:MailInboxStandard/Attribute:authentication_results_authserv_id+' => 'Ime gostitelja (authserv-id) poštnega strežnika, ki dejansko overja dohodno pošto za ta predal (npr. "mx.google.com"). Ko je nastavljeno, preverjanja SPF/DKIM (uporabljena za zaupanje naslovu klicatelja) upoštevajo samo glavo „Authentication-Results“, ki jo doda ta strežnik, vse druge pojavitve pa prezrejo, saj bi jih sicer lahko ponaredil pošiljatelj. Pustite prazno, če želite zaupati prvi najdeni pojavitvi (prejšnje obnašanje).',

	'Class:MailInboxStandard/Attribute:oauth_provider' => 'Ponudnik OAuth',
	'Class:MailInboxStandard/Attribute:oauth_provider+' => '',
	'Class:MailInboxStandard/Attribute:oauth_client_id' => 'Odjemalec OAuth',
	'Class:MailInboxStandard/Attribute:oauth_client_id+' => '',
	
	// Policy: Attachments - Criteria
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_image_min_width' => 'Najmanjša širina (px)',
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_image_min_width+' => 'Najmanjša širina slike (px). Biti mora vsaj 1. Premajhne slike ne bodo obdelane.',
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_image_max_width' => 'Največja širina (px)',
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_image_max_width+' => 'Največja širina slike (px). Nastavite 0 za sprejem poljubne širine. Če je nameščena razširitev php-gd, bodo večje slike pomanjšane. Sicer ne bodo obdelane.',
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_image_min_height' => 'Najmanjša višina (px)',
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_image_min_height+' => 'Najmanjša višina (px). Biti mora vsaj 1.',
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_image_max_height' => 'Največja višina (px)',
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_image_max_height+' => 'Največja višina (px). Nastavite 0 za sprejem poljubne višine. Če je nameščena razširitev php-gd, bodo večje slike pomanjšane. Sicer ne bodo obdelane.',

	'Class:MailInboxStandard/Attribute:step_attachment_criteria_exclude_mimetypes' => 'Izključi vrste MIME',
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_exclude_mimetypes+' => 'Priponke teh vrst MIME ne bodo obdelane. Navedite eno na vrstico.',
	
	// Sender authentication (SPF/DKIM/DMARC)
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_failures' => 'Rezultati overjanja, obravnavani kot neuspeh',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_failures+' => 'Rezultati, ki jih sporoči sprejemni poštni strežnik (Authentication-Results), pri katerih pošiljatelju ni mogoče zaupati. Ko je zaznan kateri koli od njih, se uporabi nastavljeno obnašanje in noben poznejši korak ne zaupa naslovu pošiljatelja (npr. pri iskanju ujemanja s klicateljem). Velja samo, kadar ta pravilnik ni neaktiven.',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_failures/Value:spf_fail' => 'SPF: neuspeh',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_failures/Value:spf_softfail' => 'SPF: delni neuspeh',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_failures/Value:dkim_fail' => 'DKIM: neuspeh',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_failures/Value:dkim_softfail' => 'DKIM: delni neuspeh',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_failures/Value:dkim_permerror' => 'DKIM: trajna napaka',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_failures/Value:dmarc_fail' => 'DMARC: neuspeh',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_behavior' => 'Obnašanje ob kršitvi',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_behavior/Value:delete' => 'Izbriši sporočilo iz poštnega predala',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_behavior/Value:do_nothing' => 'Ne naredi ničesar',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_behavior/Value:inactive' => 'Neaktivno',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_behavior/Value:mark_as_undesired' => 'Označi kot nezaželeno / Začasno obdrži e-poštno sporočilo',

	// Policy: mail size too large
	'Class:MailInboxStandard/Attribute:policy_mail_size_too_big_behavior' => 'Obnašanje ob kršitvi',
	'Class:MailInboxStandard/Attribute:policy_mail_size_too_big_behavior/Value:delete' => 'Izbriši sporočilo iz poštnega predala',
	'Class:MailInboxStandard/Attribute:policy_mail_size_too_big_behavior/Value:do_nothing' => 'Ne naredi ničesar',
	'Class:MailInboxStandard/Attribute:policy_mail_size_too_big_behavior/Value:inactive' => 'Neaktivno',
	'Class:MailInboxStandard/Attribute:policy_mail_size_too_big_behavior/Value:mark_as_undesired' => 'Označi kot nezaželeno / Začasno obdrži e-poštno sporočilo',
	'Class:MailInboxStandard/Attribute:policy_mail_size_too_big_max_size_MB' => 'Največja velikost (MB)',
	'Error:MailInboxStandard/Attribute:policy_mail_size_too_big_max_size_MB+' => 'Največja velikost e-poštnega sporočila s priponkami. Večja sporočila ne bodo obdelana. Nastavite 0 za izklop.',
	'Class:MailInboxStandard/Attribute:policy_attachment_max_size_behavior' => 'Obnašanje ob kršitvi',
	'Class:MailInboxStandard/Attribute:policy_attachment_max_size_behavior/Value:delete' => 'Izbriši sporočilo iz poštnega predala',
	'Class:MailInboxStandard/Attribute:policy_attachment_max_size_behavior/Value:do_nothing' => 'Ne naredi ničesar',
	'Class:MailInboxStandard/Attribute:policy_attachment_max_size_behavior/Value:fallback_ignore_large_attachments' => 'Nadomestna možnost: prezri velike priloge',
	'Class:MailInboxStandard/Attribute:policy_attachment_max_size_behavior/Value:inactive' => 'Neaktivno',
	'Class:MailInboxStandard/Attribute:policy_attachment_max_size_behavior/Value:mark_as_undesired' => 'Označi kot nezaželeno / Začasno obdrži e-poštno sporočilo',
	'Class:MailInboxStandard/Attribute:policy_attachment_max_size_max_size_MB' => 'Največja velikost priloge (MB)',
	'Class:MailInboxStandard/Attribute:policy_attachment_max_size_max_size_MB+' => 'Največja velikost vsake posamezne priloge. Večje priloge se obravnavajo glede na izbrano obnašanje. Nastavite na 0, da izklopite.',
	
	// Policy: attachment - forbidden MIME type
	'Class:MailInboxStandard/Attribute:policy_attachment_forbidden_mimetype_behavior' => 'Obnašanje ob kršitvi',
	'Class:MailInboxStandard/Attribute:policy_attachment_forbidden_mimetype_behavior/Value:fallback_ignore_forbidden_attachments' => 'Nadomestna rešitev: prezri prepovedane priponke',
	'Class:MailInboxStandard/Attribute:policy_attachment_forbidden_mimetype_behavior/Value:delete' => 'Izbriši sporočilo iz poštnega predala',
	'Class:MailInboxStandard/Attribute:policy_attachment_forbidden_mimetype_behavior/Value:do_nothing' => 'Ne naredi ničesar',
	'Class:MailInboxStandard/Attribute:policy_attachment_forbidden_mimetype_behavior/Value:inactive' => 'Neaktivno',
	'Class:MailInboxStandard/Attribute:policy_attachment_forbidden_mimetype_behavior/Value:mark_as_undesired' => 'Označi kot nezaželeno / Začasno obdrži e-poštno sporočilo',
	'Class:MailInboxStandard/Attribute:policy_attachment_forbidden_mimetype_mimetypes' => 'Vrste MIME (ena na vrstico)',
	
	// Policy: no subject
	'Class:MailInboxStandard/Attribute:policy_no_subject_behavior' => 'Obnašanje ob kršitvi',
	'Class:MailInboxStandard/Attribute:policy_no_subject_behavior/Value:fallback_default_subject' => 'Nadomestna rešitev: uporabi privzeto zadevo',
	'Class:MailInboxStandard/Attribute:policy_no_subject_behavior/Value:delete' => 'Izbriši sporočilo iz poštnega predala',
	'Class:MailInboxStandard/Attribute:policy_no_subject_behavior/Value:do_nothing' => 'Ne naredi ničesar',
	'Class:MailInboxStandard/Attribute:policy_no_subject_behavior/Value:inactive' => 'Neaktivno',
	'Class:MailInboxStandard/Attribute:policy_no_subject_behavior/Value:mark_as_undesired' => 'Označi kot nezaželeno / Začasno obdrži e-poštno sporočilo',
	'Class:MailInboxStandard/Attribute:policy_no_subject_default_value' => 'Privzeta zadeva',
	
	// Policy: unknown caller
	'Class:MailInboxStandard/Attribute:policy_unknown_caller_behavior' => 'Obnašanje ob kršitvi',
	'Class:MailInboxStandard/Attribute:policy_unknown_caller_behavior/Value:fallback_create_person' => 'Nadomestna rešitev: ustvari osebo',
	'Class:MailInboxStandard/Attribute:policy_unknown_caller_behavior/Value:delete' => 'Izbriši sporočilo iz poštnega predala',
	'Class:MailInboxStandard/Attribute:policy_unknown_caller_behavior/Value:mark_as_undesired' =>  'Označi kot nezaželeno / Začasno obdrži e-poštno sporočilo',
	'Class:MailInboxStandard/Attribute:policy_unknown_caller_default_values' => 'Privzete vrednosti za novo osebo (ena na vrstico, primer: org_id:1)',
	
	// Policy: other recipients
	'Class:MailInboxStandard/Attribute:policy_other_recipients_behavior' => 'Obnašanje ob kršitvi',
	'Class:MailInboxStandard/Attribute:policy_other_recipients_behavior/Value:fallback_add_existing_other_contacts' => 'Nadomestna rešitev: poveži samo obstoječe stike',
	'Class:MailInboxStandard/Attribute:policy_other_recipients_behavior/Value:fallback_add_other_contacts' => 'Nadomestna rešitev: vedno poveži stik, po potrebi ustvari stik',
	'Class:MailInboxStandard/Attribute:policy_other_recipients_behavior/Value:fallback_ignore_other_contacts' => 'Nadomestna rešitev: prezri vse druge stike',
	'Class:MailInboxStandard/Attribute:policy_other_recipients_behavior/Value:delete' => 'Izbriši sporočilo iz poštnega predala',
	'Class:MailInboxStandard/Attribute:policy_other_recipients_behavior/Value:do_nothing' => 'Ne naredi ničesar',
	'Class:MailInboxStandard/Attribute:policy_other_recipients_behavior/Value:inactive' => 'Neaktivno',
	'Class:MailInboxStandard/Attribute:policy_other_recipients_behavior/Value:mark_as_undesired' => 'Označi kot nezaželeno / Začasno obdrži e-poštno sporočilo',
	'Class:MailInboxStandard/Attribute:policy_other_recipients_default_values' => 'Privzete vrednosti za novo osebo (ena na vrstico, primer: org_id:1)',
	
	// Policy: closed ticket
	'Class:MailInboxStandard/Attribute:policy_ticket_closed_behavior' => 'Obnašanje ob kršitvi',
	'Class:MailInboxStandard/Attribute:policy_ticket_closed_behavior+' => 'Namig: zaprtih zahtevkov privzeto ni mogoče znova odpreti. To zahteva spremembe podatkovnega modela.',
	'Class:MailInboxStandard/Attribute:policy_ticket_closed_behavior/Value:fallback_reopen' => 'Nadomestna rešitev: ponovno odpri zahtevek',
	'Class:MailInboxStandard/Attribute:policy_ticket_closed_behavior/Value:delete' => 'Izbriši sporočilo iz poštnega predala',
	'Class:MailInboxStandard/Attribute:policy_ticket_closed_behavior/Value:do_nothing' => 'Ne naredi ničesar',
	'Class:MailInboxStandard/Attribute:policy_ticket_closed_behavior/Value:inactive' => 'Neaktivno',
	'Class:MailInboxStandard/Attribute:policy_ticket_closed_behavior/Value:mark_as_undesired' => 'Označi kot nezaželeno / Začasno obdrži e-poštno sporočilo',
	
	// Policy: resolved ticket
	'Class:MailInboxStandard/Attribute:policy_ticket_resolved_behavior' => 'Obnašanje ob kršitvi',
	'Class:MailInboxStandard/Attribute:policy_ticket_resolved_behavior/Value:fallback_reopen' => 'Nadomestna rešitev: ponovno odpri zahtevek',
	'Class:MailInboxStandard/Attribute:policy_ticket_resolved_behavior/Value:delete' => 'Izbriši sporočilo iz poštnega predala',
	'Class:MailInboxStandard/Attribute:policy_ticket_resolved_behavior/Value:do_nothing' => 'Ne naredi ničesar',
	'Class:MailInboxStandard/Attribute:policy_ticket_resolved_behavior/Value:inactive' => 'Neaktivno',
	'Class:MailInboxStandard/Attribute:policy_ticket_resolved_behavior/Value:mark_as_undesired' => 'Označi kot nezaželeno / Začasno obdrži e-poštno sporočilo',
	 
	// Policy: unknown ticket
	'Class:MailInboxStandard/Attribute:policy_ticket_unknown_behavior' => 'Obnašanje ob kršitvi', 
	'Class:MailInboxStandard/Attribute:policy_ticket_unknown_behavior/Value:delete' => 'Izbriši sporočilo iz poštnega predala',
	'Class:MailInboxStandard/Attribute:policy_ticket_unknown_behavior/Value:do_nothing' => 'Ne naredi ničesar',
	'Class:MailInboxStandard/Attribute:policy_ticket_unknown_behavior/Value:inactive' => 'Neaktivno',
	'Class:MailInboxStandard/Attribute:policy_ticket_unknown_behavior/Value:mark_as_undesired' => 'Označi kot nezaželeno / Začasno obdrži e-poštno sporočilo',
	
	// Policy: undesired title patterns
	'Class:MailInboxStandard/Attribute:policy_undesired_pattern_behavior' => 'Obnašanje ob kršitvi', 
	'Class:MailInboxStandard/Attribute:policy_undesired_pattern_behavior/Value:delete' => 'Izbriši sporočilo iz poštnega predala',
	'Class:MailInboxStandard/Attribute:policy_undesired_pattern_behavior/Value:do_nothing' => 'Ne naredi ničesar',
	'Class:MailInboxStandard/Attribute:policy_undesired_pattern_behavior/Value:inactive' => 'Neaktivno',
	'Class:MailInboxStandard/Attribute:policy_undesired_pattern_behavior/Value:mark_as_undesired' => 'Označi kot nezaželeno / Začasno obdrži e-poštno sporočilo',
	'Class:MailInboxStandard/Attribute:policy_undesired_pattern_patterns' => 'Nezaželeni vzorci v zadevi (regularni izrazi, eden na vrstico)', 
	
	
	// Policy: remove parts of title
	'Class:MailInboxStandard/Attribute:policy_remove_pattern_behavior' => 'Odstrani vzorce iz zadeve', 
	'Class:MailInboxStandard/Attribute:policy_remove_pattern_behavior/Value:do_nothing' => 'Ne naredi ničesar',
	'Class:MailInboxStandard/Attribute:policy_remove_pattern_behavior/Value:inactive' => 'Neaktivno',
	'Class:MailInboxStandard/Attribute:policy_remove_pattern_behavior/Value:fallback_remove' => 'Odstrani dele zadeve',
	'Class:MailInboxStandard/Attribute:policy_remove_pattern_patterns' => 'Vzorci za odstranitev iz zadeve (regularni izrazi, eden na vrstico)', 
	
	// Policy: Caller must be same as original ticket caller
	'Class:MailInboxStandard/Attribute:policy_other_email_caller_than_ticket_caller_behavior' => 'Obnašanje ob kršitvi',
	'Class:MailInboxStandard/Attribute:policy_other_email_caller_than_ticket_caller_behavior/Value:delete' => 'Izbriši sporočilo iz poštnega predala',
	'Class:MailInboxStandard/Attribute:policy_other_email_caller_than_ticket_caller_behavior/Value:do_nothing' => 'Ne naredi ničesar',
	'Class:MailInboxStandard/Attribute:policy_other_email_caller_than_ticket_caller_behavior/Value:inactive' => 'Neaktivno',
	'Class:MailInboxStandard/Attribute:policy_other_email_caller_than_ticket_caller_behavior/Value:mark_as_undesired' => 'Označi kot nezaželeno / Začasno obdrži e-poštno sporočilo',
	
	// Policy: Auto reply
	'Class:MailInboxStandard/Attribute:policy_autoreply_behavior' => 'Obnašanje ob kršitvi',
	'Class:MailInboxStandard/Attribute:policy_autoreply_behavior/Value:delete' => 'Izbriši sporočilo iz poštnega predala',
	'Class:MailInboxStandard/Attribute:policy_autoreply_behavior/Value:do_nothing' => 'Ne naredi ničesar',
	'Class:MailInboxStandard/Attribute:policy_autoreply_behavior/Value:inactive' => 'Neaktivno',
	'Class:MailInboxStandard/Attribute:policy_autoreply_behavior/Value:mark_as_undesired' => 'Označi kot nezaželeno / Začasno obdrži e-poštno sporočilo',
	
	// Policy: Non Delivery Report
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_behavior' => 'Obnašanje ob kršitvi',
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_behavior/Value:delete' => 'Izbriši sporočilo iz poštnega predala',
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_behavior/Value:do_nothing' => 'Ne naredi ničesar',
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_behavior/Value:inactive' => 'Neaktivno',
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_behavior/Value:mark_as_undesired' => 'Označi kot nezaželeno',
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_mark_caller_as_inactive' => 'Označi klicatelja kot neaktivnega',
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_mark_caller_as_inactive+' => 'Klicatelj bo označen kot neaktiven, če se zdi nedostava e-pošte trajna in obstaja velika verjetnost, da prejemnik na tem e-poštnem naslovu ni več dosegljiv.',
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_mark_caller_as_inactive/Value:yes' => 'Da',
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_mark_caller_as_inactive/Value:no' => 'Ne',

	// Step: Update caller attributes
	'Class:MailInboxStandard/Attribute:step_update_caller_attributes' => 'Posodobi atribute klicatelja (eden na vrstico, primer: status:active)',
	'Class:MailInboxStandard/Attribute:step_update_caller_attributes+' => 'Uporabi se za zapis osebe klicatelja, kadar je uspešno obdelano e-poštno sporočilo povezano z obstoječim stikom. Pustite prazno, če ne želite posodabljati ničesar. V vrednostih lahko uporabite označbe mesta pošte (npr. $mail->caller_email$).',

	// Policy: Sender Email Address
	'Class:MailInboxStandard/Attribute:policy_sender_email_address_behavior' => 'Obnašanje ob kršitvi',
	'Class:MailInboxStandard/Attribute:policy_sender_email_address_behavior/Value:delete' => 'Izbriši sporočilo iz poštnega predala',
	'Class:MailInboxStandard/Attribute:policy_sender_email_address_behavior/Value:do_nothing' => 'Ne naredi ničesar',
	'Class:MailInboxStandard/Attribute:policy_sender_email_address_behavior/Value:inactive' => 'Neaktivno',
	'Class:MailInboxStandard/Attribute:policy_sender_email_address_behavior/Value:mark_as_undesired' => 'Označi kot nezaželeno',
	'Class:MailInboxStandard/Attribute:policy_sender_email_address_patterns' => 'Vzorci',
	'Class:MailInboxStandard/Attribute:policy_sender_email_address_patterns+' => 'Vsako e-poštno sporočilo, pri katerem se naslov pošiljatelja ujema z enim od določenih regularnih izrazov (eden na vrstico), bo štelo za kršitev.',

	
	
	// Headers
	'MailInbox:Server' => 'Konfiguracija poštnega predala',
	'MailInbox:Server+' => 'Povezava s poštnim strežnikom. Povezava je privzeto šifrirana, potrdilo strežnika pa se preverja. Preverjanje izklopite samo za strežnik z nezaupanja vrednim potrdilom: poverilnice in vsebina pošte so potem izpostavljene napadom človeka v sredini.',
	'MailInbox:Behavior' => 'Obnašanje pri dohodni e-pošti',
	'MailInbox:Errors' => 'E-pošta z napakami',
	'MailInbox:Settings' => 'Nastavitve',

	// Validation messages
	'MailInbox:Error:TargetFolderRequired' => 'Za aktiven poštni predal je treba določiti ciljno mapo.',
	'MailInbox:Error:CaseLogAttCodeRequired' => 'Koda atributa dnevnika primera mora biti veljaven atribut ciljnega razreda \'%1$s\'.',
	'MailInbox:Error:DescriptionOrCaseLogAttCodeRequired' => 'Koda atributa opisa ali koda atributa dnevnika primera mora biti veljaven atribut ciljnega razreda \'%1$s\'.',
	'MailInbox:Error:DescriptionAttCodeMustHaveMaxSize' => 'Atribut opisa \'%1$s\' ciljnega razreda \'%2$s\' nima največje velikosti in ga ni mogoče uporabiti za shranjevanje začetnega opisa zahtevka.',

	// Steps
	'MailInbox:StepAttachmentCriteria' => 'Vdelane slike v e-pošti',
	'MailInbox:StepAttachmentCriteria+' => 'Pravila za slike v dohodni e-pošti: premajhne slike (na primer logotipi v podpisu) se prezrejo; prevelike slike se pomanjšajo, če je na voljo php-gd.',
	'MailInbox:PolicySenderAuthentication' => 'Overjanje pošiljatelja (SPF/DKIM/DMARC)',
	'MailInbox:PolicySenderAuthentication+' => 'Ne zaupa pošiljateljem na podlagi rezultatov SPF, DKIM in DMARC, ki jih sporoči sprejemni poštni strežnik. Deluje samo, če ta strežnik doda glavo Authentication-Results.',
	'MailInbox:PolicyMailSize' => 'Velikost pošte',
	'MailInbox:PolicyMailSize+' => 'Obravnava e-poštna sporočila (vključno s priponkami), ki so večja od največje velikosti.',
	'MailInbox:PolicyAttachmentMaxSize' => 'Priloga - največja velikost',
	'MailInbox:PolicyAttachmentMaxSize+' => 'Obravnava e-pošto s prilogo, ki je večja od največje velikosti.',
	'MailInbox:PolicyAttachmentForbiddenMimeType' => 'Priponka - prepovedana vrsta MIME',
	'MailInbox:PolicyAttachmentForbiddenMimeType+' => 'Obravnava e-poštna sporočila s priponko prepovedane vrste MIME, na podlagi deklarirane vrste in zaznane vsebine.',
	'MailInbox:PolicyAttachmentIgnoredMimeType' => 'Priponka - prezrta vrsta MIME',
	'MailInbox:PolicyAttachmentIgnoredMimeType+' => 'Priponke teh vrst MIME so preskočene. E-poštno sporočilo samo se še vedno obdela.',
	'MailInbox:PolicyUndesiredPattern' => 'Nezaželeni vzorci v naslovu',
	'MailInbox:PolicyUndesiredPattern+' => 'E-poštna sporočila z zadevo, ki se ujema z enim od regularnih izrazov, veljajo za nezaželena.',
	'MailInbox:PolicyRemovePattern' => 'Odstrani nezaželene vzorce iz naslova',
	'MailInbox:PolicyRemovePattern+' => 'Odstrani dele zadeve, ki se ujemajo s temi regularnimi izrazi, da ne končajo v naslovu zahtevka.',
	'MailInbox:PolicyIgnorePattern' => 'Prezri nezaželene vzorce v naslovu',
	'MailInbox:PolicyIgnorePattern+' => 'Deli zadeve, ki se ujemajo s temi regularnimi izrazi, so pri iskanju sklica zahtevka prezrti, na primer kadar druga služba za pomoč uporablja podoben sklic.',
	'MailInbox:PolicyResolvedTicket' => 'Rešeni zahtevki',
	'MailInbox:PolicyResolvedTicket+' => 'Obravnava odgovore na rešen zahtevek: uporabi obnašanje ali ponovno odpri zahtevek.',
	'MailInbox:PolicyClosedTicket' => 'Zaprti zahtevki',
	'MailInbox:PolicyClosedTicket+' => 'Obravnava odgovore na zaprt zahtevek. Zaprtih zahtevkov privzeto ni mogoče znova odpreti; to zahteva spremembe podatkovnega modela.',
	'MailInbox:PolicyUnknownTicket' => 'Neznani zahtevki',
	'MailInbox:PolicyUnknownTicket+' => 'Obravnava e-poštna sporočila s sklicem zahtevka v zadevi, ki ne ustreza nobenemu obstoječemu zahtevku.',
	'MailInbox:PolicyNoSubject' => 'Brez zadeve',
	'MailInbox:PolicyNoSubject+' => 'Obravnava e-poštna sporočila brez zadeve: uporabi obnašanje ali uporabi privzeto zadevo.',
	'MailInbox:PolicyUnknownCaller' => 'Neznan klicatelj',
	'MailInbox:PolicyUnknownCaller+' => 'Obravnava e-poštna sporočila pošiljatelja, ki ni znana oseba: uporabi obnašanje ali ustvari osebo s privzetimi vrednostmi.',
	'MailInbox:PolicyOtherRecipients' => 'Drugi prejemniki v polju Za: ali Kp:',
	'MailInbox:PolicyOtherRecipients+' => 'Obravnava e-poštna sporočila z drugimi prejemniki kot ta predal v poljih Za: ali Kp:. Lahko se prezrejo ali povežejo z zahtevkom (samo obstoječi stiki ali ustvarjeni po potrebi).',
	'MailInbox:PolicyOtherEmailCallerThanTicketCaller' => 'Omeji sprejete e-poštne odgovore na e-poštni naslov prvotnega klicatelja zahtevka',
	'MailInbox:PolicyOtherEmailCallerThanTicketCaller+' => 'Sprejema odgovore na zahtevek samo od prvotnega klicatelja. Odgovori drugih pošiljateljev se obravnavajo glede na nastavljeno obnašanje, kar pomaga proti ponarejenim odgovorom.',
	'MailInbox:PolicyAutoReply' => 'Samodejni odgovor',
	'MailInbox:PolicyAutoReply+' => 'Obravnava samodejno ustvarjena e-poštna sporočila, kot so odgovori o odsotnosti, da se izognete poštnim zankam z drugimi sistemi.',
	'MailInbox:PolicyNonDeliveryReport' => 'Poročila o nedostavi',
	'MailInbox:PolicyNonDeliveryReport+' => 'Obravnava poročila o nedostavi (zavrnjena sporočila). Klicatelj je lahko označen kot neaktiven, če se zdi napaka trajna.',
	'MailInbox:StepUpdateCallerAttributes' => 'Posodobi atribute klicatelja',
	'MailInbox:StepUpdateCallerAttributes+' => 'Posodobi atribute osebe klicatelja, kadar je e-poštno sporočilo povezano z obstoječim stikom.',
	'MailInbox:PolicySenderEmailAddress' => 'Blokiraj pošiljatelje z vzorci e-poštnega naslova',
	'MailInbox:PolicySenderEmailAddress+' => 'Obravnava e-poštna sporočila, pri katerih se e-poštni naslov pošiljatelja ujema z enim od regularnih izrazov.',

	// Validation messages
	'MailInbox:Error:NotifyErrorsToMustTargetContact' => 'Poizvedba za izbiro %1$s mora ciljati na razred \'Contact\' (ali podrazred, kot sta \'Person\' ali \'Team\'), ne na \'%2$s\'.',
	'Class:TriggerOnMailUpdate/Error:InvalidFilterArgument' => '%1$s: nepodprt argument poizvedbe \':%2$s\'. Na voljo: :this->(atribut ciljnega razreda), :sender->(atribut razreda Person), :mail->(eden od: %3$s), %4$s.',

	'Menu:MailInboxes' => 'Dohodni e-poštni predali',
	'Menu:MailInboxes+' => 'Konfiguracija predalov, ki se pregledujejo za dohodno e-pošto',
	 
	'MailInboxStandard:DebugTrace' => 'Sled razhroščevanja',
	'MailInboxStandard:DebugTraceNotActive' => 'Aktivirajte sled razhroščevanja v tem predalu, da vidite podroben dnevnik dogajanja.',
	'MailInboxStandard:DebugTraceAccessDenied' => 'Nimate dovoljenja za ogled sledi razhroščevanja tega predala.',
	
	'MailPolicy:CreateOrUpdateTicket:NoDescriptionProvided' => 'Opis ni podan',
	
	// OAuth2
	'UI:OAuthEmailSynchro:Wizard:ResultConf:Panel:Title' => 'Ustvari poštni predal',
	'UI:OAuthEmailSynchro:Wizard:ResultConf:Panel:Description' => 'Ustvari nov poštni predal za prenos e-pošte od oddaljenega ponudnika pošte s to povezavo OAuth kot načinom overjanja',
	'UI:OAuthEmailSynchro:Wizard:ResultConf:Panel:CreateNewMailbox' => 'Ustvari nov poštni predal',
	'UI:OAuthEmailSynchro:Error:UnknownVendor' => 'Ponudnik OAuth %1$s ne obstaja',
	
	// lnkEmailUidToTicket
	'Class:lnkEmailUidToTicket' => 'Povezava UID e-pošte / zahtevek',
	'Class:lnkEmailUidToTicket/Attribute:message_uid' => 'UID sporočila',
	'Class:lnkEmailUidToTicket/Attribute:ticket_id' => 'ID zahtevka',
	'Class:lnkEmailUidToTicket/Attribute:mailbox_id' => 'ID poštnega predala',
	'Class:lnkEmailUidToTicket/UniquenessRule:unique_message_uid_and_mailbox_id_and_ticket_id' => 'Kombinacija ID-ja poštnega predala, UID-ja sporočila in ID-ja zahtevka mora biti edinstvena.',
	
	
));
