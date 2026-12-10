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

Dict::Add('TR TR', 'Turkish', 'Türkçe', array(

	// Dictionary entries go here
	'Class:MailInboxStandard' => 'IMAP E-posta Kutusu',
	'Class:MailInboxStandard+' => 'Gelen e-postaların kaynağı',
	'Class:MailInboxStandard/Attribute:behavior' => 'Bir e-posta işlenirken davranış',
	'Class:MailInboxStandard/Attribute:behavior/Value:create_only' => 'Yeni talepler oluştur',
	'Class:MailInboxStandard/Attribute:behavior/Value:update_only' => 'Mevcut talepleri güncelle',
	'Class:MailInboxStandard/Attribute:behavior/Value:both' => 'Talepleri oluştur veya güncelle',

	'Class:MailInboxStandard/Attribute:email_storage' => 'E-posta işlendikten sonra',
	'Class:MailInboxStandard/Attribute:email_storage+' => 'E-posta işlendikten sonra yapılacak eylem. En iyi performans için: arşivleme isteniyorsa, başarıyla işlenen e-postaların başka bir klasöre taşınması önerilir.',
	'Class:MailInboxStandard/Attribute:email_storage/Value:keep' => 'Aynı klasörde tut',
	'Class:MailInboxStandard/Attribute:email_storage/Value:delete' => 'Hemen sil',
	'Class:MailInboxStandard/Attribute:email_storage/Value:move' => 'Başka bir klasöre taşı',

	'Class:MailInboxStandard/Attribute:target_class' => 'Talep sınıfı',
	'Class:MailInboxStandard/Attribute:target_class/Value:Incident' => 'Olay',
	'Class:MailInboxStandard/Attribute:target_class/Value:UserRequest' => 'Kullanıcı talebi',
	'Class:MailInboxStandard/Attribute:target_class/Value:Change' => 'Değişiklik',
	'Class:MailInboxStandard/Attribute:target_class/Value:Change+' => '',
	'Class:MailInboxStandard/Attribute:target_class/Value:RoutineChange' => 'Rutin değişiklik',
	'Class:MailInboxStandard/Attribute:target_class/Value:RoutineChange+' => '',
	'Class:MailInboxStandard/Attribute:target_class/Value:NormalChange' => 'Normal değişiklik',
	'Class:MailInboxStandard/Attribute:target_class/Value:NormalChange+' => '',
	'Class:MailInboxStandard/Attribute:target_class/Value:EmergencyChange' => 'Acil değişiklik',
	'Class:MailInboxStandard/Attribute:target_class/Value:EmergencyChange+' => '',
	'Class:MailInboxStandard/Attribute:target_class/Value:Problem' => 'Sorun',
	'Class:MailInboxStandard/Attribute:target_class/Value:Problem+' => '',
	'Class:MailInboxStandard/Attribute:debug_trace' => 'Hata ayıklama izi',
	'Class:MailInboxStandard/Attribute:debug_trace+' => '',
	'Class:MailInboxStandard/Attribute:target_folder' => 'Hedef klasör',
	'Class:MailInboxStandard/Attribute:target_folder+' => 'E-posta işlendikten sonra (IMAP protokolü ile) bu hedef klasöre taşınacaktır. "E-posta işlendikten sonra" ayarını "Başka bir klasöre taşı" olarak güncellemeyi unutmayın.',

	'Class:MailInboxStandard/Attribute:attcode_description' => 'Açıklama özniteliği',
	'Class:MailInboxStandard/Attribute:attcode_description+' => 'Hedef sınıfın, ilk talep açıklamasını alacak öznitelik kodu. Boş bırakılırsa varsayılan olarak "description" kullanılır.',
	'Class:MailInboxStandard/Attribute:attcode_caselog' => 'Vaka günlüğü özniteliği',
	'Class:MailInboxStandard/Attribute:attcode_caselog+' => 'Talep oluşturulduğunda ve/veya güncellendiğinde yeni girdileri alacak hedef sınıfın (vaka günlüğü) öznitelik kodu. Boş veya geçersizse varsayılan olarak "public_log" kullanılır.',
	'Class:MailInboxStandard/Attribute:caselog_entry_on_create' => 'Oluşturma sırasında vaka günlüğü girdisi ekle',
	'Class:MailInboxStandard/Attribute:caselog_entry_on_create+' => 'Talep oluşturulduğunda, açıklamaya ek olarak bir ilk vaka günlüğü girdisinin de ("Vaka günlüğü özniteliği" bölümüne bakın) eklenip eklenmeyeceği.',

	'Class:MailInboxStandard/Attribute:ticket_default_values' => 'Yeni talep için varsayılan değerler',
	'Class:MailInboxStandard/Attribute:ticket_default_title' => 'Varsayılan başlık (konu boşsa)',
	'Class:MailInboxStandard/Attribute:title_pattern+' => 'Konuda eşleştirilecek desen',
	'Class:MailInboxStandard/Attribute:title_pattern' => 'Başlık deseni',
	'Class:MailInboxStandard/Attribute:title_pattern?' => 'E-postaların taleplerle ilişkilendirilebilmesi için talep referansının (desenin) nasıl göründüğünü belirtmek üzere başlangıç ve bitiş sınırlayıcıları dahil PCRE söz dizimini kullanın.',
	'MailInbox:TitlePatternWarning' => 'Yalnızca rastgele, tahmin edilemez bir tanımlayıcıyla eşleşen bir desene güvenin: bu posta kutusuna e-posta gönderebilen ve eşleşen bir referansı tahmin eden herkes o talebe mesaj ekleyebilir. R-123456 gibi sıralı bir referans tahmin edilebilir.',

	'Class:MailInboxStandard/Attribute:title_pattern_ignore_patterns' => 'Konudaki desenleri yoksay (düzenli ifadeler, her satırda bir tane)', 
	
	'Class:MailInboxStandard/Attribute:stimuli' => 'Güncelleme sırasında uygulanacak uyarıcılar',
	'Class:MailInboxStandard/Attribute:stimuli+' => 'Talep belirli bir durumdayken bir uyarıcı uygula',
	'Class:MailInboxStandard/Attribute:stimuli?' => 'Talebin belirtilen durumu için uygulanacak uyarıcıyı (yalnızca mevcut bir talebi güncelledikten sonra) tanımlayan state_code:stimulus_code listesi (her satırda bir tane). Örneğin "beklemede" durumundaki bir talebi otomatik olarak yeniden atamak için kullanışlıdır. <state_code>:<stimulus_code> biçimini kullanın',
	'Class:MailInboxStandard/Attribute:ticket_update_values' => 'Güncellenen talep için değerler',
	'Class:MailInboxStandard/Attribute:ticket_update_values+' => 'Mevcut bir talep gelen e-posta ile güncellendiğinde ona uygulanan değerler (her satırda bir attcode:value). $mail->subject$, $sender->name$, $this->ref$ ve $current_datetime$ gibi yer tutucular kullanılabilir.',
	'Class:MailInboxStandard/Attribute:stimuli_on_create' => 'Oluşturma sırasında uygulanacak uyarıcılar',
	'Class:MailInboxStandard/Attribute:stimuli_on_create+' => 'Bir talep oluşturulduktan hemen sonra, belirli bir durumdayken bir uyarıcı uygula',
	'Class:MailInboxStandard/Attribute:stimuli_on_create?' => 'Talebin belirtilen durumu için uygulanacak uyarıcıyı (yalnızca yeni bir talep oluşturduktan sonra) tanımlayan state_code:stimulus_code listesi (her satırda bir tane). Örneğin yeni bir talebi otomatik olarak atamak için kullanışlıdır. <state_code>:<stimulus_code> biçimini kullanın',
	'MailInbox:Error:StimuliInvalidLine' => '%1$s: "%2$s" satırı geçersiz. <durum_kodu>:<uyarı_kodu> biçimini kullanın.',
	'MailInbox:Error:StimuliUnknownState' => '%1$s: "%2$s", "%3$s" hedef sınıfının bir durumu değil. Geçerli durumlar: %4$s.',
	'MailInbox:Error:StimuliUnknownStimulus' => '%1$s: "%2$s", "%3$s" hedef sınıfının bir uyarısı değil. Geçerli uyarılar: %4$s.',
	'MailInbox:Error:StimuliNoTransition' => '%1$s: "%2$s" uyarısı, "%4$s" hedef sınıfının "%3$s" durumunda uygulanamaz.',
	'MailInbox:Error:StimuliDuplicateState' => '%1$s: "%2$s" durumu birden fazla kez yapılandırılmış.',


	'Class:MailInboxStandard/Attribute:trace' => 'Hata ayıklama izi',
	'Class:MailInboxStandard/Attribute:trace/Value:yes' => 'Evet',
	'Class:MailInboxStandard/Attribute:trace/Value:no' => 'Hayır',
	  
	   
	'Class:MailInboxStandard/Attribute:debug_log' => 'Hata ayıklama günlüğü',
	
	'Class:MailInboxStandard/Attribute:error_behavior' => 'İşleme sırasında hata oluştuğunda davranış',
	'Class:MailInboxStandard/Attribute:error_behavior/Value:delete' => 'Mesajı posta kutusundan sil',
	'Class:MailInboxStandard/Attribute:error_behavior/Value:mark_as_error' => 'Hata olarak işaretle', 
	'Class:MailInboxStandard/Attribute:notify_errors_to' => 'Hata durumunda bilgilendirilecek kişiler',
	'Class:MailInboxStandard/Attribute:notify_errors_to+' => 'Hatalı e-postaların iletileceği kişileri döndüren OQL sorgusu (ör. "SELECT Person WHERE email = \'admin@example.com\'").',
	'Class:MailInboxStandard/Attribute:notify_from' => 'Gönderen e-posta adresi',
	
	'Class:MailInboxStandard/Attribute:mail_aliases' => 'E-posta takma adları',
	'Class:MailInboxStandard/Attribute:mail_aliases+' => 'E-posta takma adları: her satırda bir tane. Düzenli ifadelere izin verilir.',

	'Class:MailInboxStandard/Attribute:authentication_results_authserv_id' => 'Güvenilen Authentication-Results sunucu kimliği',
	'Class:MailInboxStandard/Attribute:authentication_results_authserv_id+' => 'Bu posta kutusu için gelen postayı fiilen doğrulayan posta sunucusunun ana bilgisayar adı (authserv-id) (ör. "mx.google.com"). Ayarlandığında, SPF/DKIM denetimleri (arayanın adresine güvenmek için kullanılır) yalnızca bu sunucunun eklediği "Authentication-Results" başlığını dikkate alır; gönderen tarafından sahte olarak eklenebilecek diğer tüm örnekleri yok sayar. İlk gelen örneğe güvenmek için boş bırakın (önceki davranış).',

	'Class:MailInboxStandard/Attribute:oauth_provider' => 'OAuth sağlayıcısı',
	'Class:MailInboxStandard/Attribute:oauth_provider+' => '',
	'Class:MailInboxStandard/Attribute:oauth_client_id' => 'OAuth istemcisi',
	'Class:MailInboxStandard/Attribute:oauth_client_id+' => '',
	
	// Policy: Attachments - Criteria
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_image_min_width' => 'Min. genişlik (px)',
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_image_min_width+' => 'Minimum görüntü genişliği (px). En az 1 olmalıdır. Çok küçük görüntüler işlenmez.',
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_image_max_width' => 'Maks. genişlik (px)',
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_image_max_width+' => 'Maksimum görüntü genişliği (px). Herhangi bir genişliği kabul etmek için 0 olarak ayarlayın. php-gd uzantısı yüklüyse daha büyük görüntüler yeniden boyutlandırılır. Aksi halde işlenmezler.',
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_image_min_height' => 'Min. yükseklik (px)',
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_image_min_height+' => 'Minimum yükseklik (px). En az 1 olmalıdır.',
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_image_max_height' => 'Maks. yükseklik (px)',
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_image_max_height+' => 'Maksimum yükseklik (px). Herhangi bir yüksekliği kabul etmek için 0 olarak ayarlayın. php-gd uzantısı yüklüyse daha büyük görüntüler yeniden boyutlandırılır. Aksi halde işlenmezler.',

	'Class:MailInboxStandard/Attribute:step_attachment_criteria_exclude_mimetypes' => 'MIME türlerini hariç tut',
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_exclude_mimetypes+' => 'Bu MIME türlerindeki ekler işlenmez. Her satıra bir tane yazın.',
	
	// Sender authentication (SPF/DKIM/DMARC)
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_failures' => 'Başarısızlık olarak değerlendirilen kimlik doğrulama sonuçları',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_failures+' => 'Alıcı posta sunucusunun bildirdiği (Authentication-Results) ve gönderene güvenilmeyen sonuçlar. Bunlardan herhangi biri tespit edildiğinde yapılandırılan davranış uygulanır ve sonraki hiçbir adım gönderenin adresine güvenmez (ör. arayanı eşleştirmek için). Yalnızca bu politika etkin olduğunda uygulanır.',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_failures/Value:spf_fail' => 'SPF: başarısız',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_failures/Value:spf_softfail' => 'SPF: yumuşak başarısız',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_failures/Value:dkim_fail' => 'DKIM: başarısız',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_failures/Value:dkim_softfail' => 'DKIM: yumuşak başarısız',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_failures/Value:dkim_permerror' => 'DKIM: kalıcı hata',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_failures/Value:dmarc_fail' => 'DMARC: başarısız',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_behavior' => 'İhlal durumunda davranış',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_behavior/Value:delete' => 'Mesajı posta kutusundan sil',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_behavior/Value:do_nothing' => 'Hiçbir şey yapma',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_behavior/Value:inactive' => 'Devre dışı',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_behavior/Value:mark_as_undesired' => 'İstenmeyen olarak işaretle / E-postayı geçici olarak sakla',

	// Policy: mail size too large
	'Class:MailInboxStandard/Attribute:policy_mail_size_too_big_behavior' => 'İhlal durumunda davranış',
	'Class:MailInboxStandard/Attribute:policy_mail_size_too_big_behavior/Value:delete' => 'Mesajı posta kutusundan sil',
	'Class:MailInboxStandard/Attribute:policy_mail_size_too_big_behavior/Value:do_nothing' => 'Hiçbir şey yapma',
	'Class:MailInboxStandard/Attribute:policy_mail_size_too_big_behavior/Value:inactive' => 'Devre dışı',
	'Class:MailInboxStandard/Attribute:policy_mail_size_too_big_behavior/Value:mark_as_undesired' => 'İstenmeyen olarak işaretle / E-postayı geçici olarak sakla',
	'Class:MailInboxStandard/Attribute:policy_mail_size_too_big_max_size_MB' => 'Maks. boyut (MB)',
	'Error:MailInboxStandard/Attribute:policy_mail_size_too_big_max_size_MB+' => 'E-postanın ekleriyle birlikte maksimum boyutu. Daha büyük e-postalar işlenmez. Devre dışı bırakmak için 0 olarak ayarlayın.',
	'Class:MailInboxStandard/Attribute:policy_attachment_max_size_behavior' => 'İhlal durumunda davranış',
	'Class:MailInboxStandard/Attribute:policy_attachment_max_size_behavior/Value:delete' => 'Mesajı posta kutusundan sil',
	'Class:MailInboxStandard/Attribute:policy_attachment_max_size_behavior/Value:do_nothing' => 'Hiçbir şey yapma',
	'Class:MailInboxStandard/Attribute:policy_attachment_max_size_behavior/Value:fallback_ignore_large_attachments' => 'Yedek seçenek: büyük ekleri yoksay',
	'Class:MailInboxStandard/Attribute:policy_attachment_max_size_behavior/Value:inactive' => 'Devre dışı',
	'Class:MailInboxStandard/Attribute:policy_attachment_max_size_behavior/Value:mark_as_undesired' => 'İstenmeyen olarak işaretle / E-postayı geçici olarak sakla',
	'Class:MailInboxStandard/Attribute:policy_attachment_max_size_max_size_MB' => 'Bir ekin maks. boyutu (MB)',
	'Class:MailInboxStandard/Attribute:policy_attachment_max_size_max_size_MB+' => 'Her bir ekin azami boyutu. Daha büyük ekler davranışa göre işlenir. Devre dışı bırakmak için 0 yapın.',
	
	// Policy: attachment - forbidden MIME type
	'Class:MailInboxStandard/Attribute:policy_attachment_forbidden_mimetype_behavior' => 'İhlal durumunda davranış',
	'Class:MailInboxStandard/Attribute:policy_attachment_forbidden_mimetype_behavior/Value:fallback_ignore_forbidden_attachments' => 'Yedek: yasaklı ekleri yoksay',
	'Class:MailInboxStandard/Attribute:policy_attachment_forbidden_mimetype_behavior/Value:delete' => 'Mesajı posta kutusundan sil',
	'Class:MailInboxStandard/Attribute:policy_attachment_forbidden_mimetype_behavior/Value:do_nothing' => 'Hiçbir şey yapma',
	'Class:MailInboxStandard/Attribute:policy_attachment_forbidden_mimetype_behavior/Value:inactive' => 'Devre dışı',
	'Class:MailInboxStandard/Attribute:policy_attachment_forbidden_mimetype_behavior/Value:mark_as_undesired' => 'İstenmeyen olarak işaretle / E-postayı geçici olarak sakla',
	'Class:MailInboxStandard/Attribute:policy_attachment_forbidden_mimetype_mimetypes' => 'MIME türleri (her satırda bir tane)',
	
	// Policy: no subject
	'Class:MailInboxStandard/Attribute:policy_no_subject_behavior' => 'İhlal durumunda davranış',
	'Class:MailInboxStandard/Attribute:policy_no_subject_behavior/Value:fallback_default_subject' => 'Yedek: varsayılan konuyu kullan',
	'Class:MailInboxStandard/Attribute:policy_no_subject_behavior/Value:delete' => 'Mesajı posta kutusundan sil',
	'Class:MailInboxStandard/Attribute:policy_no_subject_behavior/Value:do_nothing' => 'Hiçbir şey yapma',
	'Class:MailInboxStandard/Attribute:policy_no_subject_behavior/Value:inactive' => 'Devre dışı',
	'Class:MailInboxStandard/Attribute:policy_no_subject_behavior/Value:mark_as_undesired' => 'İstenmeyen olarak işaretle / E-postayı geçici olarak sakla',
	'Class:MailInboxStandard/Attribute:policy_no_subject_default_value' => 'Varsayılan konu',
	
	// Policy: unknown caller
	'Class:MailInboxStandard/Attribute:policy_unknown_caller_behavior' => 'İhlal durumunda davranış',
	'Class:MailInboxStandard/Attribute:policy_unknown_caller_behavior/Value:fallback_create_person' => 'Yedek: kişi oluştur',
	'Class:MailInboxStandard/Attribute:policy_unknown_caller_behavior/Value:delete' => 'Mesajı posta kutusundan sil',
	'Class:MailInboxStandard/Attribute:policy_unknown_caller_behavior/Value:mark_as_undesired' =>  'İstenmeyen olarak işaretle / E-postayı geçici olarak sakla',
	'Class:MailInboxStandard/Attribute:policy_unknown_caller_default_values' => 'Yeni kişi için varsayılan değerler (her satırda bir tane, örnek: org_id:1)',
	
	// Policy: other recipients
	'Class:MailInboxStandard/Attribute:policy_other_recipients_behavior' => 'İhlal durumunda davranış',
	'Class:MailInboxStandard/Attribute:policy_other_recipients_behavior/Value:fallback_add_existing_other_contacts' => 'Yedek: yalnızca mevcut kişileri bağla',
	'Class:MailInboxStandard/Attribute:policy_other_recipients_behavior/Value:fallback_add_other_contacts' => 'Yedek: kişiyi her zaman bağla, gerekirse kişi oluştur',
	'Class:MailInboxStandard/Attribute:policy_other_recipients_behavior/Value:fallback_ignore_other_contacts' => 'Yedek: diğer tüm kişileri yoksay',
	'Class:MailInboxStandard/Attribute:policy_other_recipients_behavior/Value:delete' => 'Mesajı posta kutusundan sil',
	'Class:MailInboxStandard/Attribute:policy_other_recipients_behavior/Value:do_nothing' => 'Hiçbir şey yapma',
	'Class:MailInboxStandard/Attribute:policy_other_recipients_behavior/Value:inactive' => 'Devre dışı',
	'Class:MailInboxStandard/Attribute:policy_other_recipients_behavior/Value:mark_as_undesired' => 'İstenmeyen olarak işaretle / E-postayı geçici olarak sakla',
	'Class:MailInboxStandard/Attribute:policy_other_recipients_default_values' => 'Yeni kişi için varsayılan değerler (her satırda bir tane, örnek: org_id:1)',
	
	// Policy: closed ticket
	'Class:MailInboxStandard/Attribute:policy_ticket_closed_behavior' => 'İhlal durumunda davranış',
	'Class:MailInboxStandard/Attribute:policy_ticket_closed_behavior+' => 'İpucu: varsayılan olarak kapatılmış talepler yeniden açılamaz. Bu, veri modelinde değişiklik gerektirir.',
	'Class:MailInboxStandard/Attribute:policy_ticket_closed_behavior/Value:fallback_reopen' => 'Yedek: talebi yeniden aç',
	'Class:MailInboxStandard/Attribute:policy_ticket_closed_behavior/Value:delete' => 'Mesajı posta kutusundan sil',
	'Class:MailInboxStandard/Attribute:policy_ticket_closed_behavior/Value:do_nothing' => 'Hiçbir şey yapma',
	'Class:MailInboxStandard/Attribute:policy_ticket_closed_behavior/Value:inactive' => 'Devre dışı',
	'Class:MailInboxStandard/Attribute:policy_ticket_closed_behavior/Value:mark_as_undesired' => 'İstenmeyen olarak işaretle / E-postayı geçici olarak sakla',
	
	// Policy: resolved ticket
	'Class:MailInboxStandard/Attribute:policy_ticket_resolved_behavior' => 'İhlal durumunda davranış',
	'Class:MailInboxStandard/Attribute:policy_ticket_resolved_behavior/Value:fallback_reopen' => 'Yedek: talebi yeniden aç',
	'Class:MailInboxStandard/Attribute:policy_ticket_resolved_behavior/Value:delete' => 'Mesajı posta kutusundan sil',
	'Class:MailInboxStandard/Attribute:policy_ticket_resolved_behavior/Value:do_nothing' => 'Hiçbir şey yapma',
	'Class:MailInboxStandard/Attribute:policy_ticket_resolved_behavior/Value:inactive' => 'Devre dışı',
	'Class:MailInboxStandard/Attribute:policy_ticket_resolved_behavior/Value:mark_as_undesired' => 'İstenmeyen olarak işaretle / E-postayı geçici olarak sakla',
	 
	// Policy: unknown ticket
	'Class:MailInboxStandard/Attribute:policy_ticket_unknown_behavior' => 'İhlal durumunda davranış', 
	'Class:MailInboxStandard/Attribute:policy_ticket_unknown_behavior/Value:delete' => 'Mesajı posta kutusundan sil',
	'Class:MailInboxStandard/Attribute:policy_ticket_unknown_behavior/Value:do_nothing' => 'Hiçbir şey yapma',
	'Class:MailInboxStandard/Attribute:policy_ticket_unknown_behavior/Value:inactive' => 'Devre dışı',
	'Class:MailInboxStandard/Attribute:policy_ticket_unknown_behavior/Value:mark_as_undesired' => 'İstenmeyen olarak işaretle / E-postayı geçici olarak sakla',
	
	// Policy: undesired title patterns
	'Class:MailInboxStandard/Attribute:policy_undesired_pattern_behavior' => 'İhlal durumunda davranış', 
	'Class:MailInboxStandard/Attribute:policy_undesired_pattern_behavior/Value:delete' => 'Mesajı posta kutusundan sil',
	'Class:MailInboxStandard/Attribute:policy_undesired_pattern_behavior/Value:do_nothing' => 'Hiçbir şey yapma',
	'Class:MailInboxStandard/Attribute:policy_undesired_pattern_behavior/Value:inactive' => 'Devre dışı',
	'Class:MailInboxStandard/Attribute:policy_undesired_pattern_behavior/Value:mark_as_undesired' => 'İstenmeyen olarak işaretle / E-postayı geçici olarak sakla',
	'Class:MailInboxStandard/Attribute:policy_undesired_pattern_patterns' => 'Konudaki istenmeyen desenler (düzenli ifadeler, her satırda bir tane)', 
	
	
	// Policy: remove parts of title
	'Class:MailInboxStandard/Attribute:policy_remove_pattern_behavior' => 'Desenleri konudan kaldır', 
	'Class:MailInboxStandard/Attribute:policy_remove_pattern_behavior/Value:do_nothing' => 'Hiçbir şey yapma',
	'Class:MailInboxStandard/Attribute:policy_remove_pattern_behavior/Value:inactive' => 'Devre dışı',
	'Class:MailInboxStandard/Attribute:policy_remove_pattern_behavior/Value:fallback_remove' => 'Konudan bölüm(ler)i kaldır',
	'Class:MailInboxStandard/Attribute:policy_remove_pattern_patterns' => 'Konudan kaldırılacak desenler (düzenli ifadeler, her satırda bir tane)', 
	
	// Policy: Caller must be same as original ticket caller
	'Class:MailInboxStandard/Attribute:policy_other_email_caller_than_ticket_caller_behavior' => 'İhlal durumunda davranış',
	'Class:MailInboxStandard/Attribute:policy_other_email_caller_than_ticket_caller_behavior/Value:delete' => 'Mesajı posta kutusundan sil',
	'Class:MailInboxStandard/Attribute:policy_other_email_caller_than_ticket_caller_behavior/Value:do_nothing' => 'Hiçbir şey yapma',
	'Class:MailInboxStandard/Attribute:policy_other_email_caller_than_ticket_caller_behavior/Value:inactive' => 'Devre dışı',
	'Class:MailInboxStandard/Attribute:policy_other_email_caller_than_ticket_caller_behavior/Value:mark_as_undesired' => 'İstenmeyen olarak işaretle / E-postayı geçici olarak sakla',
	
	// Policy: Auto reply
	'Class:MailInboxStandard/Attribute:policy_autoreply_behavior' => 'İhlal durumunda davranış',
	'Class:MailInboxStandard/Attribute:policy_autoreply_behavior/Value:delete' => 'Mesajı posta kutusundan sil',
	'Class:MailInboxStandard/Attribute:policy_autoreply_behavior/Value:do_nothing' => 'Hiçbir şey yapma',
	'Class:MailInboxStandard/Attribute:policy_autoreply_behavior/Value:inactive' => 'Devre dışı',
	'Class:MailInboxStandard/Attribute:policy_autoreply_behavior/Value:mark_as_undesired' => 'İstenmeyen olarak işaretle / E-postayı geçici olarak sakla',
	
	// Policy: Non Delivery Report
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_behavior' => 'İhlal durumunda davranış',
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_behavior/Value:delete' => 'Mesajı posta kutusundan sil',
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_behavior/Value:do_nothing' => 'Hiçbir şey yapma',
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_behavior/Value:inactive' => 'Devre dışı',
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_behavior/Value:mark_as_undesired' => 'İstenmeyen olarak işaretle',
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_mark_caller_as_inactive' => 'Arayanı devre dışı olarak işaretle',
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_mark_caller_as_inactive+' => 'E-posta teslim hatası kalıcı görünüyorsa ve alıcıya bu e-posta adresinden artık ulaşılamayacağına dair yüksek güven varsa arayan devre dışı olarak işaretlenir.',
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_mark_caller_as_inactive/Value:yes' => 'Evet',
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_mark_caller_as_inactive/Value:no' => 'Hayır',

	// Step: Update caller attributes
	'Class:MailInboxStandard/Attribute:step_update_caller_attributes' => 'Arayan özniteliklerini güncelle (her satırda bir tane, örnek: status:active)',
	'Class:MailInboxStandard/Attribute:step_update_caller_attributes+' => 'Başarıyla işlenen bir e-posta mevcut bir kişiyle eşleştirildiğinde, arayanın Kişi kaydına uygulanır. Hiçbir şeyi güncellememek için boş bırakın. Değerlerde e-posta yer tutucuları (ör. $mail->caller_email$) kullanılabilir.',

	// Policy: Sender Email Address
	'Class:MailInboxStandard/Attribute:policy_sender_email_address_behavior' => 'İhlal durumunda davranış',
	'Class:MailInboxStandard/Attribute:policy_sender_email_address_behavior/Value:delete' => 'Mesajı posta kutusundan sil',
	'Class:MailInboxStandard/Attribute:policy_sender_email_address_behavior/Value:do_nothing' => 'Hiçbir şey yapma',
	'Class:MailInboxStandard/Attribute:policy_sender_email_address_behavior/Value:inactive' => 'Devre dışı',
	'Class:MailInboxStandard/Attribute:policy_sender_email_address_behavior/Value:mark_as_undesired' => 'İstenmeyen olarak işaretle',
	'Class:MailInboxStandard/Attribute:policy_sender_email_address_patterns' => 'Desenler',
	'Class:MailInboxStandard/Attribute:policy_sender_email_address_patterns+' => 'Gönderenin e-posta adresi tanımlanan düzenli ifade desenlerinden biriyle (her satırda bir tane) eşleşen herhangi bir e-posta ihlal olarak değerlendirilir.',

	
	
	// Headers
	'MailInbox:Server' => 'Posta kutusu yapılandırması',
	'MailInbox:Server+' => 'Posta sunucusuna bağlantı. Bağlantı varsayılan olarak şifrelidir ve sunucunun sertifikası doğrulanır. Doğrulamayı yalnızca güvenilmeyen sertifikaya sahip bir sunucu için devre dışı bırakın: kimlik bilgileri ve e-posta içeriği bu durumda ortadaki adam saldırılarına açık hale gelir.',
	'MailInbox:Behavior' => 'Gelen e-postalarda davranış',
	'MailInbox:Errors' => 'Hatalı e-postalar',
	'MailInbox:Settings' => 'Ayarlar',

	// Validation messages
	'MailInbox:Error:TargetFolderRequired' => 'Etkin bir posta kutusu için hedef klasör belirtilmelidir.',
	'MailInbox:Error:CaseLogAttCodeRequired' => 'Vaka günlüğü öznitelik kodu, \'%1$s\' hedef sınıfının geçerli bir özniteliği olmalıdır.',
	'MailInbox:Error:DescriptionOrCaseLogAttCodeRequired' => 'Açıklama öznitelik kodu veya vaka günlüğü öznitelik kodu, \'%1$s\' hedef sınıfının geçerli bir özniteliği olmalıdır.',
	'MailInbox:Error:DescriptionAttCodeMustHaveMaxSize' => '\'%2$s\' hedef sınıfının \'%1$s\' açıklama özniteliğinin maksimum boyutu yoktur ve ilk talep açıklamasını saklamak için kullanılamaz.',

	// Steps
	'MailInbox:StepAttachmentCriteria' => 'Gömülü e-posta görüntüleri',
	'MailInbox:StepAttachmentCriteria+' => 'Gelen e-postalardaki görüntüler için kurallar: çok küçük görüntüler (imza logoları gibi) yok sayılır; çok büyük görüntüler php-gd varsa yeniden boyutlandırılır.',
	'MailInbox:PolicySenderAuthentication' => 'Gönderen kimlik doğrulaması (SPF/DKIM/DMARC)',
	'MailInbox:PolicySenderAuthentication+' => 'Gönderenlere, alıcı posta sunucusunun bildirdiği SPF, DKIM ve DMARC sonuçlarına göre güvenmez. Yalnızca bu sunucu bir Authentication-Results başlığı eklerse çalışır.',
	'MailInbox:PolicyMailSize' => 'E-posta boyutu',
	'MailInbox:PolicyMailSize+' => 'Maksimum boyuttan büyük e-postaları (ekler dahil) yönetir.',
	'MailInbox:PolicyAttachmentMaxSize' => 'Ek - Azami boyut',
	'MailInbox:PolicyAttachmentMaxSize+' => 'Azami boyuttan büyük bir eki olan e-postaları işler.',
	'MailInbox:PolicyAttachmentForbiddenMimeType' => 'Ek - yasaklı MIME türü',
	'MailInbox:PolicyAttachmentForbiddenMimeType+' => 'Hem bildirilen türe hem de algılanan içeriğe göre yasaklı MIME türünde eki olan e-postaları yönetir.',
	'MailInbox:PolicyAttachmentIgnoredMimeType' => 'Ek - yoksayılan MIME türü',
	'MailInbox:PolicyAttachmentIgnoredMimeType+' => 'Bu MIME türlerindeki ekler atlanır. E-postanın kendisi yine de işlenir.',
	'MailInbox:PolicyUndesiredPattern' => 'İstenmeyen başlık desenleri',
	'MailInbox:PolicyUndesiredPattern+' => 'Konusu düzenli ifadelerden biriyle eşleşen e-postalar istenmeyen olarak kabul edilir.',
	'MailInbox:PolicyRemovePattern' => 'İstenmeyen başlık desenlerini kaldır',
	'MailInbox:PolicyRemovePattern+' => 'Konunun bu düzenli ifadelerle eşleşen bölümlerini kaldırır, böylece talep başlığında yer almazlar.',
	'MailInbox:PolicyIgnorePattern' => 'İstenmeyen başlık desenlerini yoksay',
	'MailInbox:PolicyIgnorePattern+' => 'Konunun bu düzenli ifadelerle eşleşen bölümleri, talep referansı aranırken yok sayılır; örneğin başka bir hizmet masası benzer bir referans kullandığında.',
	'MailInbox:PolicyResolvedTicket' => 'Çözülen talepler',
	'MailInbox:PolicyResolvedTicket+' => 'Çözülmüş bir talebe verilen yanıtları yönetir: davranışı uygula veya talebi yeniden aç.',
	'MailInbox:PolicyClosedTicket' => 'Kapatılan talepler',
	'MailInbox:PolicyClosedTicket+' => 'Kapatılmış bir talebe verilen yanıtları yönetir. Varsayılan olarak kapatılmış talepler yeniden açılamaz; bu, veri modelinde değişiklik gerektirir.',
	'MailInbox:PolicyUnknownTicket' => 'Bilinmeyen talepler',
	'MailInbox:PolicyUnknownTicket+' => 'Konusunda mevcut hiçbir taleple eşleşmeyen bir talep referansı bulunan e-postaları yönetir.',
	'MailInbox:PolicyNoSubject' => 'Konu yok',
	'MailInbox:PolicyNoSubject+' => 'Konusu olmayan e-postaları yönetir: davranışı uygula veya varsayılan bir konu kullan.',
	'MailInbox:PolicyUnknownCaller' => 'Bilinmeyen arayan',
	'MailInbox:PolicyUnknownCaller+' => 'Bilinen bir kişi olmayan bir göndericiden gelen e-postaları yönetir: davranışı uygula veya varsayılan değerlerle bir kişi oluştur.',
	'MailInbox:PolicyOtherRecipients' => 'Kime: veya Bilgi: alanında belirtilen diğer alıcılar',
	'MailInbox:PolicyOtherRecipients+' => 'Kime: veya Bilgi: alanında bu posta kutusu dışında alıcıları olan e-postaları yönetir. Yoksayılabilir veya talebe bağlanabilirler (yalnızca mevcut kişiler veya gerekirse oluşturularak).',
	'MailInbox:PolicyOtherEmailCallerThanTicketCaller' => 'Kabul edilen e-posta yanıtlarını talebin asıl arayanının e-posta adresiyle sınırla',
	'MailInbox:PolicyOtherEmailCallerThanTicketCaller+' => 'Bir talebe yalnızca asıl arayandan gelen yanıtları kabul eder. Diğer gönderenlerin yanıtları davranışa göre yönetilir; bu, sahte yanıtlara karşı yardımcı olur.',
	'MailInbox:PolicyAutoReply' => 'Otomatik yanıt',
	'MailInbox:PolicyAutoReply+' => 'Diğer sistemlerle e-posta döngülerini önlemek için ofis dışı yanıtlar gibi otomatik oluşturulan e-postaları yönetir.',
	'MailInbox:PolicyNonDeliveryReport' => 'Teslim edilemedi raporları',
	'MailInbox:PolicyNonDeliveryReport+' => 'Teslim edilemedi raporlarını (geri dönenler) yönetir. Hata kalıcı görünüyorsa arayan devre dışı olarak işaretlenebilir.',
	'MailInbox:StepUpdateCallerAttributes' => 'Arayan özniteliklerini güncelle',
	'MailInbox:StepUpdateCallerAttributes+' => 'Bir e-posta mevcut bir kişiyle eşleştirildiğinde arayanın kişisinin özniteliklerini günceller.',
	'MailInbox:PolicySenderEmailAddress' => 'Gönderenleri e-posta adresi desenlerine göre engelle',
	'MailInbox:PolicySenderEmailAddress+' => 'Gönderenin e-posta adresi düzenli ifadelerden biriyle eşleşen e-postaları yönetir.',

	// Validation messages
	'MailInbox:Error:NotifyErrorsToMustTargetContact' => '%1$s öğesini seçen sorgu, \'%2$s\' değil, \'Contact\' sınıfını (veya \'Person\' ya da \'Team\' gibi bir alt sınıfı) hedeflemelidir.',
	'Class:TriggerOnMailUpdate/Error:InvalidFilterArgument' => '%1$s: desteklenmeyen sorgu bağımsız değişkeni \':%2$s\'. Kullanılabilir: :this->(hedef sınıfın özniteliği), :sender->(Person özniteliği), :mail->(şunlardan biri: %3$s), %4$s.',

	'Menu:MailInboxes' => 'Gelen e-posta kutuları',
	'Menu:MailInboxes+' => 'Gelen e-postalar için taranacak kutuların yapılandırması',
	 
	'MailInboxStandard:DebugTrace' => 'Hata ayıklama izi',
	'MailInboxStandard:DebugTraceNotActive' => 'Olan biteni ayrıntılı bir günlük olarak görmek için bu kutuda hata ayıklama izini etkinleştirin.',
	'MailInboxStandard:DebugTraceAccessDenied' => 'Bu kutunun hata ayıklama izini görüntüleme izniniz yok.',
	
	'MailPolicy:CreateOrUpdateTicket:NoDescriptionProvided' => 'Açıklama verilmedi',
	
	// OAuth2
	'UI:OAuthEmailSynchro:Wizard:ResultConf:Panel:Title' => 'Posta kutusu oluştur',
	'UI:OAuthEmailSynchro:Wizard:ResultConf:Panel:Description' => 'Kimlik doğrulama yöntemi olarak bu OAuth bağlantısını kullanarak uzak bir posta sağlayıcısından e-posta almak için yeni bir posta kutusu oluşturun',
	'UI:OAuthEmailSynchro:Wizard:ResultConf:Panel:CreateNewMailbox' => 'Yeni posta kutusu oluştur',
	'UI:OAuthEmailSynchro:Error:UnknownVendor' => '%1$s OAuth sağlayıcısı mevcut değil',
	
	// lnkEmailUidToTicket
	'Class:lnkEmailUidToTicket' => 'E-posta UID / talep bağlantısı',
	'Class:lnkEmailUidToTicket/Attribute:message_uid' => 'Mesaj UID',
	'Class:lnkEmailUidToTicket/Attribute:ticket_id' => 'Talep kimliği',
	'Class:lnkEmailUidToTicket/Attribute:mailbox_id' => 'Posta kutusu kimliği',
	'Class:lnkEmailUidToTicket/UniquenessRule:unique_message_uid_and_mailbox_id_and_ticket_id' => 'Posta kutusu kimliği, mesaj UID ve talep kimliği kombinasyonu benzersiz olmalıdır.',
	
	
));
