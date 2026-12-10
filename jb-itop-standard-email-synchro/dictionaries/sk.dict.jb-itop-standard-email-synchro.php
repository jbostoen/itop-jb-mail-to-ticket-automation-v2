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

Dict::Add('SK SK', 'Slovak', 'Slovenčina', array(

	// Dictionary entries go here
	'Class:MailInboxStandard' => 'IMAP poštová schránka',
	'Class:MailInboxStandard+' => 'Zdroj prichádzajúcich e-mailov',
	'Class:MailInboxStandard/Attribute:behavior' => 'Správanie pri spracovaní e-mailu',
	'Class:MailInboxStandard/Attribute:behavior/Value:create_only' => 'Vytvárať nové tikety',
	'Class:MailInboxStandard/Attribute:behavior/Value:update_only' => 'Aktualizovať existujúce tikety',
	'Class:MailInboxStandard/Attribute:behavior/Value:both' => 'Vytvárať alebo aktualizovať tikety',

	'Class:MailInboxStandard/Attribute:email_storage' => 'Po spracovaní e-mailu',
	'Class:MailInboxStandard/Attribute:email_storage+' => 'Akcia, ktorá sa vykoná po spracovaní e-mailu. Pre najlepší výkon: ak je požadovaná archivácia, odporúča sa presunúť úspešne spracované e-maily do iného priečinka.',
	'Class:MailInboxStandard/Attribute:email_storage/Value:keep' => 'Ponechať v rovnakom priečinku',
	'Class:MailInboxStandard/Attribute:email_storage/Value:delete' => 'Okamžite odstrániť',
	'Class:MailInboxStandard/Attribute:email_storage/Value:move' => 'Presunúť do iného priečinka',

	'Class:MailInboxStandard/Attribute:target_class' => 'Trieda tiketu',
	'Class:MailInboxStandard/Attribute:target_class/Value:Incident' => 'Incident',
	'Class:MailInboxStandard/Attribute:target_class/Value:UserRequest' => 'Požiadavka používateľa',
	'Class:MailInboxStandard/Attribute:target_class/Value:Change' => 'Zmena',
	'Class:MailInboxStandard/Attribute:target_class/Value:Change+' => '',
	'Class:MailInboxStandard/Attribute:target_class/Value:RoutineChange' => 'Rutinná zmena',
	'Class:MailInboxStandard/Attribute:target_class/Value:RoutineChange+' => '',
	'Class:MailInboxStandard/Attribute:target_class/Value:NormalChange' => 'Normálna zmena',
	'Class:MailInboxStandard/Attribute:target_class/Value:NormalChange+' => '',
	'Class:MailInboxStandard/Attribute:target_class/Value:EmergencyChange' => 'Núdzová zmena',
	'Class:MailInboxStandard/Attribute:target_class/Value:EmergencyChange+' => '',
	'Class:MailInboxStandard/Attribute:target_class/Value:Problem' => 'Problém',
	'Class:MailInboxStandard/Attribute:target_class/Value:Problem+' => '',
	'Class:MailInboxStandard/Attribute:debug_trace' => 'Ladiaca stopa',
	'Class:MailInboxStandard/Attribute:debug_trace+' => '',
	'Class:MailInboxStandard/Attribute:target_folder' => 'Cieľový priečinok',
	'Class:MailInboxStandard/Attribute:target_folder+' => 'E-mail sa po spracovaní presunie (protokol IMAP) do tohto cieľového priečinka. Nezabudnite nastaviť možnosť „Po spracovaní e-mailu“ na „Presunúť do iného priečinka“.',

	'Class:MailInboxStandard/Attribute:attcode_description' => 'Atribút popisu',
	'Class:MailInboxStandard/Attribute:attcode_description+' => 'Kód atribútu cieľovej triedy, ktorý má dostať počiatočný popis tiketu. Ak zostane prázdny, použije sa „description“.',
	'Class:MailInboxStandard/Attribute:attcode_caselog' => 'Atribút záznamu prípadu',
	'Class:MailInboxStandard/Attribute:attcode_caselog+' => 'Kód atribútu cieľovej triedy (záznam prípadu), ktorý má dostávať nové záznamy pri vytvorení a/alebo aktualizácii tiketu. Ak zostane prázdny alebo neplatný, použije sa „public_log“.',
	'Class:MailInboxStandard/Attribute:caselog_entry_on_create' => 'Pridať záznam prípadu pri vytvorení',
	'Class:MailInboxStandard/Attribute:caselog_entry_on_create+' => 'Určuje, či sa pri vytvorení tiketu má popri popise pridať aj počiatočný záznam prípadu (pozri „Atribút záznamu prípadu“).',

	'Class:MailInboxStandard/Attribute:ticket_default_values' => 'Predvolené hodnoty pre nový tiket',
	'Class:MailInboxStandard/Attribute:ticket_default_title' => 'Predvolený názov (ak je predmet prázdny)',
	'Class:MailInboxStandard/Attribute:title_pattern+' => 'Vzor, ktorý sa má hľadať v predmete',
	'Class:MailInboxStandard/Attribute:title_pattern' => 'Vzor názvu',
	'Class:MailInboxStandard/Attribute:title_pattern?' => 'Použite syntax PCRE vrátane začiatočného a koncového ohraničovača na určenie toho, ako vyzerá referencia tiketu (vzor), aby bolo možné e-maily prepojiť s tiketmi.',
	'MailInbox:TitlePatternWarning' => 'Spoliehajte sa iba na vzor, ktorý zodpovedá náhodnému, neuhádnuteľnému identifikátoru: každý, kto môže poslať e-mail do tejto schránky a uhádne zodpovedajúcu referenciu, môže do tohto tiketu pridať správu. Sekvenčná referencia, ako napríklad R-123456, je predvídateľná.',

	'Class:MailInboxStandard/Attribute:title_pattern_ignore_patterns' => 'Ignorovať vzory v predmete (regulárne výrazy, jeden na riadok)', 
	
	'Class:MailInboxStandard/Attribute:stimuli' => 'Stimuly na použitie pri aktualizácii',
	'Class:MailInboxStandard/Attribute:stimuli+' => 'Použiť stimul, keď je tiket v danom stave',
	'Class:MailInboxStandard/Attribute:stimuli?' => 'Zoznam state_code:stimulus_code (jeden na riadok) určujúci stimul, ktorý sa má použiť (iba po aktualizácii existujúceho tiketu) pre daný stav tiketu. Je to užitočné napríklad na automatické opätovné pridelenie tiketu v stave „čaká“. Použite formát <state_code>:<stimulus_code>',
	'Class:MailInboxStandard/Attribute:ticket_update_values' => 'Hodnoty pre aktualizovaný tiket',
	'Class:MailInboxStandard/Attribute:ticket_update_values+' => 'Hodnoty použité na existujúci tiket, keď je aktualizovaný prichádzajúcim e-mailom (jedna dvojica attcode:value na riadok). Môžu sa použiť zástupné symboly, napríklad $mail->subject$, $sender->name$, $this->ref$ a $current_datetime$.',
	'Class:MailInboxStandard/Attribute:stimuli_on_create' => 'Stimuly na použitie pri vytvorení',
	'Class:MailInboxStandard/Attribute:stimuli_on_create+' => 'Použiť stimul hneď po vytvorení tiketu, keď je v danom stave',
	'Class:MailInboxStandard/Attribute:stimuli_on_create?' => 'Zoznam state_code:stimulus_code (jeden na riadok) určujúci stimul, ktorý sa má použiť (iba po vytvorení nového tiketu) pre daný stav tiketu. Je to užitočné napríklad na automatické pridelenie nového tiketu. Použite formát <state_code>:<stimulus_code>',
	'MailInbox:Error:StimuliInvalidLine' => '%1$s: riadok "%2$s" je neplatný. Použite formát <kód_stavu>:<kód_podnetu>.',
	'MailInbox:Error:StimuliUnknownState' => '%1$s: "%2$s" nie je stav cieľovej triedy "%3$s". Platné stavy: %4$s.',
	'MailInbox:Error:StimuliUnknownStimulus' => '%1$s: "%2$s" nie je podnet cieľovej triedy "%3$s". Platné podnety: %4$s.',
	'MailInbox:Error:StimuliNoTransition' => '%1$s: podnet "%2$s" sa nedá použiť v stave "%3$s" cieľovej triedy "%4$s".',
	'MailInbox:Error:StimuliDuplicateState' => '%1$s: stav "%2$s" je nakonfigurovaný viac ako raz.',


	'Class:MailInboxStandard/Attribute:trace' => 'Ladiaca stopa',
	'Class:MailInboxStandard/Attribute:trace/Value:yes' => 'Áno',
	'Class:MailInboxStandard/Attribute:trace/Value:no' => 'Nie',
	  
	   
	'Class:MailInboxStandard/Attribute:debug_log' => 'Ladiaci protokol',
	
	'Class:MailInboxStandard/Attribute:error_behavior' => 'Správanie pri chybe počas spracovania',
	'Class:MailInboxStandard/Attribute:error_behavior/Value:delete' => 'Odstrániť správu zo schránky',
	'Class:MailInboxStandard/Attribute:error_behavior/Value:mark_as_error' => 'Označiť ako chybu', 
	'Class:MailInboxStandard/Attribute:notify_errors_to' => 'Kontakty na upozornenie pri chybe',
	'Class:MailInboxStandard/Attribute:notify_errors_to+' => 'Dotaz OQL vracajúci osoby (napr. "SELECT Person WHERE email = \'admin@example.com\'"), ktorým sa budú preposielať e-maily s chybou.',
	'Class:MailInboxStandard/Attribute:notify_from' => 'Adresa odosielateľa e-mailu',
	
	'Class:MailInboxStandard/Attribute:mail_aliases' => 'Aliasy pošty',
	'Class:MailInboxStandard/Attribute:mail_aliases+' => 'Aliasy pošty: jeden na riadok. Povolené sú regulárne výrazy.',

	'Class:MailInboxStandard/Attribute:authentication_results_authserv_id' => 'Dôveryhodné ID servera Authentication-Results',
	'Class:MailInboxStandard/Attribute:authentication_results_authserv_id+' => 'Názov hostiteľa (authserv-id) poštového servera, ktorý skutočne overuje prichádzajúcu poštu pre túto schránku (napr. "mx.google.com"). Keď je nastavený, kontroly SPF/DKIM (používané na dôveru adrese volajúceho) zohľadňujú iba hlavičku „Authentication-Results“ pridanú týmto serverom a ignorujú každý iný výskyt, ktorý by inak mohol odosielateľ sfalšovať. Ak ho ponecháte prázdny, dôveruje sa prvému nájdenému výskytu (predchádzajúce správanie).',

	'Class:MailInboxStandard/Attribute:oauth_provider' => 'Poskytovateľ OAuth',
	'Class:MailInboxStandard/Attribute:oauth_provider+' => '',
	'Class:MailInboxStandard/Attribute:oauth_client_id' => 'Klient OAuth',
	'Class:MailInboxStandard/Attribute:oauth_client_id+' => '',
	
	// Policy: Attachments - Criteria
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_image_min_width' => 'Min. šírka (px)',
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_image_min_width+' => 'Minimálna šírka obrázka (px). Musí byť aspoň 1. Príliš malé obrázky sa nespracujú.',
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_image_max_width' => 'Max. šírka (px)',
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_image_max_width+' => 'Maximálna šírka obrázka (px). Nastavte 0 na akceptovanie ľubovoľnej šírky. Ak je nainštalované rozšírenie php-gd, väčšie obrázky sa zmenšia. V opačnom prípade sa nespracujú.',
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_image_min_height' => 'Min. výška (px)',
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_image_min_height+' => 'Minimálna výška (px). Musí byť aspoň 1.',
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_image_max_height' => 'Max. výška (px)',
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_image_max_height+' => 'Maximálna výška (px). Nastavte 0 na akceptovanie ľubovoľnej výšky. Ak je nainštalované rozšírenie php-gd, väčšie obrázky sa zmenšia. V opačnom prípade sa nespracujú.',

	'Class:MailInboxStandard/Attribute:step_attachment_criteria_exclude_mimetypes' => 'Vylúčiť typy MIME',
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_exclude_mimetypes+' => 'Prílohy týchto typov MIME sa nespracujú. Uveďte jeden na riadok.',
	
	// Sender authentication (SPF/DKIM/DMARC)
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_failures' => 'Výsledky overenia považované za zlyhanie',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_failures+' => 'Výsledky nahlásené prijímajúcim poštovým serverom (Authentication-Results), pri ktorých odosielateľ nie je dôveryhodný. Keď sa zistí ktorýkoľvek z nich, použije sa nakonfigurované správanie a žiadny nasledujúci krok nedôveruje adrese odosielateľa (napr. pri priraďovaní volajúceho). Platí iba vtedy, keď táto politika nie je neaktívna.',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_failures/Value:spf_fail' => 'SPF: zlyhanie',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_failures/Value:spf_softfail' => 'SPF: čiastočné zlyhanie',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_failures/Value:dkim_fail' => 'DKIM: zlyhanie',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_failures/Value:dkim_softfail' => 'DKIM: čiastočné zlyhanie',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_failures/Value:dkim_permerror' => 'DKIM: trvalá chyba',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_failures/Value:dmarc_fail' => 'DMARC: zlyhanie',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_behavior' => 'Správanie pri porušení',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_behavior/Value:delete' => 'Odstrániť správu zo schránky',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_behavior/Value:do_nothing' => 'Nerobiť nič',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_behavior/Value:inactive' => 'Neaktívne',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_behavior/Value:mark_as_undesired' => 'Označiť ako nežiaduce / Dočasne ponechať e-mail',

	// Policy: mail size too large
	'Class:MailInboxStandard/Attribute:policy_mail_size_too_big_behavior' => 'Správanie pri porušení',
	'Class:MailInboxStandard/Attribute:policy_mail_size_too_big_behavior/Value:delete' => 'Odstrániť správu zo schránky',
	'Class:MailInboxStandard/Attribute:policy_mail_size_too_big_behavior/Value:do_nothing' => 'Nerobiť nič',
	'Class:MailInboxStandard/Attribute:policy_mail_size_too_big_behavior/Value:inactive' => 'Neaktívne',
	'Class:MailInboxStandard/Attribute:policy_mail_size_too_big_behavior/Value:mark_as_undesired' => 'Označiť ako nežiaduce / Dočasne ponechať e-mail',
	'Class:MailInboxStandard/Attribute:policy_mail_size_too_big_max_size_MB' => 'Max. veľkosť (MB)',
	'Error:MailInboxStandard/Attribute:policy_mail_size_too_big_max_size_MB+' => 'Maximálna veľkosť e-mailu vrátane príloh. Väčšie e-maily sa nespracujú. Nastavte 0 na vypnutie.',
	'Class:MailInboxStandard/Attribute:policy_attachment_max_size_behavior' => 'Správanie pri porušení',
	'Class:MailInboxStandard/Attribute:policy_attachment_max_size_behavior/Value:delete' => 'Odstrániť správu zo schránky',
	'Class:MailInboxStandard/Attribute:policy_attachment_max_size_behavior/Value:do_nothing' => 'Nerobiť nič',
	'Class:MailInboxStandard/Attribute:policy_attachment_max_size_behavior/Value:fallback_ignore_large_attachments' => 'Záložné riešenie: ignorovať veľké prílohy',
	'Class:MailInboxStandard/Attribute:policy_attachment_max_size_behavior/Value:inactive' => 'Neaktívne',
	'Class:MailInboxStandard/Attribute:policy_attachment_max_size_behavior/Value:mark_as_undesired' => 'Označiť ako nežiaduce / Dočasne ponechať e-mail',
	'Class:MailInboxStandard/Attribute:policy_attachment_max_size_max_size_MB' => 'Max. veľkosť prílohy (MB)',
	'Class:MailInboxStandard/Attribute:policy_attachment_max_size_max_size_MB+' => 'Maximálna veľkosť každej jednotlivej prílohy. Väčšie prílohy sa spracujú podľa zvoleného správania. Nastavením na 0 sa funkcia vypne.',
	
	// Policy: attachment - forbidden MIME type
	'Class:MailInboxStandard/Attribute:policy_attachment_forbidden_mimetype_behavior' => 'Správanie pri porušení',
	'Class:MailInboxStandard/Attribute:policy_attachment_forbidden_mimetype_behavior/Value:fallback_ignore_forbidden_attachments' => 'Náhradné riešenie: ignorovať zakázané prílohy',
	'Class:MailInboxStandard/Attribute:policy_attachment_forbidden_mimetype_behavior/Value:delete' => 'Odstrániť správu zo schránky',
	'Class:MailInboxStandard/Attribute:policy_attachment_forbidden_mimetype_behavior/Value:do_nothing' => 'Nerobiť nič',
	'Class:MailInboxStandard/Attribute:policy_attachment_forbidden_mimetype_behavior/Value:inactive' => 'Neaktívne',
	'Class:MailInboxStandard/Attribute:policy_attachment_forbidden_mimetype_behavior/Value:mark_as_undesired' => 'Označiť ako nežiaduce / Dočasne ponechať e-mail',
	'Class:MailInboxStandard/Attribute:policy_attachment_forbidden_mimetype_mimetypes' => 'Typy MIME (jeden na riadok)',
	
	// Policy: no subject
	'Class:MailInboxStandard/Attribute:policy_no_subject_behavior' => 'Správanie pri porušení',
	'Class:MailInboxStandard/Attribute:policy_no_subject_behavior/Value:fallback_default_subject' => 'Náhradné riešenie: použiť predvolený predmet',
	'Class:MailInboxStandard/Attribute:policy_no_subject_behavior/Value:delete' => 'Odstrániť správu zo schránky',
	'Class:MailInboxStandard/Attribute:policy_no_subject_behavior/Value:do_nothing' => 'Nerobiť nič',
	'Class:MailInboxStandard/Attribute:policy_no_subject_behavior/Value:inactive' => 'Neaktívne',
	'Class:MailInboxStandard/Attribute:policy_no_subject_behavior/Value:mark_as_undesired' => 'Označiť ako nežiaduce / Dočasne ponechať e-mail',
	'Class:MailInboxStandard/Attribute:policy_no_subject_default_value' => 'Predvolený predmet',
	
	// Policy: unknown caller
	'Class:MailInboxStandard/Attribute:policy_unknown_caller_behavior' => 'Správanie pri porušení',
	'Class:MailInboxStandard/Attribute:policy_unknown_caller_behavior/Value:fallback_create_person' => 'Náhradné riešenie: vytvoriť osobu',
	'Class:MailInboxStandard/Attribute:policy_unknown_caller_behavior/Value:delete' => 'Odstrániť správu zo schránky',
	'Class:MailInboxStandard/Attribute:policy_unknown_caller_behavior/Value:mark_as_undesired' =>  'Označiť ako nežiaduce / Dočasne ponechať e-mail',
	'Class:MailInboxStandard/Attribute:policy_unknown_caller_default_values' => 'Predvolené hodnoty pre novú osobu (jedna na riadok, príklad: org_id:1)',
	
	// Policy: other recipients
	'Class:MailInboxStandard/Attribute:policy_other_recipients_behavior' => 'Správanie pri porušení',
	'Class:MailInboxStandard/Attribute:policy_other_recipients_behavior/Value:fallback_add_existing_other_contacts' => 'Náhradné riešenie: prepojiť iba existujúce kontakty',
	'Class:MailInboxStandard/Attribute:policy_other_recipients_behavior/Value:fallback_add_other_contacts' => 'Náhradné riešenie: kontakt vždy prepojiť, v prípade potreby ho vytvoriť',
	'Class:MailInboxStandard/Attribute:policy_other_recipients_behavior/Value:fallback_ignore_other_contacts' => 'Náhradné riešenie: ignorovať všetky ostatné kontakty',
	'Class:MailInboxStandard/Attribute:policy_other_recipients_behavior/Value:delete' => 'Odstrániť správu zo schránky',
	'Class:MailInboxStandard/Attribute:policy_other_recipients_behavior/Value:do_nothing' => 'Nerobiť nič',
	'Class:MailInboxStandard/Attribute:policy_other_recipients_behavior/Value:inactive' => 'Neaktívne',
	'Class:MailInboxStandard/Attribute:policy_other_recipients_behavior/Value:mark_as_undesired' => 'Označiť ako nežiaduce / Dočasne ponechať e-mail',
	'Class:MailInboxStandard/Attribute:policy_other_recipients_default_values' => 'Predvolené hodnoty pre novú osobu (jedna na riadok, príklad: org_id:1)',
	
	// Policy: closed ticket
	'Class:MailInboxStandard/Attribute:policy_ticket_closed_behavior' => 'Správanie pri porušení',
	'Class:MailInboxStandard/Attribute:policy_ticket_closed_behavior+' => 'Tip: predvolene sa uzavreté tikety nedajú znovu otvoriť. Vyžaduje to zmeny v dátovom modeli.',
	'Class:MailInboxStandard/Attribute:policy_ticket_closed_behavior/Value:fallback_reopen' => 'Náhradné riešenie: znovu otvoriť tiket',
	'Class:MailInboxStandard/Attribute:policy_ticket_closed_behavior/Value:delete' => 'Odstrániť správu zo schránky',
	'Class:MailInboxStandard/Attribute:policy_ticket_closed_behavior/Value:do_nothing' => 'Nerobiť nič',
	'Class:MailInboxStandard/Attribute:policy_ticket_closed_behavior/Value:inactive' => 'Neaktívne',
	'Class:MailInboxStandard/Attribute:policy_ticket_closed_behavior/Value:mark_as_undesired' => 'Označiť ako nežiaduce / Dočasne ponechať e-mail',
	
	// Policy: resolved ticket
	'Class:MailInboxStandard/Attribute:policy_ticket_resolved_behavior' => 'Správanie pri porušení',
	'Class:MailInboxStandard/Attribute:policy_ticket_resolved_behavior/Value:fallback_reopen' => 'Náhradné riešenie: znovu otvoriť tiket',
	'Class:MailInboxStandard/Attribute:policy_ticket_resolved_behavior/Value:delete' => 'Odstrániť správu zo schránky',
	'Class:MailInboxStandard/Attribute:policy_ticket_resolved_behavior/Value:do_nothing' => 'Nerobiť nič',
	'Class:MailInboxStandard/Attribute:policy_ticket_resolved_behavior/Value:inactive' => 'Neaktívne',
	'Class:MailInboxStandard/Attribute:policy_ticket_resolved_behavior/Value:mark_as_undesired' => 'Označiť ako nežiaduce / Dočasne ponechať e-mail',
	 
	// Policy: unknown ticket
	'Class:MailInboxStandard/Attribute:policy_ticket_unknown_behavior' => 'Správanie pri porušení', 
	'Class:MailInboxStandard/Attribute:policy_ticket_unknown_behavior/Value:delete' => 'Odstrániť správu zo schránky',
	'Class:MailInboxStandard/Attribute:policy_ticket_unknown_behavior/Value:do_nothing' => 'Nerobiť nič',
	'Class:MailInboxStandard/Attribute:policy_ticket_unknown_behavior/Value:inactive' => 'Neaktívne',
	'Class:MailInboxStandard/Attribute:policy_ticket_unknown_behavior/Value:mark_as_undesired' => 'Označiť ako nežiaduce / Dočasne ponechať e-mail',
	
	// Policy: undesired title patterns
	'Class:MailInboxStandard/Attribute:policy_undesired_pattern_behavior' => 'Správanie pri porušení', 
	'Class:MailInboxStandard/Attribute:policy_undesired_pattern_behavior/Value:delete' => 'Odstrániť správu zo schránky',
	'Class:MailInboxStandard/Attribute:policy_undesired_pattern_behavior/Value:do_nothing' => 'Nerobiť nič',
	'Class:MailInboxStandard/Attribute:policy_undesired_pattern_behavior/Value:inactive' => 'Neaktívne',
	'Class:MailInboxStandard/Attribute:policy_undesired_pattern_behavior/Value:mark_as_undesired' => 'Označiť ako nežiaduce / Dočasne ponechať e-mail',
	'Class:MailInboxStandard/Attribute:policy_undesired_pattern_patterns' => 'Nežiaduce vzory v predmete (regulárne výrazy, jeden na riadok)', 
	
	
	// Policy: remove parts of title
	'Class:MailInboxStandard/Attribute:policy_remove_pattern_behavior' => 'Odstrániť vzory z predmetu', 
	'Class:MailInboxStandard/Attribute:policy_remove_pattern_behavior/Value:do_nothing' => 'Nerobiť nič',
	'Class:MailInboxStandard/Attribute:policy_remove_pattern_behavior/Value:inactive' => 'Neaktívne',
	'Class:MailInboxStandard/Attribute:policy_remove_pattern_behavior/Value:fallback_remove' => 'Odstrániť časti predmetu',
	'Class:MailInboxStandard/Attribute:policy_remove_pattern_patterns' => 'Vzory na odstránenie z predmetu (regulárne výrazy, jeden na riadok)', 
	
	// Policy: Caller must be same as original ticket caller
	'Class:MailInboxStandard/Attribute:policy_other_email_caller_than_ticket_caller_behavior' => 'Správanie pri porušení',
	'Class:MailInboxStandard/Attribute:policy_other_email_caller_than_ticket_caller_behavior/Value:delete' => 'Odstrániť správu zo schránky',
	'Class:MailInboxStandard/Attribute:policy_other_email_caller_than_ticket_caller_behavior/Value:do_nothing' => 'Nerobiť nič',
	'Class:MailInboxStandard/Attribute:policy_other_email_caller_than_ticket_caller_behavior/Value:inactive' => 'Neaktívne',
	'Class:MailInboxStandard/Attribute:policy_other_email_caller_than_ticket_caller_behavior/Value:mark_as_undesired' => 'Označiť ako nežiaduce / Dočasne ponechať e-mail',
	
	// Policy: Auto reply
	'Class:MailInboxStandard/Attribute:policy_autoreply_behavior' => 'Správanie pri porušení',
	'Class:MailInboxStandard/Attribute:policy_autoreply_behavior/Value:delete' => 'Odstrániť správu zo schránky',
	'Class:MailInboxStandard/Attribute:policy_autoreply_behavior/Value:do_nothing' => 'Nerobiť nič',
	'Class:MailInboxStandard/Attribute:policy_autoreply_behavior/Value:inactive' => 'Neaktívne',
	'Class:MailInboxStandard/Attribute:policy_autoreply_behavior/Value:mark_as_undesired' => 'Označiť ako nežiaduce / Dočasne ponechať e-mail',
	
	// Policy: Non Delivery Report
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_behavior' => 'Správanie pri porušení',
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_behavior/Value:delete' => 'Odstrániť správu zo schránky',
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_behavior/Value:do_nothing' => 'Nerobiť nič',
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_behavior/Value:inactive' => 'Neaktívne',
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_behavior/Value:mark_as_undesired' => 'Označiť ako nežiaduce',
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_mark_caller_as_inactive' => 'Označiť volajúceho ako neaktívneho',
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_mark_caller_as_inactive+' => 'Volajúci sa označí ako neaktívny, ak sa nedoručenie e-mailu javí ako trvalé a existuje vysoká istota, že príjemca už nie je dostupný na tejto e-mailovej adrese.',
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_mark_caller_as_inactive/Value:yes' => 'Áno',
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_mark_caller_as_inactive/Value:no' => 'Nie',

	// Step: Update caller attributes
	'Class:MailInboxStandard/Attribute:step_update_caller_attributes' => 'Aktualizovať atribúty volajúceho (jeden na riadok, príklad: status:active)',
	'Class:MailInboxStandard/Attribute:step_update_caller_attributes+' => 'Použije sa na záznam osoby volajúceho vždy, keď sa úspešne spracovaný e-mail priradí k existujúcemu kontaktu. Ak ho ponecháte prázdny, nič sa neaktualizuje. V hodnotách sa môžu použiť zástupné symboly pošty (napr. $mail->caller_email$).',

	// Policy: Sender Email Address
	'Class:MailInboxStandard/Attribute:policy_sender_email_address_behavior' => 'Správanie pri porušení',
	'Class:MailInboxStandard/Attribute:policy_sender_email_address_behavior/Value:delete' => 'Odstrániť správu zo schránky',
	'Class:MailInboxStandard/Attribute:policy_sender_email_address_behavior/Value:do_nothing' => 'Nerobiť nič',
	'Class:MailInboxStandard/Attribute:policy_sender_email_address_behavior/Value:inactive' => 'Neaktívne',
	'Class:MailInboxStandard/Attribute:policy_sender_email_address_behavior/Value:mark_as_undesired' => 'Označiť ako nežiaduce',
	'Class:MailInboxStandard/Attribute:policy_sender_email_address_patterns' => 'Vzory',
	'Class:MailInboxStandard/Attribute:policy_sender_email_address_patterns+' => 'Každý e-mail, pri ktorom adresa odosielateľa zodpovedá jednému z definovaných regulárnych výrazov (jeden na riadok), sa bude považovať za porušenie.',

	
	
	// Headers
	'MailInbox:Server' => 'Konfigurácia poštovej schránky',
	'MailInbox:Server+' => 'Pripojenie k poštovému serveru. Pripojenie je predvolene šifrované a certifikát servera sa overuje. Overenie vypnite iba pre server s nedôveryhodným certifikátom: prihlasovacie údaje a obsah pošty sú potom vystavené útokom typu man-in-the-middle.',
	'MailInbox:Behavior' => 'Správanie pri prichádzajúcich e-mailoch',
	'MailInbox:Errors' => 'E-maily s chybou',
	'MailInbox:Settings' => 'Nastavenia',

	// Validation messages
	'MailInbox:Error:TargetFolderRequired' => 'Pre aktívnu poštovú schránku sa musí zadať cieľový priečinok.',
	'MailInbox:Error:CaseLogAttCodeRequired' => 'Kód atribútu záznamu prípadu musí byť platný atribút cieľovej triedy \'%1$s\'.',
	'MailInbox:Error:DescriptionOrCaseLogAttCodeRequired' => 'Kód atribútu popisu alebo kód atribútu záznamu prípadu musí byť platný atribút cieľovej triedy \'%1$s\'.',
	'MailInbox:Error:DescriptionAttCodeMustHaveMaxSize' => 'Atribút popisu \'%1$s\' cieľovej triedy \'%2$s\' nemá maximálnu veľkosť a nemožno ho použiť na uloženie počiatočného popisu tiketu.',

	// Steps
	'MailInbox:StepAttachmentCriteria' => 'Vložené obrázky v e-mailoch',
	'MailInbox:StepAttachmentCriteria+' => 'Pravidlá pre obrázky v prichádzajúcich e-mailoch: príliš malé obrázky (napríklad loga v podpise) sa ignorujú; príliš veľké obrázky sa zmenšia, ak je dostupné php-gd.',
	'MailInbox:PolicySenderAuthentication' => 'Overenie odosielateľa (SPF/DKIM/DMARC)',
	'MailInbox:PolicySenderAuthentication+' => 'Nedôveruje odosielateľom na základe výsledkov SPF, DKIM a DMARC nahlásených prijímajúcim poštovým serverom. Funguje iba vtedy, ak tento server pridáva hlavičku Authentication-Results.',
	'MailInbox:PolicyMailSize' => 'Veľkosť e-mailu',
	'MailInbox:PolicyMailSize+' => 'Spracúva e-maily (vrátane príloh), ktoré sú väčšie ako maximálna veľkosť.',
	'MailInbox:PolicyAttachmentMaxSize' => 'Príloha - maximálna veľkosť',
	'MailInbox:PolicyAttachmentMaxSize+' => 'Spracúva e-maily s prílohou väčšou ako maximálna veľkosť.',
	'MailInbox:PolicyAttachmentForbiddenMimeType' => 'Príloha - zakázaný typ MIME',
	'MailInbox:PolicyAttachmentForbiddenMimeType+' => 'Spracúva e-maily s prílohou zakázaného typu MIME na základe deklarovaného typu aj zisteného obsahu.',
	'MailInbox:PolicyAttachmentIgnoredMimeType' => 'Príloha - ignorovaný typ MIME',
	'MailInbox:PolicyAttachmentIgnoredMimeType+' => 'Prílohy týchto typov MIME sa preskočia. Samotný e-mail sa naďalej spracuje.',
	'MailInbox:PolicyUndesiredPattern' => 'Nežiaduce vzory v názve',
	'MailInbox:PolicyUndesiredPattern+' => 'E-maily s predmetom, ktorý zodpovedá niektorému z regulárnych výrazov, sa považujú za nežiaduce.',
	'MailInbox:PolicyRemovePattern' => 'Odstrániť nežiaduce vzory z názvu',
	'MailInbox:PolicyRemovePattern+' => 'Odstráni časti predmetu zodpovedajúce týmto regulárnym výrazom, aby sa nedostali do názvu tiketu.',
	'MailInbox:PolicyIgnorePattern' => 'Ignorovať nežiaduce vzory v názve',
	'MailInbox:PolicyIgnorePattern+' => 'Časti predmetu zodpovedajúce týmto regulárnym výrazom sa pri hľadaní referencie tiketu ignorujú, napríklad ak iné stredisko podpory používa podobnú referenciu.',
	'MailInbox:PolicyResolvedTicket' => 'Vyriešené tikety',
	'MailInbox:PolicyResolvedTicket+' => 'Spracúva odpovede na vyriešený tiket: použiť správanie alebo znovu otvoriť tiket.',
	'MailInbox:PolicyClosedTicket' => 'Uzavreté tikety',
	'MailInbox:PolicyClosedTicket+' => 'Spracúva odpovede na uzavretý tiket. Predvolene sa uzavreté tikety nedajú znovu otvoriť; vyžaduje to zmeny v dátovom modeli.',
	'MailInbox:PolicyUnknownTicket' => 'Neznáme tikety',
	'MailInbox:PolicyUnknownTicket+' => 'Spracúva e-maily s referenciou tiketu v predmete, ktorá nezodpovedá žiadnemu existujúcemu tiketu.',
	'MailInbox:PolicyNoSubject' => 'Bez predmetu',
	'MailInbox:PolicyNoSubject+' => 'Spracúva e-maily bez predmetu: použiť správanie alebo použiť predvolený predmet.',
	'MailInbox:PolicyUnknownCaller' => 'Neznámy volajúci',
	'MailInbox:PolicyUnknownCaller+' => 'Spracúva e-maily od odosielateľa, ktorý nie je známou osobou: použiť správanie alebo vytvoriť osobu s predvolenými hodnotami.',
	'MailInbox:PolicyOtherRecipients' => 'Ďalší príjemcovia uvedení v Komu: alebo Kópia:',
	'MailInbox:PolicyOtherRecipients+' => 'Spracúva e-maily s inými príjemcami ako táto schránka v poliach Komu: alebo Kópia:. Môžu sa ignorovať alebo prepojiť s tiketom (iba existujúce kontakty, alebo vytvorené podľa potreby).',
	'MailInbox:PolicyOtherEmailCallerThanTicketCaller' => 'Obmedziť akceptované odpovede e-mailom na e-mailovú adresu pôvodného volajúceho tiketu',
	'MailInbox:PolicyOtherEmailCallerThanTicketCaller+' => 'Akceptuje odpovede na tiket iba od pôvodného volajúceho. Odpovede od iných odosielateľov sa spracujú podľa nastaveného správania, čo pomáha proti sfalšovaným odpovediam.',
	'MailInbox:PolicyAutoReply' => 'Automatická odpoveď',
	'MailInbox:PolicyAutoReply+' => 'Spracúva automaticky generované e-maily, napríklad odpovede o neprítomnosti, aby sa predišlo e-mailovým slučkám s inými systémami.',
	'MailInbox:PolicyNonDeliveryReport' => 'Správy o nedoručení',
	'MailInbox:PolicyNonDeliveryReport+' => 'Spracúva správy o nedoručení (odrazené správy). Volajúci sa môže označiť ako neaktívny, ak sa zlyhanie javí ako trvalé.',
	'MailInbox:StepUpdateCallerAttributes' => 'Aktualizovať atribúty volajúceho',
	'MailInbox:StepUpdateCallerAttributes+' => 'Aktualizuje atribúty osoby volajúceho vždy, keď sa e-mail priradí k existujúcemu kontaktu.',
	'MailInbox:PolicySenderEmailAddress' => 'Blokovať odosielateľov podľa vzorov e-mailovej adresy',
	'MailInbox:PolicySenderEmailAddress+' => 'Spracúva e-maily, pri ktorých e-mailová adresa odosielateľa zodpovedá jednému z regulárnych výrazov.',

	// Validation messages
	'MailInbox:Error:NotifyErrorsToMustTargetContact' => 'Dotaz na výber %1$s musí cieliť na triedu \'Contact\' (alebo podtriedu, ako \'Person\' alebo \'Team\'), nie na \'%2$s\'.',
	'Class:TriggerOnMailUpdate/Error:InvalidFilterArgument' => '%1$s: nepodporovaný argument dotazu \':%2$s\'. Dostupné: :this->(atribút cieľovej triedy), :sender->(atribút triedy Person), :mail->(jeden z: %3$s), %4$s.',

	'Menu:MailInboxes' => 'Prichádzajúce e-mailové schránky',
	'Menu:MailInboxes+' => 'Konfigurácia schránok skenovaných na prichádzajúce e-maily',
	 
	'MailInboxStandard:DebugTrace' => 'Ladiaca stopa',
	'MailInboxStandard:DebugTraceNotActive' => 'Aktivujte ladiacu stopu v tejto schránke, aby ste videli podrobný protokol toho, čo sa deje.',
	'MailInboxStandard:DebugTraceAccessDenied' => 'Nemáte oprávnenie zobraziť ladiacu stopu tejto schránky.',
	
	'MailPolicy:CreateOrUpdateTicket:NoDescriptionProvided' => 'Nebol zadaný popis',
	
	// OAuth2
	'UI:OAuthEmailSynchro:Wizard:ResultConf:Panel:Title' => 'Vytvoriť poštovú schránku',
	'UI:OAuthEmailSynchro:Wizard:ResultConf:Panel:Description' => 'Vytvoriť novú poštovú schránku na sťahovanie e-mailov od vzdialeného poskytovateľa pošty s použitím tohto pripojenia OAuth ako metódy overenia',
	'UI:OAuthEmailSynchro:Wizard:ResultConf:Panel:CreateNewMailbox' => 'Vytvoriť novú poštovú schránku',
	'UI:OAuthEmailSynchro:Error:UnknownVendor' => 'Poskytovateľ OAuth %1$s neexistuje',
	
	// lnkEmailUidToTicket
	'Class:lnkEmailUidToTicket' => 'Prepojenie UID e-mailu / tiket',
	'Class:lnkEmailUidToTicket/Attribute:message_uid' => 'UID správy',
	'Class:lnkEmailUidToTicket/Attribute:ticket_id' => 'ID tiketu',
	'Class:lnkEmailUidToTicket/Attribute:mailbox_id' => 'ID poštovej schránky',
	'Class:lnkEmailUidToTicket/UniquenessRule:unique_message_uid_and_mailbox_id_and_ticket_id' => 'Kombinácia ID poštovej schránky, UID správy a ID tiketu musí byť jedinečná.',
	
	
));
