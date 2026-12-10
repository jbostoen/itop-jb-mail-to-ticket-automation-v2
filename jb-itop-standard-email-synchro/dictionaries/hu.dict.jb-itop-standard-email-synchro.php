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

Dict::Add('HU HU', 'Hungarian', 'Magyar', array(

	// Dictionary entries go here
	'Class:MailInboxStandard' => 'IMAP postaláda',
	'Class:MailInboxStandard+' => 'A bejövő e-mailek forrása',
	'Class:MailInboxStandard/Attribute:behavior' => 'Viselkedés e-mail feldolgozásakor',
	'Class:MailInboxStandard/Attribute:behavior/Value:create_only' => 'Új jegyek létrehozása',
	'Class:MailInboxStandard/Attribute:behavior/Value:update_only' => 'Meglévő jegyek frissítése',
	'Class:MailInboxStandard/Attribute:behavior/Value:both' => 'Jegyek létrehozása vagy frissítése',

	'Class:MailInboxStandard/Attribute:email_storage' => 'Az e-mail feldolgozása után',
	'Class:MailInboxStandard/Attribute:email_storage+' => 'Az e-mail feldolgozása után végrehajtandó művelet. A legjobb teljesítmény érdekében: ha archiválás kívánatos, javasolt a sikeresen feldolgozott e-maileket egy másik mappába áthelyezni.',
	'Class:MailInboxStandard/Attribute:email_storage/Value:keep' => 'Maradjon ugyanabban a mappában',
	'Class:MailInboxStandard/Attribute:email_storage/Value:delete' => 'Azonnali törlés',
	'Class:MailInboxStandard/Attribute:email_storage/Value:move' => 'Áthelyezés másik mappába',

	'Class:MailInboxStandard/Attribute:target_class' => 'Jegyosztály',
	'Class:MailInboxStandard/Attribute:target_class/Value:Incident' => 'Incidens',
	'Class:MailInboxStandard/Attribute:target_class/Value:UserRequest' => 'Felhasználói kérés',
	'Class:MailInboxStandard/Attribute:target_class/Value:Change' => 'Változás',
	'Class:MailInboxStandard/Attribute:target_class/Value:Change+' => '',
	'Class:MailInboxStandard/Attribute:target_class/Value:RoutineChange' => 'Rutinváltozás',
	'Class:MailInboxStandard/Attribute:target_class/Value:RoutineChange+' => '',
	'Class:MailInboxStandard/Attribute:target_class/Value:NormalChange' => 'Normál változás',
	'Class:MailInboxStandard/Attribute:target_class/Value:NormalChange+' => '',
	'Class:MailInboxStandard/Attribute:target_class/Value:EmergencyChange' => 'Sürgősségi változás',
	'Class:MailInboxStandard/Attribute:target_class/Value:EmergencyChange+' => '',
	'Class:MailInboxStandard/Attribute:target_class/Value:Problem' => 'Probléma',
	'Class:MailInboxStandard/Attribute:target_class/Value:Problem+' => '',
	'Class:MailInboxStandard/Attribute:debug_trace' => 'Hibakeresési napló',
	'Class:MailInboxStandard/Attribute:debug_trace+' => '',
	'Class:MailInboxStandard/Attribute:target_folder' => 'Célmappa',
	'Class:MailInboxStandard/Attribute:target_folder+' => 'Az e-mail feldolgozás után ebbe a célmappába kerül áthelyezésre (IMAP protokoll). Ne felejtse el az „Az e-mail feldolgozása után” beállítást „Áthelyezés másik mappába” értékre állítani.',

	'Class:MailInboxStandard/Attribute:attcode_description' => 'Leírás attribútum',
	'Class:MailInboxStandard/Attribute:attcode_description+' => 'A célosztály azon attribútumának kódja, amely a jegy kezdeti leírását kapja. Üresen hagyva az alapértelmezett érték a „description”.',
	'Class:MailInboxStandard/Attribute:attcode_caselog' => 'Esetnapló attribútum',
	'Class:MailInboxStandard/Attribute:attcode_caselog+' => 'A célosztály azon attribútumának kódja (esetnapló), amely az új bejegyzéseket kapja a jegy létrehozásakor és/vagy frissítésekor. Üresen hagyva vagy érvénytelen érték esetén az alapértelmezett a „public_log”.',
	'Class:MailInboxStandard/Attribute:caselog_entry_on_create' => 'Esetnapló-bejegyzés hozzáadása létrehozáskor',
	'Class:MailInboxStandard/Attribute:caselog_entry_on_create+' => 'Hozzáadjon-e a jegy létrehozásakor a leíráson kívül egy kezdeti esetnapló-bejegyzést is (lásd: „Esetnapló attribútum”).',

	'Class:MailInboxStandard/Attribute:ticket_default_values' => 'Alapértelmezett értékek új jegyhez',
	'Class:MailInboxStandard/Attribute:ticket_default_title' => 'Alapértelmezett cím (ha a tárgy üres)',
	'Class:MailInboxStandard/Attribute:title_pattern+' => 'A tárgyban egyeztetendő minta',
	'Class:MailInboxStandard/Attribute:title_pattern' => 'Címminta',
	'Class:MailInboxStandard/Attribute:title_pattern?' => 'Használjon PCRE szintaxist, a kezdő és záró határolókkal együtt, annak megadásához, hogyan néz ki a jegyhivatkozás (minta), hogy az e-mailek jegyekhez köthetők legyenek.',
	'MailInbox:TitlePatternWarning' => 'Csak olyan mintára támaszkodjon, amely véletlenszerű, kitalálhatatlan azonosítóra illeszkedik: bárki, aki e-mailt tud küldeni erre a postaládára és kitalál egy illeszkedő hivatkozást, üzenetet adhat hozzá a jegyhez. Egy sorszámozott hivatkozás, például R-123456, kiszámítható.',

	'Class:MailInboxStandard/Attribute:title_pattern_ignore_patterns' => 'Minták mellőzése a tárgyban (reguláris kifejezések, soronként egy)', 
	
	'Class:MailInboxStandard/Attribute:stimuli' => 'Frissítéskor alkalmazandó ingerek',
	'Class:MailInboxStandard/Attribute:stimuli+' => 'Inger alkalmazása, ha a jegy adott állapotban van',
	'Class:MailInboxStandard/Attribute:stimuli?' => 'A state_code:stimulus_code párok listája (soronként egy), amely meghatározza az alkalmazandó ingert (csak meglévő jegy frissítése után) a jegy adott állapotához. Ez hasznos például a „függőben” állapotú jegyek automatikus újraosztásához. Használja a <state_code>:<stimulus_code> formátumot',
	'Class:MailInboxStandard/Attribute:ticket_update_values' => 'Értékek a frissített jegyhez',
	'Class:MailInboxStandard/Attribute:ticket_update_values+' => 'Értékek, amelyek a meglévő jegyre kerülnek, amikor azt egy bejövő e-mail frissíti (soronként egy attcode:value). Használhatók helyőrzők, például $mail->subject$, $sender->name$, $this->ref$ és $current_datetime$.',
	'Class:MailInboxStandard/Attribute:stimuli_on_create' => 'Létrehozáskor alkalmazandó ingerek',
	'Class:MailInboxStandard/Attribute:stimuli_on_create+' => 'Inger alkalmazása közvetlenül a jegy létrehozása után, ha adott állapotban van',
	'Class:MailInboxStandard/Attribute:stimuli_on_create?' => 'A state_code:stimulus_code párok listája (soronként egy), amely meghatározza az alkalmazandó ingert (csak új jegy létrehozása után) a jegy adott állapotához. Ez hasznos például új jegy automatikus hozzárendeléséhez. Használja a <state_code>:<stimulus_code> formátumot',
	'MailInbox:Error:StimuliInvalidLine' => '%1$s: a(z) "%2$s" sor érvénytelen. Használja a <állapotkód>:<ingerkód> formátumot.',
	'MailInbox:Error:StimuliUnknownState' => '%1$s: a(z) "%2$s" nem állapota a(z) "%3$s" célosztálynak. Érvényes állapotok: %4$s.',
	'MailInbox:Error:StimuliUnknownStimulus' => '%1$s: a(z) "%2$s" nem ingere a(z) "%3$s" célosztálynak. Érvényes ingerek: %4$s.',
	'MailInbox:Error:StimuliNoTransition' => '%1$s: a(z) "%2$s" inger nem alkalmazható a(z) "%4$s" célosztály "%3$s" állapotában.',
	'MailInbox:Error:StimuliDuplicateState' => '%1$s: a(z) "%2$s" állapot egynél többször van beállítva.',


	'Class:MailInboxStandard/Attribute:trace' => 'Hibakeresési napló',
	'Class:MailInboxStandard/Attribute:trace/Value:yes' => 'Igen',
	'Class:MailInboxStandard/Attribute:trace/Value:no' => 'Nem',
	  
	   
	'Class:MailInboxStandard/Attribute:debug_log' => 'Hibakeresési napló',
	
	'Class:MailInboxStandard/Attribute:error_behavior' => 'Viselkedés a feldolgozás közbeni hiba esetén',
	'Class:MailInboxStandard/Attribute:error_behavior/Value:delete' => 'Üzenet törlése a postaládából',
	'Class:MailInboxStandard/Attribute:error_behavior/Value:mark_as_error' => 'Megjelölés hibásként', 
	'Class:MailInboxStandard/Attribute:notify_errors_to' => 'Hiba esetén értesítendő kapcsolatok',
	'Class:MailInboxStandard/Attribute:notify_errors_to+' => 'OQL lekérdezés, amely azokat a személyeket adja vissza (pl. "SELECT Person WHERE email = \'admin@example.com\'"), akiknek a hibás e-mailek továbbításra kerülnek.',
	'Class:MailInboxStandard/Attribute:notify_from' => 'Feladó e-mail-címe',
	
	'Class:MailInboxStandard/Attribute:mail_aliases' => 'E-mail álnevek',
	'Class:MailInboxStandard/Attribute:mail_aliases+' => 'E-mail álnevek: soronként egy. Reguláris kifejezések megengedettek.',

	'Class:MailInboxStandard/Attribute:authentication_results_authserv_id' => 'Megbízható Authentication-Results szerverazonosító',
	'Class:MailInboxStandard/Attribute:authentication_results_authserv_id+' => 'Annak a levelezőszervernek a gazdagépneve (authserv-id), amely ténylegesen hitelesíti a bejövő levelet ehhez a postaládához (pl. "mx.google.com"). Beállítva az SPF/DKIM ellenőrzések (a hívó címébe vetett bizalomhoz) csak az ezen szerver által hozzáadott „Authentication-Results” fejlécet veszik figyelembe, minden más előfordulást figyelmen kívül hagynak, amelyet egyébként a feladó meghamisíthatna. Hagyja üresen, ha az elsőként előforduló fejlécben szeretne megbízni (korábbi viselkedés).',

	'Class:MailInboxStandard/Attribute:oauth_provider' => 'OAuth szolgáltató',
	'Class:MailInboxStandard/Attribute:oauth_provider+' => '',
	'Class:MailInboxStandard/Attribute:oauth_client_id' => 'OAuth kliens',
	'Class:MailInboxStandard/Attribute:oauth_client_id+' => '',
	
	// Policy: Attachments - Criteria
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_image_min_width' => 'Min. szélesség (px)',
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_image_min_width+' => 'Minimális képszélesség (px). Legalább 1 legyen. A túl kicsi képeket a rendszer nem dolgozza fel.',
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_image_max_width' => 'Max. szélesség (px)',
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_image_max_width+' => 'Maximális képszélesség (px). Állítsa 0-ra bármilyen szélesség elfogadásához. Ha a php-gd kiterjesztés telepítve van, a nagyobb képek átméretezésre kerülnek. Ellenkező esetben nem kerülnek feldolgozásra.',
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_image_min_height' => 'Min. magasság (px)',
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_image_min_height+' => 'Minimális magasság (px). Legalább 1 legyen.',
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_image_max_height' => 'Max. magasság (px)',
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_image_max_height+' => 'Maximális magasság (px). Állítsa 0-ra bármilyen magasság elfogadásához. Ha a php-gd kiterjesztés telepítve van, a nagyobb képek átméretezésre kerülnek. Ellenkező esetben nem kerülnek feldolgozásra.',

	'Class:MailInboxStandard/Attribute:step_attachment_criteria_exclude_mimetypes' => 'MIME-típusok kizárása',
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_exclude_mimetypes+' => 'Az ilyen MIME-típusú mellékletek nem kerülnek feldolgozásra. Soronként egyet adjon meg.',
	
	// Sender authentication (SPF/DKIM/DMARC)
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_failures' => 'Hibaként kezelt hitelesítési eredmények',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_failures+' => 'A fogadó levelezőszerver által jelentett eredmények (Authentication-Results), amelyeknél a feladó nem megbízható. Ha ezek bármelyike észlelhető, a beállított viselkedés érvényesül, és egyetlen későbbi lépés sem bízik a feladó címében (pl. a hívó egyeztetéséhez). Csak akkor érvényes, ha ez a szabályzat nem inaktív.',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_failures/Value:spf_fail' => 'SPF: sikertelen',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_failures/Value:spf_softfail' => 'SPF: részben sikertelen',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_failures/Value:dkim_fail' => 'DKIM: sikertelen',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_failures/Value:dkim_softfail' => 'DKIM: részben sikertelen',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_failures/Value:dkim_permerror' => 'DKIM: tartós hiba',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_failures/Value:dmarc_fail' => 'DMARC: sikertelen',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_behavior' => 'Viselkedés szabálysértés esetén',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_behavior/Value:delete' => 'Üzenet törlése a postaládából',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_behavior/Value:do_nothing' => 'Ne tegyen semmit',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_behavior/Value:inactive' => 'Inaktív',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_behavior/Value:mark_as_undesired' => 'Megjelölés nem kívántként / E-mail ideiglenes megőrzése',

	// Policy: mail size too large
	'Class:MailInboxStandard/Attribute:policy_mail_size_too_big_behavior' => 'Viselkedés szabálysértés esetén',
	'Class:MailInboxStandard/Attribute:policy_mail_size_too_big_behavior/Value:delete' => 'Üzenet törlése a postaládából',
	'Class:MailInboxStandard/Attribute:policy_mail_size_too_big_behavior/Value:do_nothing' => 'Ne tegyen semmit',
	'Class:MailInboxStandard/Attribute:policy_mail_size_too_big_behavior/Value:inactive' => 'Inaktív',
	'Class:MailInboxStandard/Attribute:policy_mail_size_too_big_behavior/Value:mark_as_undesired' => 'Megjelölés nem kívántként / E-mail ideiglenes megőrzése',
	'Class:MailInboxStandard/Attribute:policy_mail_size_too_big_max_size_MB' => 'Max. méret (MB)',
	'Error:MailInboxStandard/Attribute:policy_mail_size_too_big_max_size_MB+' => 'Az e-mail és mellékleteinek maximális mérete. A nagyobb e-mailek nem kerülnek feldolgozásra. A kikapcsoláshoz állítsa 0-ra.',
	'Class:MailInboxStandard/Attribute:policy_attachment_max_size_behavior' => 'Viselkedés szabálysértés esetén',
	'Class:MailInboxStandard/Attribute:policy_attachment_max_size_behavior/Value:delete' => 'Üzenet törlése a postaládából',
	'Class:MailInboxStandard/Attribute:policy_attachment_max_size_behavior/Value:do_nothing' => 'Ne tegyen semmit',
	'Class:MailInboxStandard/Attribute:policy_attachment_max_size_behavior/Value:fallback_ignore_large_attachments' => 'Tartalék megoldás: nagy mellékletek figyelmen kívül hagyása',
	'Class:MailInboxStandard/Attribute:policy_attachment_max_size_behavior/Value:inactive' => 'Inaktív',
	'Class:MailInboxStandard/Attribute:policy_attachment_max_size_behavior/Value:mark_as_undesired' => 'Megjelölés nem kívántként / E-mail ideiglenes megőrzése',
	'Class:MailInboxStandard/Attribute:policy_attachment_max_size_max_size_MB' => 'Egy melléklet max. mérete (MB)',
	'Class:MailInboxStandard/Attribute:policy_attachment_max_size_max_size_MB+' => 'Az egyes mellékletek legnagyobb mérete. A nagyobb mellékleteket a viselkedésnek megfelelően kezeli a rendszer. A kikapcsoláshoz állítsa 0-ra.',
	
	// Policy: attachment - forbidden MIME type
	'Class:MailInboxStandard/Attribute:policy_attachment_forbidden_mimetype_behavior' => 'Viselkedés szabálysértés esetén',
	'Class:MailInboxStandard/Attribute:policy_attachment_forbidden_mimetype_behavior/Value:fallback_ignore_forbidden_attachments' => 'Tartalék: tiltott mellékletek mellőzése',
	'Class:MailInboxStandard/Attribute:policy_attachment_forbidden_mimetype_behavior/Value:delete' => 'Üzenet törlése a postaládából',
	'Class:MailInboxStandard/Attribute:policy_attachment_forbidden_mimetype_behavior/Value:do_nothing' => 'Ne tegyen semmit',
	'Class:MailInboxStandard/Attribute:policy_attachment_forbidden_mimetype_behavior/Value:inactive' => 'Inaktív',
	'Class:MailInboxStandard/Attribute:policy_attachment_forbidden_mimetype_behavior/Value:mark_as_undesired' => 'Megjelölés nem kívántként / E-mail ideiglenes megőrzése',
	'Class:MailInboxStandard/Attribute:policy_attachment_forbidden_mimetype_mimetypes' => 'MIME-típusok (soronként egy)',
	
	// Policy: no subject
	'Class:MailInboxStandard/Attribute:policy_no_subject_behavior' => 'Viselkedés szabálysértés esetén',
	'Class:MailInboxStandard/Attribute:policy_no_subject_behavior/Value:fallback_default_subject' => 'Tartalék: alapértelmezett tárgy használata',
	'Class:MailInboxStandard/Attribute:policy_no_subject_behavior/Value:delete' => 'Üzenet törlése a postaládából',
	'Class:MailInboxStandard/Attribute:policy_no_subject_behavior/Value:do_nothing' => 'Ne tegyen semmit',
	'Class:MailInboxStandard/Attribute:policy_no_subject_behavior/Value:inactive' => 'Inaktív',
	'Class:MailInboxStandard/Attribute:policy_no_subject_behavior/Value:mark_as_undesired' => 'Megjelölés nem kívántként / E-mail ideiglenes megőrzése',
	'Class:MailInboxStandard/Attribute:policy_no_subject_default_value' => 'Alapértelmezett tárgy',
	
	// Policy: unknown caller
	'Class:MailInboxStandard/Attribute:policy_unknown_caller_behavior' => 'Viselkedés szabálysértés esetén',
	'Class:MailInboxStandard/Attribute:policy_unknown_caller_behavior/Value:fallback_create_person' => 'Tartalék: személy létrehozása',
	'Class:MailInboxStandard/Attribute:policy_unknown_caller_behavior/Value:delete' => 'Üzenet törlése a postaládából',
	'Class:MailInboxStandard/Attribute:policy_unknown_caller_behavior/Value:mark_as_undesired' =>  'Megjelölés nem kívántként / E-mail ideiglenes megőrzése',
	'Class:MailInboxStandard/Attribute:policy_unknown_caller_default_values' => 'Alapértelmezett értékek új személyhez (soronként egy, példa: org_id:1)',
	
	// Policy: other recipients
	'Class:MailInboxStandard/Attribute:policy_other_recipients_behavior' => 'Viselkedés szabálysértés esetén',
	'Class:MailInboxStandard/Attribute:policy_other_recipients_behavior/Value:fallback_add_existing_other_contacts' => 'Tartalék: csak a meglévő kapcsolatok csatolása',
	'Class:MailInboxStandard/Attribute:policy_other_recipients_behavior/Value:fallback_add_other_contacts' => 'Tartalék: a kapcsolat mindig csatolása, szükség esetén létrehozása',
	'Class:MailInboxStandard/Attribute:policy_other_recipients_behavior/Value:fallback_ignore_other_contacts' => 'Tartalék: az összes többi kapcsolat mellőzése',
	'Class:MailInboxStandard/Attribute:policy_other_recipients_behavior/Value:delete' => 'Üzenet törlése a postaládából',
	'Class:MailInboxStandard/Attribute:policy_other_recipients_behavior/Value:do_nothing' => 'Ne tegyen semmit',
	'Class:MailInboxStandard/Attribute:policy_other_recipients_behavior/Value:inactive' => 'Inaktív',
	'Class:MailInboxStandard/Attribute:policy_other_recipients_behavior/Value:mark_as_undesired' => 'Megjelölés nem kívántként / E-mail ideiglenes megőrzése',
	'Class:MailInboxStandard/Attribute:policy_other_recipients_default_values' => 'Alapértelmezett értékek új személyhez (soronként egy, példa: org_id:1)',
	
	// Policy: closed ticket
	'Class:MailInboxStandard/Attribute:policy_ticket_closed_behavior' => 'Viselkedés szabálysértés esetén',
	'Class:MailInboxStandard/Attribute:policy_ticket_closed_behavior+' => 'Tipp: alapértelmezés szerint a lezárt jegyek nem nyithatók újra. Ehhez adatmodell-módosításokra van szükség.',
	'Class:MailInboxStandard/Attribute:policy_ticket_closed_behavior/Value:fallback_reopen' => 'Tartalék: jegy újranyitása',
	'Class:MailInboxStandard/Attribute:policy_ticket_closed_behavior/Value:delete' => 'Üzenet törlése a postaládából',
	'Class:MailInboxStandard/Attribute:policy_ticket_closed_behavior/Value:do_nothing' => 'Ne tegyen semmit',
	'Class:MailInboxStandard/Attribute:policy_ticket_closed_behavior/Value:inactive' => 'Inaktív',
	'Class:MailInboxStandard/Attribute:policy_ticket_closed_behavior/Value:mark_as_undesired' => 'Megjelölés nem kívántként / E-mail ideiglenes megőrzése',
	
	// Policy: resolved ticket
	'Class:MailInboxStandard/Attribute:policy_ticket_resolved_behavior' => 'Viselkedés szabálysértés esetén',
	'Class:MailInboxStandard/Attribute:policy_ticket_resolved_behavior/Value:fallback_reopen' => 'Tartalék: jegy újranyitása',
	'Class:MailInboxStandard/Attribute:policy_ticket_resolved_behavior/Value:delete' => 'Üzenet törlése a postaládából',
	'Class:MailInboxStandard/Attribute:policy_ticket_resolved_behavior/Value:do_nothing' => 'Ne tegyen semmit',
	'Class:MailInboxStandard/Attribute:policy_ticket_resolved_behavior/Value:inactive' => 'Inaktív',
	'Class:MailInboxStandard/Attribute:policy_ticket_resolved_behavior/Value:mark_as_undesired' => 'Megjelölés nem kívántként / E-mail ideiglenes megőrzése',
	 
	// Policy: unknown ticket
	'Class:MailInboxStandard/Attribute:policy_ticket_unknown_behavior' => 'Viselkedés szabálysértés esetén', 
	'Class:MailInboxStandard/Attribute:policy_ticket_unknown_behavior/Value:delete' => 'Üzenet törlése a postaládából',
	'Class:MailInboxStandard/Attribute:policy_ticket_unknown_behavior/Value:do_nothing' => 'Ne tegyen semmit',
	'Class:MailInboxStandard/Attribute:policy_ticket_unknown_behavior/Value:inactive' => 'Inaktív',
	'Class:MailInboxStandard/Attribute:policy_ticket_unknown_behavior/Value:mark_as_undesired' => 'Megjelölés nem kívántként / E-mail ideiglenes megőrzése',
	
	// Policy: undesired title patterns
	'Class:MailInboxStandard/Attribute:policy_undesired_pattern_behavior' => 'Viselkedés szabálysértés esetén', 
	'Class:MailInboxStandard/Attribute:policy_undesired_pattern_behavior/Value:delete' => 'Üzenet törlése a postaládából',
	'Class:MailInboxStandard/Attribute:policy_undesired_pattern_behavior/Value:do_nothing' => 'Ne tegyen semmit',
	'Class:MailInboxStandard/Attribute:policy_undesired_pattern_behavior/Value:inactive' => 'Inaktív',
	'Class:MailInboxStandard/Attribute:policy_undesired_pattern_behavior/Value:mark_as_undesired' => 'Megjelölés nem kívántként / E-mail ideiglenes megőrzése',
	'Class:MailInboxStandard/Attribute:policy_undesired_pattern_patterns' => 'Nem kívánt minták a tárgyban (reguláris kifejezések, soronként egy)', 
	
	
	// Policy: remove parts of title
	'Class:MailInboxStandard/Attribute:policy_remove_pattern_behavior' => 'Minták eltávolítása a tárgyból', 
	'Class:MailInboxStandard/Attribute:policy_remove_pattern_behavior/Value:do_nothing' => 'Ne tegyen semmit',
	'Class:MailInboxStandard/Attribute:policy_remove_pattern_behavior/Value:inactive' => 'Inaktív',
	'Class:MailInboxStandard/Attribute:policy_remove_pattern_behavior/Value:fallback_remove' => 'Tárgyrész(ek) eltávolítása',
	'Class:MailInboxStandard/Attribute:policy_remove_pattern_patterns' => 'A tárgyból eltávolítandó minták (reguláris kifejezések, soronként egy)', 
	
	// Policy: Caller must be same as original ticket caller
	'Class:MailInboxStandard/Attribute:policy_other_email_caller_than_ticket_caller_behavior' => 'Viselkedés szabálysértés esetén',
	'Class:MailInboxStandard/Attribute:policy_other_email_caller_than_ticket_caller_behavior/Value:delete' => 'Üzenet törlése a postaládából',
	'Class:MailInboxStandard/Attribute:policy_other_email_caller_than_ticket_caller_behavior/Value:do_nothing' => 'Ne tegyen semmit',
	'Class:MailInboxStandard/Attribute:policy_other_email_caller_than_ticket_caller_behavior/Value:inactive' => 'Inaktív',
	'Class:MailInboxStandard/Attribute:policy_other_email_caller_than_ticket_caller_behavior/Value:mark_as_undesired' => 'Megjelölés nem kívántként / E-mail ideiglenes megőrzése',
	
	// Policy: Auto reply
	'Class:MailInboxStandard/Attribute:policy_autoreply_behavior' => 'Viselkedés szabálysértés esetén',
	'Class:MailInboxStandard/Attribute:policy_autoreply_behavior/Value:delete' => 'Üzenet törlése a postaládából',
	'Class:MailInboxStandard/Attribute:policy_autoreply_behavior/Value:do_nothing' => 'Ne tegyen semmit',
	'Class:MailInboxStandard/Attribute:policy_autoreply_behavior/Value:inactive' => 'Inaktív',
	'Class:MailInboxStandard/Attribute:policy_autoreply_behavior/Value:mark_as_undesired' => 'Megjelölés nem kívántként / E-mail ideiglenes megőrzése',
	
	// Policy: Non Delivery Report
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_behavior' => 'Viselkedés szabálysértés esetén',
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_behavior/Value:delete' => 'Üzenet törlése a postaládából',
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_behavior/Value:do_nothing' => 'Ne tegyen semmit',
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_behavior/Value:inactive' => 'Inaktív',
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_behavior/Value:mark_as_undesired' => 'Megjelölés nem kívántként',
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_mark_caller_as_inactive' => 'Hívó megjelölése inaktívként',
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_mark_caller_as_inactive+' => 'A hívó inaktívként lesz megjelölve, ha a kézbesítési hiba tartósnak tűnik, és nagy a bizonyosság arra, hogy a címzett ezen az e-mail-címen már nem érhető el.',
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_mark_caller_as_inactive/Value:yes' => 'Igen',
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_mark_caller_as_inactive/Value:no' => 'Nem',

	// Step: Update caller attributes
	'Class:MailInboxStandard/Attribute:step_update_caller_attributes' => 'Hívó attribútumainak frissítése (soronként egy, példa: status:active)',
	'Class:MailInboxStandard/Attribute:step_update_caller_attributes+' => 'A hívó személyrekordjára vonatkozik, valahányszor egy sikeresen feldolgozott e-mail egy meglévő kapcsolathoz van rendelve. Hagyja üresen, ha nem kíván semmit frissíteni. Az értékekben e-mail helyőrzők (pl. $mail->caller_email$) használhatók.',

	// Policy: Sender Email Address
	'Class:MailInboxStandard/Attribute:policy_sender_email_address_behavior' => 'Viselkedés szabálysértés esetén',
	'Class:MailInboxStandard/Attribute:policy_sender_email_address_behavior/Value:delete' => 'Üzenet törlése a postaládából',
	'Class:MailInboxStandard/Attribute:policy_sender_email_address_behavior/Value:do_nothing' => 'Ne tegyen semmit',
	'Class:MailInboxStandard/Attribute:policy_sender_email_address_behavior/Value:inactive' => 'Inaktív',
	'Class:MailInboxStandard/Attribute:policy_sender_email_address_behavior/Value:mark_as_undesired' => 'Megjelölés nem kívántként',
	'Class:MailInboxStandard/Attribute:policy_sender_email_address_patterns' => 'Minták',
	'Class:MailInboxStandard/Attribute:policy_sender_email_address_patterns+' => 'Minden olyan e-mail szabálysértésnek minősül, amelynél a feladó e-mail-címe megfelel a megadott reguláris kifejezések egyikének (soronként egy).',

	
	
	// Headers
	'MailInbox:Server' => 'Postaláda-konfiguráció',
	'MailInbox:Server+' => 'Kapcsolat a levelezőszerverrel. A kapcsolat alapértelmezés szerint titkosított, és a szerver tanúsítványa ellenőrzésre kerül. Az ellenőrzést csak megbízhatatlan tanúsítványú szerver esetén kapcsolja ki: a hitelesítő adatok és a levél tartalma ekkor man-in-the-middle támadásoknak van kitéve.',
	'MailInbox:Behavior' => 'Viselkedés bejövő e-mailek esetén',
	'MailInbox:Errors' => 'Hibás e-mailek',
	'MailInbox:Settings' => 'Beállítások',

	// Validation messages
	'MailInbox:Error:TargetFolderRequired' => 'Aktív postaládához meg kell adni a célmappát.',
	'MailInbox:Error:CaseLogAttCodeRequired' => 'Az esetnapló attribútumkódja a(z) \'%1$s\' célosztály érvényes attribútuma kell, hogy legyen.',
	'MailInbox:Error:DescriptionOrCaseLogAttCodeRequired' => 'A leírás attribútumkódjának vagy az esetnapló attribútumkódjának a(z) \'%1$s\' célosztály érvényes attribútuma kell, hogy legyen.',
	'MailInbox:Error:DescriptionAttCodeMustHaveMaxSize' => 'A(z) \'%2$s\' célosztály \'%1$s\' leírás attribútumának nincs maximális mérete, ezért nem használható a jegy kezdeti leírásának tárolására.',

	// Steps
	'MailInbox:StepAttachmentCriteria' => 'Beágyazott e-mail képek',
	'MailInbox:StepAttachmentCriteria+' => 'Szabályok a bejövő e-mailek képeire: a túl kicsi képek (például aláírás-logók) mellőzésre kerülnek; a túl nagy képek átméretezésre kerülnek, ha a php-gd elérhető.',
	'MailInbox:PolicySenderAuthentication' => 'Feladó hitelesítése (SPF/DKIM/DMARC)',
	'MailInbox:PolicySenderAuthentication+' => 'Nem bízik a feladókban a fogadó levelezőszerver által jelentett SPF, DKIM és DMARC eredmények alapján. Csak akkor működik, ha a szerver Authentication-Results fejlécet ad hozzá.',
	'MailInbox:PolicyMailSize' => 'Levélméret',
	'MailInbox:PolicyMailSize+' => 'Kezeli a maximális méretnél nagyobb e-maileket (a mellékletekkel együtt).',
	'MailInbox:PolicyAttachmentMaxSize' => 'Melléklet - Maximális méret',
	'MailInbox:PolicyAttachmentMaxSize+' => 'Kezeli azokat az e-maileket, amelyeknek a melléklete nagyobb a megengedett maximális méretnél.',
	'MailInbox:PolicyAttachmentForbiddenMimeType' => 'Melléklet - tiltott MIME-típus',
	'MailInbox:PolicyAttachmentForbiddenMimeType+' => 'Kezeli a tiltott MIME-típusú melléklettel rendelkező e-maileket, mind a deklarált típus, mind az észlelt tartalom alapján.',
	'MailInbox:PolicyAttachmentIgnoredMimeType' => 'Melléklet - mellőzött MIME-típus',
	'MailInbox:PolicyAttachmentIgnoredMimeType+' => 'Az ilyen MIME-típusú mellékletek kimaradnak. Maga az e-mail továbbra is feldolgozásra kerül.',
	'MailInbox:PolicyUndesiredPattern' => 'Nem kívánt címminták',
	'MailInbox:PolicyUndesiredPattern+' => 'Azok az e-mailek, amelyek tárgya megfelel valamelyik reguláris kifejezésnek, nem kívántnak minősülnek.',
	'MailInbox:PolicyRemovePattern' => 'Nem kívánt címminták eltávolítása',
	'MailInbox:PolicyRemovePattern+' => 'Eltávolítja a tárgynak azokat a részeit, amelyek megfelelnek ezeknek a reguláris kifejezéseknek, így nem kerülnek bele a jegy címébe.',
	'MailInbox:PolicyIgnorePattern' => 'Nem kívánt címminták mellőzése',
	'MailInbox:PolicyIgnorePattern+' => 'A tárgynak azok a részei, amelyek megfelelnek ezeknek a reguláris kifejezéseknek, mellőzésre kerülnek a jegyhivatkozás keresésekor, például ha egy másik ügyfélszolgálat hasonló hivatkozást használ.',
	'MailInbox:PolicyResolvedTicket' => 'Megoldott jegyek',
	'MailInbox:PolicyResolvedTicket+' => 'Kezeli a megoldott jegyre érkező válaszokat: a viselkedés alkalmazása vagy a jegy újranyitása.',
	'MailInbox:PolicyClosedTicket' => 'Lezárt jegyek',
	'MailInbox:PolicyClosedTicket+' => 'Kezeli a lezárt jegyre érkező válaszokat. Alapértelmezés szerint a lezárt jegyek nem nyithatók újra; ehhez adatmodell-módosításokra van szükség.',
	'MailInbox:PolicyUnknownTicket' => 'Ismeretlen jegyek',
	'MailInbox:PolicyUnknownTicket+' => 'Kezeli azokat az e-maileket, amelyek tárgyában olyan jegyhivatkozás szerepel, amely nem felel meg egyetlen meglévő jegynek sem.',
	'MailInbox:PolicyNoSubject' => 'Nincs tárgy',
	'MailInbox:PolicyNoSubject+' => 'Kezeli a tárgy nélküli e-maileket: a viselkedés alkalmazása vagy alapértelmezett tárgy használata.',
	'MailInbox:PolicyUnknownCaller' => 'Ismeretlen hívó',
	'MailInbox:PolicyUnknownCaller+' => 'Kezeli az olyan feladótól érkező e-maileket, aki nem ismert személy: a viselkedés alkalmazása vagy személy létrehozása az alapértelmezett értékekkel.',
	'MailInbox:PolicyOtherRecipients' => 'Más, a Címzett: vagy Másolat: mezőben megadott címzettek',
	'MailInbox:PolicyOtherRecipients+' => 'Kezeli azokat az e-maileket, amelyekben a Címzett: vagy Másolat: mezőben a postaládától eltérő címzettek is szerepelnek. Mellőzhetők, vagy a jegyhez köthetők (csak meglévő kapcsolatok, vagy szükség esetén létrehozva).',
	'MailInbox:PolicyOtherEmailCallerThanTicketCaller' => 'Az elfogadott e-mail válaszok korlátozása a jegy eredeti hívójának e-mail-címére',
	'MailInbox:PolicyOtherEmailCallerThanTicketCaller+' => 'Csak az eredeti hívótól fogad el válaszokat egy jegyre. A más feladóktól érkező válaszok a beállított viselkedés szerint kerülnek kezelésre, ami segít a hamisított válaszok ellen.',
	'MailInbox:PolicyAutoReply' => 'Automatikus válasz',
	'MailInbox:PolicyAutoReply+' => 'Kezeli az automatikusan generált e-maileket, például a távolléti értesítéseket, hogy elkerülje a más rendszerekkel való levelezési hurkokat.',
	'MailInbox:PolicyNonDeliveryReport' => 'Kézbesítési jelentések',
	'MailInbox:PolicyNonDeliveryReport+' => 'Kezeli a kézbesítési hibajelentéseket (visszapattanó levelek). A hívó inaktívként jelölhető meg, ha a hiba tartósnak tűnik.',
	'MailInbox:StepUpdateCallerAttributes' => 'Hívó attribútumainak frissítése',
	'MailInbox:StepUpdateCallerAttributes+' => 'Frissíti a hívó személyének attribútumait, valahányszor egy e-mail egy meglévő kapcsolathoz van rendelve.',
	'MailInbox:PolicySenderEmailAddress' => 'Feladók blokkolása e-mail-cím minták alapján',
	'MailInbox:PolicySenderEmailAddress+' => 'Kezeli azokat az e-maileket, amelyeknél a feladó e-mail-címe megfelel valamelyik reguláris kifejezésnek.',

	// Validation messages
	'MailInbox:Error:NotifyErrorsToMustTargetContact' => 'A(z) %1$s kiválasztására szolgáló lekérdezésnek a \'Contact\' osztályt (vagy egy alosztályát, például \'Person\' vagy \'Team\') kell céloznia, nem a(z) \'%2$s\' osztályt.',
	'Class:TriggerOnMailUpdate/Error:InvalidFilterArgument' => '%1$s: nem támogatott lekérdezési argumentum: \':%2$s\'. Elérhető: :this->(a célosztály attribútuma), :sender->(a Person attribútuma), :mail->(a következők egyike: %3$s), %4$s.',

	'Menu:MailInboxes' => 'Bejövő e-mail postaládák',
	'Menu:MailInboxes+' => 'A bejövő e-mailekhez átvizsgálandó postaládák konfigurációja',
	 
	'MailInboxStandard:DebugTrace' => 'Hibakeresési napló',
	'MailInboxStandard:DebugTraceNotActive' => 'Aktiválja a hibakeresési naplót ebben a postaládában, hogy részletes naplót lásson a történésekről.',
	'MailInboxStandard:DebugTraceAccessDenied' => 'Nincs jogosultsága e postaláda hibakeresési naplójának megtekintésére.',
	
	'MailPolicy:CreateOrUpdateTicket:NoDescriptionProvided' => 'Nincs megadva leírás',
	
	// OAuth2
	'UI:OAuthEmailSynchro:Wizard:ResultConf:Panel:Title' => 'Postaláda létrehozása',
	'UI:OAuthEmailSynchro:Wizard:ResultConf:Panel:Description' => 'Új postaláda létrehozása e-mailek letöltéséhez egy távoli levelezési szolgáltatótól, ezt az OAuth-kapcsolatot használva hitelesítési módszerként',
	'UI:OAuthEmailSynchro:Wizard:ResultConf:Panel:CreateNewMailbox' => 'Új postaláda létrehozása',
	'UI:OAuthEmailSynchro:Error:UnknownVendor' => 'A(z) %1$s OAuth szolgáltató nem létezik',
	
	// lnkEmailUidToTicket
	'Class:lnkEmailUidToTicket' => 'E-mail UID / jegy kapcsolat',
	'Class:lnkEmailUidToTicket/Attribute:message_uid' => 'Üzenet UID',
	'Class:lnkEmailUidToTicket/Attribute:ticket_id' => 'Jegyazonosító',
	'Class:lnkEmailUidToTicket/Attribute:mailbox_id' => 'Postaláda-azonosító',
	'Class:lnkEmailUidToTicket/UniquenessRule:unique_message_uid_and_mailbox_id_and_ticket_id' => 'A postaláda-azonosító, az üzenet UID és a jegyazonosító kombinációjának egyedinek kell lennie.',
	
	
));
