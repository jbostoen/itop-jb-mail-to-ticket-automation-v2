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

Dict::Add('PL PL', 'Polish', 'Polski', array(

	// Dictionary entries go here
	'Class:MailInboxStandard' => 'Skrzynka IMAP',
	'Class:MailInboxStandard+' => 'Źródło przychodzących wiadomości e-mail',
	'Class:MailInboxStandard/Attribute:behavior' => 'Zachowanie podczas przetwarzania wiadomości e-mail',
	'Class:MailInboxStandard/Attribute:behavior/Value:create_only' => 'Twórz nowe zgłoszenia',
	'Class:MailInboxStandard/Attribute:behavior/Value:update_only' => 'Aktualizuj istniejące zgłoszenia',
	'Class:MailInboxStandard/Attribute:behavior/Value:both' => 'Twórz lub aktualizuj zgłoszenia',

	'Class:MailInboxStandard/Attribute:email_storage' => 'Po przetworzeniu wiadomości e-mail',
	'Class:MailInboxStandard/Attribute:email_storage+' => 'Akcja wykonywana po przetworzeniu wiadomości e-mail. Dla najlepszej wydajności: jeśli pożądana jest archiwizacja, zaleca się przenoszenie pomyślnie przetworzonych wiadomości do innego folderu.',
	'Class:MailInboxStandard/Attribute:email_storage/Value:keep' => 'Zachowaj w tym samym folderze',
	'Class:MailInboxStandard/Attribute:email_storage/Value:delete' => 'Usuń natychmiast',
	'Class:MailInboxStandard/Attribute:email_storage/Value:move' => 'Przenieś do innego folderu',

	'Class:MailInboxStandard/Attribute:target_class' => 'Klasa zgłoszenia',
	'Class:MailInboxStandard/Attribute:target_class/Value:Incident' => 'Incydent',
	'Class:MailInboxStandard/Attribute:target_class/Value:UserRequest' => 'Zgłoszenie użytkownika',
	'Class:MailInboxStandard/Attribute:target_class/Value:Change' => 'Zmiana',
	'Class:MailInboxStandard/Attribute:target_class/Value:Change+' => '',
	'Class:MailInboxStandard/Attribute:target_class/Value:RoutineChange' => 'Zmiana rutynowa',
	'Class:MailInboxStandard/Attribute:target_class/Value:RoutineChange+' => '',
	'Class:MailInboxStandard/Attribute:target_class/Value:NormalChange' => 'Zmiana normalna',
	'Class:MailInboxStandard/Attribute:target_class/Value:NormalChange+' => '',
	'Class:MailInboxStandard/Attribute:target_class/Value:EmergencyChange' => 'Zmiana awaryjna',
	'Class:MailInboxStandard/Attribute:target_class/Value:EmergencyChange+' => '',
	'Class:MailInboxStandard/Attribute:target_class/Value:Problem' => 'Problem',
	'Class:MailInboxStandard/Attribute:target_class/Value:Problem+' => '',
	'Class:MailInboxStandard/Attribute:debug_trace' => 'Ślad debugowania',
	'Class:MailInboxStandard/Attribute:debug_trace+' => '',
	'Class:MailInboxStandard/Attribute:target_folder' => 'Folder docelowy',
	'Class:MailInboxStandard/Attribute:target_folder+' => 'Po przetworzeniu wiadomość e-mail zostanie przeniesiona (protokół IMAP) do tego folderu docelowego. Pamiętaj, aby ustawić opcję „Po przetworzeniu wiadomości e-mail” na „Przenieś do innego folderu”.',

	'Class:MailInboxStandard/Attribute:attcode_description' => 'Atrybut opisu',
	'Class:MailInboxStandard/Attribute:attcode_description+' => 'Kod atrybutu klasy docelowej, który ma otrzymać początkowy opis zgłoszenia. Jeśli pozostanie pusty, używany jest „description”.',
	'Class:MailInboxStandard/Attribute:attcode_caselog' => 'Atrybut dziennika zdarzeń',
	'Class:MailInboxStandard/Attribute:attcode_caselog+' => 'Kod atrybutu klasy docelowej (dziennik zdarzeń), który ma otrzymywać nowe wpisy podczas tworzenia i/lub aktualizacji zgłoszenia. Jeśli pozostanie pusty lub będzie nieprawidłowy, używany jest „public_log”.',
	'Class:MailInboxStandard/Attribute:caselog_entry_on_create' => 'Dodaj wpis w dzienniku zdarzeń przy tworzeniu',
	'Class:MailInboxStandard/Attribute:caselog_entry_on_create+' => 'Określa, czy przy tworzeniu zgłoszenia ma zostać dodany również początkowy wpis w dzienniku zdarzeń (zobacz „Atrybut dziennika zdarzeń”), oprócz opisu.',

	'Class:MailInboxStandard/Attribute:ticket_default_values' => 'Wartości domyślne dla nowego zgłoszenia',
	'Class:MailInboxStandard/Attribute:ticket_default_title' => 'Domyślny tytuł (jeśli temat jest pusty)',
	'Class:MailInboxStandard/Attribute:title_pattern+' => 'Wzorzec do dopasowania w temacie',
	'Class:MailInboxStandard/Attribute:title_pattern' => 'Wzorzec tytułu',
	'Class:MailInboxStandard/Attribute:title_pattern?' => 'Użyj składni PCRE, wraz z początkowym i końcowym ogranicznikiem, aby określić, jak wygląda numer referencyjny zgłoszenia (wzorzec), aby wiadomości e-mail mogły być powiązane ze zgłoszeniami.',
	'MailInbox:TitlePatternWarning' => 'Używaj wyłącznie wzorca, który pasuje do losowego, niemożliwego do odgadnięcia identyfikatora: każdy, kto może wysłać wiadomość na tę skrzynkę i odgadnie pasujący numer referencyjny, może dodać wiadomość do tego zgłoszenia. Kolejny numer, taki jak R-123456, jest przewidywalny.',

	'Class:MailInboxStandard/Attribute:title_pattern_ignore_patterns' => 'Ignoruj wzorce w temacie (wyrażenia regularne, jedno w wierszu)', 
	
	'Class:MailInboxStandard/Attribute:stimuli' => 'Stymulacje do zastosowania przy aktualizacji',
	'Class:MailInboxStandard/Attribute:stimuli+' => 'Zastosuj stymulację, gdy zgłoszenie jest w danym stanie',
	'Class:MailInboxStandard/Attribute:stimuli?' => 'Lista state_code:stimulus_code (po jednym w wierszu) określająca stymulację do zastosowania (tylko po aktualizacji istniejącego zgłoszenia) dla danego stanu zgłoszenia. Jest to przydatne np. do automatycznego przypisania ponownie zgłoszenia w stanie „oczekujące”. Użyj formatu <state_code>:<stimulus_code>',
	'Class:MailInboxStandard/Attribute:ticket_update_values' => 'Wartości dla zaktualizowanego zgłoszenia',
	'Class:MailInboxStandard/Attribute:ticket_update_values+' => 'Wartości stosowane do istniejącego zgłoszenia, gdy jest ono aktualizowane przez przychodzącą wiadomość e-mail (jedna para attcode:value w wierszu). Można używać symboli zastępczych, takich jak $mail->subject$, $sender->name$, $this->ref$ i $current_datetime$.',
	'Class:MailInboxStandard/Attribute:stimuli_on_create' => 'Stymulacje do zastosowania przy tworzeniu',
	'Class:MailInboxStandard/Attribute:stimuli_on_create+' => 'Zastosuj stymulację zaraz po utworzeniu zgłoszenia, gdy jest ono w danym stanie',
	'Class:MailInboxStandard/Attribute:stimuli_on_create?' => 'Lista state_code:stimulus_code (po jednym w wierszu) określająca stymulację do zastosowania (tylko po utworzeniu nowego zgłoszenia) dla danego stanu zgłoszenia. Jest to przydatne np. do automatycznego przypisania nowego zgłoszenia. Użyj formatu <state_code>:<stimulus_code>',
	'MailInbox:Error:StimuliInvalidLine' => '%1$s: wiersz "%2$s" jest nieprawidłowy. Użyj formatu <kod_stanu>:<kod_bodźca>.',
	'MailInbox:Error:StimuliUnknownState' => '%1$s: "%2$s" nie jest stanem klasy docelowej "%3$s". Prawidłowe stany: %4$s.',
	'MailInbox:Error:StimuliUnknownStimulus' => '%1$s: "%2$s" nie jest bodźcem klasy docelowej "%3$s". Prawidłowe bodźce: %4$s.',
	'MailInbox:Error:StimuliNoTransition' => '%1$s: bodziec "%2$s" nie może zostać zastosowany w stanie "%3$s" klasy docelowej "%4$s".',
	'MailInbox:Error:StimuliDuplicateState' => '%1$s: stan "%2$s" został skonfigurowany więcej niż raz.',


	'Class:MailInboxStandard/Attribute:trace' => 'Ślad debugowania',
	'Class:MailInboxStandard/Attribute:trace/Value:yes' => 'Tak',
	'Class:MailInboxStandard/Attribute:trace/Value:no' => 'Nie',
	  
	   
	'Class:MailInboxStandard/Attribute:debug_log' => 'Dziennik debugowania',
	
	'Class:MailInboxStandard/Attribute:error_behavior' => 'Zachowanie w przypadku błędu podczas przetwarzania',
	'Class:MailInboxStandard/Attribute:error_behavior/Value:delete' => 'Usuń wiadomość ze skrzynki pocztowej',
	'Class:MailInboxStandard/Attribute:error_behavior/Value:mark_as_error' => 'Oznacz jako błąd', 
	'Class:MailInboxStandard/Attribute:notify_errors_to' => 'Kontakty do powiadomienia o błędzie',
	'Class:MailInboxStandard/Attribute:notify_errors_to+' => 'Zapytanie OQL zwracające osoby (np. "SELECT Person WHERE email = \'admin@example.com\'"), do których zostaną przekazane wiadomości e-mail z błędem.',
	'Class:MailInboxStandard/Attribute:notify_from' => 'Adres nadawcy wiadomości',
	
	'Class:MailInboxStandard/Attribute:mail_aliases' => 'Aliasy poczty',
	'Class:MailInboxStandard/Attribute:mail_aliases+' => 'Aliasy poczty: jeden w wierszu. Dozwolone są wyrażenia regularne.',

	'Class:MailInboxStandard/Attribute:authentication_results_authserv_id' => 'Zaufany identyfikator serwera Authentication-Results',
	'Class:MailInboxStandard/Attribute:authentication_results_authserv_id+' => 'Nazwa hosta (authserv-id) serwera pocztowego, który faktycznie uwierzytelnia wiadomości przychodzące dla tej skrzynki (np. "mx.google.com"). Po ustawieniu kontrole SPF/DKIM (używane do zaufania adresowi wywołującego) uwzględniają tylko nagłówek „Authentication-Results” dodany przez ten serwer, ignorując każde inne wystąpienie, które w przeciwnym razie mógłby sfałszować nadawca. Pozostaw puste, aby ufać pierwszemu napotkanemu wystąpieniu (poprzednie zachowanie).',

	'Class:MailInboxStandard/Attribute:oauth_provider' => 'Dostawca OAuth',
	'Class:MailInboxStandard/Attribute:oauth_provider+' => '',
	'Class:MailInboxStandard/Attribute:oauth_client_id' => 'Klient OAuth',
	'Class:MailInboxStandard/Attribute:oauth_client_id+' => '',
	
	// Policy: Attachments - Criteria
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_image_min_width' => 'Min. szerokość (px)',
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_image_min_width+' => 'Minimalna szerokość obrazu (px). Musi wynosić co najmniej 1. Zbyt małe obrazy nie będą przetwarzane.',
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_image_max_width' => 'Maks. szerokość (px)',
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_image_max_width+' => 'Maksymalna szerokość obrazu (px). Ustaw 0, aby akceptować dowolną szerokość. Jeśli zainstalowano rozszerzenie php-gd, większe obrazy zostaną przeskalowane. W przeciwnym razie nie będą przetwarzane.',
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_image_min_height' => 'Min. wysokość (px)',
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_image_min_height+' => 'Minimalna wysokość (px). Musi wynosić co najmniej 1.',
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_image_max_height' => 'Maks. wysokość (px)',
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_image_max_height+' => 'Maksymalna wysokość (px). Ustaw 0, aby akceptować dowolną wysokość. Jeśli zainstalowano rozszerzenie php-gd, większe obrazy zostaną przeskalowane. W przeciwnym razie nie będą przetwarzane.',

	'Class:MailInboxStandard/Attribute:step_attachment_criteria_exclude_mimetypes' => 'Wyklucz typy MIME',
	'Class:MailInboxStandard/Attribute:step_attachment_criteria_exclude_mimetypes+' => 'Załączniki tych typów MIME nie będą przetwarzane. Podaj po jednym w wierszu.',
	
	// Sender authentication (SPF/DKIM/DMARC)
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_failures' => 'Wyniki uwierzytelnienia traktowane jako niepowodzenie',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_failures+' => 'Wyniki zgłaszane przez odbierający serwer pocztowy (Authentication-Results), dla których nadawca nie jest zaufany. Po wykryciu któregokolwiek z nich stosowane jest skonfigurowane zachowanie, a żaden późniejszy krok nie ufa adresowi nadawcy (np. przy dopasowywaniu zgłaszającego). Dotyczy tylko sytuacji, gdy ta zasada nie jest nieaktywna.',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_failures/Value:spf_fail' => 'SPF: niepowodzenie',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_failures/Value:spf_softfail' => 'SPF: częściowe niepowodzenie',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_failures/Value:dkim_fail' => 'DKIM: niepowodzenie',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_failures/Value:dkim_softfail' => 'DKIM: częściowe niepowodzenie',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_failures/Value:dkim_permerror' => 'DKIM: błąd trwały',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_failures/Value:dmarc_fail' => 'DMARC: niepowodzenie',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_behavior' => 'Zachowanie w przypadku naruszenia',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_behavior/Value:delete' => 'Usuń wiadomość ze skrzynki pocztowej',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_behavior/Value:do_nothing' => 'Nic nie rób',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_behavior/Value:inactive' => 'Nieaktywne',
	'Class:MailInboxStandard/Attribute:policy_sender_authentication_behavior/Value:mark_as_undesired' => 'Oznacz jako niepożądane / Zachowaj tymczasowo wiadomość e-mail',

	// Policy: mail size too large
	'Class:MailInboxStandard/Attribute:policy_mail_size_too_big_behavior' => 'Zachowanie w przypadku naruszenia',
	'Class:MailInboxStandard/Attribute:policy_mail_size_too_big_behavior/Value:delete' => 'Usuń wiadomość ze skrzynki pocztowej',
	'Class:MailInboxStandard/Attribute:policy_mail_size_too_big_behavior/Value:do_nothing' => 'Nic nie rób',
	'Class:MailInboxStandard/Attribute:policy_mail_size_too_big_behavior/Value:inactive' => 'Nieaktywne',
	'Class:MailInboxStandard/Attribute:policy_mail_size_too_big_behavior/Value:mark_as_undesired' => 'Oznacz jako niepożądane / Zachowaj tymczasowo wiadomość e-mail',
	'Class:MailInboxStandard/Attribute:policy_mail_size_too_big_max_size_MB' => 'Maks. rozmiar (MB)',
	'Error:MailInboxStandard/Attribute:policy_mail_size_too_big_max_size_MB+' => 'Maksymalny rozmiar wiadomości e-mail wraz z załącznikami. Większe wiadomości nie będą przetwarzane. Ustaw 0, aby wyłączyć.',
	'Class:MailInboxStandard/Attribute:policy_attachment_max_size_behavior' => 'Zachowanie w przypadku naruszenia',
	'Class:MailInboxStandard/Attribute:policy_attachment_max_size_behavior/Value:delete' => 'Usuń wiadomość ze skrzynki pocztowej',
	'Class:MailInboxStandard/Attribute:policy_attachment_max_size_behavior/Value:do_nothing' => 'Nic nie rób',
	'Class:MailInboxStandard/Attribute:policy_attachment_max_size_behavior/Value:fallback_ignore_large_attachments' => 'Rozwiązanie zastępcze: ignoruj duże załączniki',
	'Class:MailInboxStandard/Attribute:policy_attachment_max_size_behavior/Value:inactive' => 'Nieaktywne',
	'Class:MailInboxStandard/Attribute:policy_attachment_max_size_behavior/Value:mark_as_undesired' => 'Oznacz jako niepożądane / Zachowaj tymczasowo wiadomość e-mail',
	'Class:MailInboxStandard/Attribute:policy_attachment_max_size_max_size_MB' => 'Maks. rozmiar załącznika (MB)',
	'Class:MailInboxStandard/Attribute:policy_attachment_max_size_max_size_MB+' => 'Maksymalny rozmiar każdego pojedynczego załącznika. Większe załączniki są obsługiwane zgodnie z wybranym zachowaniem. Ustaw 0, aby wyłączyć.',
	
	// Policy: attachment - forbidden MIME type
	'Class:MailInboxStandard/Attribute:policy_attachment_forbidden_mimetype_behavior' => 'Zachowanie w przypadku naruszenia',
	'Class:MailInboxStandard/Attribute:policy_attachment_forbidden_mimetype_behavior/Value:fallback_ignore_forbidden_attachments' => 'Rozwiązanie awaryjne: ignoruj zabronione załączniki',
	'Class:MailInboxStandard/Attribute:policy_attachment_forbidden_mimetype_behavior/Value:delete' => 'Usuń wiadomość ze skrzynki pocztowej',
	'Class:MailInboxStandard/Attribute:policy_attachment_forbidden_mimetype_behavior/Value:do_nothing' => 'Nic nie rób',
	'Class:MailInboxStandard/Attribute:policy_attachment_forbidden_mimetype_behavior/Value:inactive' => 'Nieaktywne',
	'Class:MailInboxStandard/Attribute:policy_attachment_forbidden_mimetype_behavior/Value:mark_as_undesired' => 'Oznacz jako niepożądane / Zachowaj tymczasowo wiadomość e-mail',
	'Class:MailInboxStandard/Attribute:policy_attachment_forbidden_mimetype_mimetypes' => 'Typy MIME (po jednym w wierszu)',
	
	// Policy: no subject
	'Class:MailInboxStandard/Attribute:policy_no_subject_behavior' => 'Zachowanie w przypadku naruszenia',
	'Class:MailInboxStandard/Attribute:policy_no_subject_behavior/Value:fallback_default_subject' => 'Rozwiązanie awaryjne: użyj domyślnego tematu',
	'Class:MailInboxStandard/Attribute:policy_no_subject_behavior/Value:delete' => 'Usuń wiadomość ze skrzynki pocztowej',
	'Class:MailInboxStandard/Attribute:policy_no_subject_behavior/Value:do_nothing' => 'Nic nie rób',
	'Class:MailInboxStandard/Attribute:policy_no_subject_behavior/Value:inactive' => 'Nieaktywne',
	'Class:MailInboxStandard/Attribute:policy_no_subject_behavior/Value:mark_as_undesired' => 'Oznacz jako niepożądane / Zachowaj tymczasowo wiadomość e-mail',
	'Class:MailInboxStandard/Attribute:policy_no_subject_default_value' => 'Domyślny temat',
	
	// Policy: unknown caller
	'Class:MailInboxStandard/Attribute:policy_unknown_caller_behavior' => 'Zachowanie w przypadku naruszenia',
	'Class:MailInboxStandard/Attribute:policy_unknown_caller_behavior/Value:fallback_create_person' => 'Rozwiązanie awaryjne: utwórz osobę',
	'Class:MailInboxStandard/Attribute:policy_unknown_caller_behavior/Value:delete' => 'Usuń wiadomość ze skrzynki pocztowej',
	'Class:MailInboxStandard/Attribute:policy_unknown_caller_behavior/Value:mark_as_undesired' =>  'Oznacz jako niepożądane / Zachowaj tymczasowo wiadomość e-mail',
	'Class:MailInboxStandard/Attribute:policy_unknown_caller_default_values' => 'Wartości domyślne dla nowej osoby (po jednej w wierszu, przykład: org_id:1)',
	
	// Policy: other recipients
	'Class:MailInboxStandard/Attribute:policy_other_recipients_behavior' => 'Zachowanie w przypadku naruszenia',
	'Class:MailInboxStandard/Attribute:policy_other_recipients_behavior/Value:fallback_add_existing_other_contacts' => 'Rozwiązanie awaryjne: powiąż tylko istniejące kontakty',
	'Class:MailInboxStandard/Attribute:policy_other_recipients_behavior/Value:fallback_add_other_contacts' => 'Rozwiązanie awaryjne: zawsze powiąż kontakt, w razie potrzeby utwórz kontakt',
	'Class:MailInboxStandard/Attribute:policy_other_recipients_behavior/Value:fallback_ignore_other_contacts' => 'Rozwiązanie awaryjne: ignoruj wszystkie pozostałe kontakty',
	'Class:MailInboxStandard/Attribute:policy_other_recipients_behavior/Value:delete' => 'Usuń wiadomość ze skrzynki pocztowej',
	'Class:MailInboxStandard/Attribute:policy_other_recipients_behavior/Value:do_nothing' => 'Nic nie rób',
	'Class:MailInboxStandard/Attribute:policy_other_recipients_behavior/Value:inactive' => 'Nieaktywne',
	'Class:MailInboxStandard/Attribute:policy_other_recipients_behavior/Value:mark_as_undesired' => 'Oznacz jako niepożądane / Zachowaj tymczasowo wiadomość e-mail',
	'Class:MailInboxStandard/Attribute:policy_other_recipients_default_values' => 'Wartości domyślne dla nowej osoby (po jednej w wierszu, przykład: org_id:1)',
	
	// Policy: closed ticket
	'Class:MailInboxStandard/Attribute:policy_ticket_closed_behavior' => 'Zachowanie w przypadku naruszenia',
	'Class:MailInboxStandard/Attribute:policy_ticket_closed_behavior+' => 'Wskazówka: domyślnie zamknięte zgłoszenia nie mogą zostać ponownie otwarte. Wymaga to zmian w modelu danych.',
	'Class:MailInboxStandard/Attribute:policy_ticket_closed_behavior/Value:fallback_reopen' => 'Rozwiązanie awaryjne: otwórz zgłoszenie ponownie',
	'Class:MailInboxStandard/Attribute:policy_ticket_closed_behavior/Value:delete' => 'Usuń wiadomość ze skrzynki pocztowej',
	'Class:MailInboxStandard/Attribute:policy_ticket_closed_behavior/Value:do_nothing' => 'Nic nie rób',
	'Class:MailInboxStandard/Attribute:policy_ticket_closed_behavior/Value:inactive' => 'Nieaktywne',
	'Class:MailInboxStandard/Attribute:policy_ticket_closed_behavior/Value:mark_as_undesired' => 'Oznacz jako niepożądane / Zachowaj tymczasowo wiadomość e-mail',
	
	// Policy: resolved ticket
	'Class:MailInboxStandard/Attribute:policy_ticket_resolved_behavior' => 'Zachowanie w przypadku naruszenia',
	'Class:MailInboxStandard/Attribute:policy_ticket_resolved_behavior/Value:fallback_reopen' => 'Rozwiązanie awaryjne: otwórz zgłoszenie ponownie',
	'Class:MailInboxStandard/Attribute:policy_ticket_resolved_behavior/Value:delete' => 'Usuń wiadomość ze skrzynki pocztowej',
	'Class:MailInboxStandard/Attribute:policy_ticket_resolved_behavior/Value:do_nothing' => 'Nic nie rób',
	'Class:MailInboxStandard/Attribute:policy_ticket_resolved_behavior/Value:inactive' => 'Nieaktywne',
	'Class:MailInboxStandard/Attribute:policy_ticket_resolved_behavior/Value:mark_as_undesired' => 'Oznacz jako niepożądane / Zachowaj tymczasowo wiadomość e-mail',
	 
	// Policy: unknown ticket
	'Class:MailInboxStandard/Attribute:policy_ticket_unknown_behavior' => 'Zachowanie w przypadku naruszenia', 
	'Class:MailInboxStandard/Attribute:policy_ticket_unknown_behavior/Value:delete' => 'Usuń wiadomość ze skrzynki pocztowej',
	'Class:MailInboxStandard/Attribute:policy_ticket_unknown_behavior/Value:do_nothing' => 'Nic nie rób',
	'Class:MailInboxStandard/Attribute:policy_ticket_unknown_behavior/Value:inactive' => 'Nieaktywne',
	'Class:MailInboxStandard/Attribute:policy_ticket_unknown_behavior/Value:mark_as_undesired' => 'Oznacz jako niepożądane / Zachowaj tymczasowo wiadomość e-mail',
	
	// Policy: undesired title patterns
	'Class:MailInboxStandard/Attribute:policy_undesired_pattern_behavior' => 'Zachowanie w przypadku naruszenia', 
	'Class:MailInboxStandard/Attribute:policy_undesired_pattern_behavior/Value:delete' => 'Usuń wiadomość ze skrzynki pocztowej',
	'Class:MailInboxStandard/Attribute:policy_undesired_pattern_behavior/Value:do_nothing' => 'Nic nie rób',
	'Class:MailInboxStandard/Attribute:policy_undesired_pattern_behavior/Value:inactive' => 'Nieaktywne',
	'Class:MailInboxStandard/Attribute:policy_undesired_pattern_behavior/Value:mark_as_undesired' => 'Oznacz jako niepożądane / Zachowaj tymczasowo wiadomość e-mail',
	'Class:MailInboxStandard/Attribute:policy_undesired_pattern_patterns' => 'Niepożądane wzorce w temacie (wyrażenia regularne, jedno w wierszu)', 
	
	
	// Policy: remove parts of title
	'Class:MailInboxStandard/Attribute:policy_remove_pattern_behavior' => 'Usuń wzorce z tematu', 
	'Class:MailInboxStandard/Attribute:policy_remove_pattern_behavior/Value:do_nothing' => 'Nic nie rób',
	'Class:MailInboxStandard/Attribute:policy_remove_pattern_behavior/Value:inactive' => 'Nieaktywne',
	'Class:MailInboxStandard/Attribute:policy_remove_pattern_behavior/Value:fallback_remove' => 'Usuń części tematu',
	'Class:MailInboxStandard/Attribute:policy_remove_pattern_patterns' => 'Wzorce do usunięcia z tematu (wyrażenia regularne, jedno w wierszu)', 
	
	// Policy: Caller must be same as original ticket caller
	'Class:MailInboxStandard/Attribute:policy_other_email_caller_than_ticket_caller_behavior' => 'Zachowanie w przypadku naruszenia',
	'Class:MailInboxStandard/Attribute:policy_other_email_caller_than_ticket_caller_behavior/Value:delete' => 'Usuń wiadomość ze skrzynki pocztowej',
	'Class:MailInboxStandard/Attribute:policy_other_email_caller_than_ticket_caller_behavior/Value:do_nothing' => 'Nic nie rób',
	'Class:MailInboxStandard/Attribute:policy_other_email_caller_than_ticket_caller_behavior/Value:inactive' => 'Nieaktywne',
	'Class:MailInboxStandard/Attribute:policy_other_email_caller_than_ticket_caller_behavior/Value:mark_as_undesired' => 'Oznacz jako niepożądane / Zachowaj tymczasowo wiadomość e-mail',
	
	// Policy: Auto reply
	'Class:MailInboxStandard/Attribute:policy_autoreply_behavior' => 'Zachowanie w przypadku naruszenia',
	'Class:MailInboxStandard/Attribute:policy_autoreply_behavior/Value:delete' => 'Usuń wiadomość ze skrzynki pocztowej',
	'Class:MailInboxStandard/Attribute:policy_autoreply_behavior/Value:do_nothing' => 'Nic nie rób',
	'Class:MailInboxStandard/Attribute:policy_autoreply_behavior/Value:inactive' => 'Nieaktywne',
	'Class:MailInboxStandard/Attribute:policy_autoreply_behavior/Value:mark_as_undesired' => 'Oznacz jako niepożądane / Zachowaj tymczasowo wiadomość e-mail',
	
	// Policy: Non Delivery Report
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_behavior' => 'Zachowanie w przypadku naruszenia',
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_behavior/Value:delete' => 'Usuń wiadomość ze skrzynki pocztowej',
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_behavior/Value:do_nothing' => 'Nic nie rób',
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_behavior/Value:inactive' => 'Nieaktywne',
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_behavior/Value:mark_as_undesired' => 'Oznacz jako niepożądane',
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_mark_caller_as_inactive' => 'Oznacz zgłaszającego jako nieaktywnego',
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_mark_caller_as_inactive+' => 'Zgłaszający zostanie oznaczony jako nieaktywny, jeśli niedostarczenie wiadomości wydaje się trwałe i istnieje duża pewność, że adresat nie jest już osiągalny pod tym adresem e-mail.',
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_mark_caller_as_inactive/Value:yes' => 'Tak',
	'Class:MailInboxStandard/Attribute:policy_non_delivery_report_mark_caller_as_inactive/Value:no' => 'Nie',

	// Step: Update caller attributes
	'Class:MailInboxStandard/Attribute:step_update_caller_attributes' => 'Aktualizuj atrybuty zgłaszającego (po jednym w wierszu, przykład: status:active)',
	'Class:MailInboxStandard/Attribute:step_update_caller_attributes+' => 'Stosowane do rekordu Osoby zgłaszającego, gdy pomyślnie przetworzona wiadomość e-mail zostanie dopasowana do istniejącego kontaktu. Pozostaw puste, aby niczego nie aktualizować. W wartościach można używać symboli zastępczych poczty (np. $mail->caller_email$).',

	// Policy: Sender Email Address
	'Class:MailInboxStandard/Attribute:policy_sender_email_address_behavior' => 'Zachowanie w przypadku naruszenia',
	'Class:MailInboxStandard/Attribute:policy_sender_email_address_behavior/Value:delete' => 'Usuń wiadomość ze skrzynki pocztowej',
	'Class:MailInboxStandard/Attribute:policy_sender_email_address_behavior/Value:do_nothing' => 'Nic nie rób',
	'Class:MailInboxStandard/Attribute:policy_sender_email_address_behavior/Value:inactive' => 'Nieaktywne',
	'Class:MailInboxStandard/Attribute:policy_sender_email_address_behavior/Value:mark_as_undesired' => 'Oznacz jako niepożądane',
	'Class:MailInboxStandard/Attribute:policy_sender_email_address_patterns' => 'Wzorce',
	'Class:MailInboxStandard/Attribute:policy_sender_email_address_patterns+' => 'Każda wiadomość e-mail, w której adres nadawcy pasuje do jednego ze zdefiniowanych wyrażeń regularnych (jedno w wierszu), zostanie uznana za naruszenie.',

	
	
	// Headers
	'MailInbox:Server' => 'Konfiguracja skrzynki pocztowej',
	'MailInbox:Server+' => 'Połączenie z serwerem pocztowym. Połączenie jest domyślnie szyfrowane, a certyfikat serwera jest weryfikowany. Wyłączaj weryfikację tylko dla serwera z niezaufanym certyfikatem: dane logowania i treść wiadomości są wtedy narażone na ataki typu man-in-the-middle.',
	'MailInbox:Behavior' => 'Zachowanie dla wiadomości przychodzących',
	'MailInbox:Errors' => 'Wiadomości z błędami',
	'MailInbox:Settings' => 'Ustawienia',

	// Validation messages
	'MailInbox:Error:TargetFolderRequired' => 'Dla aktywnej skrzynki pocztowej należy podać folder docelowy.',
	'MailInbox:Error:CaseLogAttCodeRequired' => 'Kod atrybutu dziennika zdarzeń musi być prawidłowym atrybutem klasy docelowej \'%1$s\'.',
	'MailInbox:Error:DescriptionOrCaseLogAttCodeRequired' => 'Kod atrybutu opisu lub kod atrybutu dziennika zdarzeń musi być prawidłowym atrybutem klasy docelowej \'%1$s\'.',
	'MailInbox:Error:DescriptionAttCodeMustHaveMaxSize' => 'Atrybut opisu \'%1$s\' klasy docelowej \'%2$s\' nie ma maksymalnego rozmiaru i nie może służyć do przechowywania początkowego opisu zgłoszenia.',

	// Steps
	'MailInbox:StepAttachmentCriteria' => 'Obrazy osadzone w wiadomościach e-mail',
	'MailInbox:StepAttachmentCriteria+' => 'Reguły dla obrazów w wiadomościach przychodzących: zbyt małe obrazy (np. logo w podpisie) są ignorowane; zbyt duże obrazy są skalowane, jeśli dostępne jest php-gd.',
	'MailInbox:PolicySenderAuthentication' => 'Uwierzytelnianie nadawcy (SPF/DKIM/DMARC)',
	'MailInbox:PolicySenderAuthentication+' => 'Odmawia zaufania nadawcom na podstawie wyników SPF, DKIM i DMARC zgłaszanych przez odbierający serwer pocztowy. Działa tylko wtedy, gdy ten serwer dodaje nagłówek Authentication-Results.',
	'MailInbox:PolicyMailSize' => 'Rozmiar wiadomości',
	'MailInbox:PolicyMailSize+' => 'Obsługuje wiadomości e-mail (wraz z załącznikami) większe niż maksymalny rozmiar.',
	'MailInbox:PolicyAttachmentMaxSize' => 'Załącznik - maksymalny rozmiar',
	'MailInbox:PolicyAttachmentMaxSize+' => 'Obsługuje wiadomości e-mail z załącznikiem większym niż maksymalny rozmiar.',
	'MailInbox:PolicyAttachmentForbiddenMimeType' => 'Załącznik - zabroniony typ MIME',
	'MailInbox:PolicyAttachmentForbiddenMimeType+' => 'Obsługuje wiadomości z załącznikiem zabronionego typu MIME, na podstawie typu zadeklarowanego i wykrytej zawartości.',
	'MailInbox:PolicyAttachmentIgnoredMimeType' => 'Załącznik - ignorowany typ MIME',
	'MailInbox:PolicyAttachmentIgnoredMimeType+' => 'Załączniki tych typów MIME są pomijane. Sama wiadomość e-mail jest nadal przetwarzana.',
	'MailInbox:PolicyUndesiredPattern' => 'Niepożądane wzorce w tytule',
	'MailInbox:PolicyUndesiredPattern+' => 'Wiadomości, których temat pasuje do jednego z wyrażeń regularnych, są uznawane za niepożądane.',
	'MailInbox:PolicyRemovePattern' => 'Usuń niepożądane wzorce z tytułu',
	'MailInbox:PolicyRemovePattern+' => 'Usuwa fragmenty tematu pasujące do tych wyrażeń regularnych, aby nie trafiły do tytułu zgłoszenia.',
	'MailInbox:PolicyIgnorePattern' => 'Ignoruj niepożądane wzorce w tytule',
	'MailInbox:PolicyIgnorePattern+' => 'Fragmenty tematu pasujące do tych wyrażeń regularnych są ignorowane podczas wyszukiwania numeru referencyjnego zgłoszenia, np. gdy inny dział obsługi używa podobnego numeru.',
	'MailInbox:PolicyResolvedTicket' => 'Rozwiązane zgłoszenia',
	'MailInbox:PolicyResolvedTicket+' => 'Obsługuje odpowiedzi na rozwiązane zgłoszenie: zastosuj zachowanie lub otwórz zgłoszenie ponownie.',
	'MailInbox:PolicyClosedTicket' => 'Zamknięte zgłoszenia',
	'MailInbox:PolicyClosedTicket+' => 'Obsługuje odpowiedzi na zamknięte zgłoszenie. Domyślnie zamknięte zgłoszenia nie mogą zostać ponownie otwarte; wymaga to zmian w modelu danych.',
	'MailInbox:PolicyUnknownTicket' => 'Nieznane zgłoszenia',
	'MailInbox:PolicyUnknownTicket+' => 'Obsługuje wiadomości z numerem referencyjnym zgłoszenia w temacie, który nie odpowiada żadnemu istniejącemu zgłoszeniu.',
	'MailInbox:PolicyNoSubject' => 'Brak tematu',
	'MailInbox:PolicyNoSubject+' => 'Obsługuje wiadomości bez tematu: zastosuj zachowanie lub użyj domyślnego tematu.',
	'MailInbox:PolicyUnknownCaller' => 'Nieznany zgłaszający',
	'MailInbox:PolicyUnknownCaller+' => 'Obsługuje wiadomości od nadawcy, który nie jest znaną osobą: zastosuj zachowanie lub utwórz osobę z wartościami domyślnymi.',
	'MailInbox:PolicyOtherRecipients' => 'Inni odbiorcy podani w Do: lub DW:',
	'MailInbox:PolicyOtherRecipients+' => 'Obsługuje wiadomości z innymi odbiorcami niż ta skrzynka w polach Do: lub DW:. Mogą być zignorowane lub powiązane ze zgłoszeniem (tylko istniejące kontakty lub tworzone w razie potrzeby).',
	'MailInbox:PolicyOtherEmailCallerThanTicketCaller' => 'Ogranicz akceptowane odpowiedzi e-mail do adresu e-mail pierwotnego zgłaszającego',
	'MailInbox:PolicyOtherEmailCallerThanTicketCaller+' => 'Akceptuje odpowiedzi na zgłoszenie tylko od pierwotnego zgłaszającego. Odpowiedzi od innych nadawców są obsługiwane zgodnie z zachowaniem, co pomaga przeciwdziałać sfałszowanym odpowiedziom.',
	'MailInbox:PolicyAutoReply' => 'Automatyczna odpowiedź',
	'MailInbox:PolicyAutoReply+' => 'Obsługuje automatycznie generowane wiadomości, takie jak odpowiedzi o nieobecności, aby uniknąć pętli poczty z innymi systemami.',
	'MailInbox:PolicyNonDeliveryReport' => 'Raporty o niedostarczeniu',
	'MailInbox:PolicyNonDeliveryReport+' => 'Obsługuje raporty o niedostarczeniu (zwroty). Zgłaszający może zostać oznaczony jako nieaktywny, jeśli niepowodzenie wydaje się trwałe.',
	'MailInbox:StepUpdateCallerAttributes' => 'Aktualizuj atrybuty zgłaszającego',
	'MailInbox:StepUpdateCallerAttributes+' => 'Aktualizuje atrybuty osoby zgłaszającego, gdy wiadomość e-mail zostanie dopasowana do istniejącego kontaktu.',
	'MailInbox:PolicySenderEmailAddress' => 'Blokuj nadawców według wzorców adresu e-mail',
	'MailInbox:PolicySenderEmailAddress+' => 'Obsługuje wiadomości, w których adres e-mail nadawcy pasuje do jednego z wyrażeń regularnych.',

	// Validation messages
	'MailInbox:Error:NotifyErrorsToMustTargetContact' => 'Zapytanie wybierające %1$s musi dotyczyć klasy \'Contact\' (lub jej podklasy, takiej jak \'Person\' lub \'Team\'), a nie \'%2$s\'.',
	'Class:TriggerOnMailUpdate/Error:InvalidFilterArgument' => '%1$s: nieobsługiwany argument zapytania \':%2$s\'. Dostępne: :this->(atrybut klasy docelowej), :sender->(atrybut klasy Person), :mail->(jedno z: %3$s), %4$s.',

	'Menu:MailInboxes' => 'Skrzynki odbiorcze wiadomości e-mail',
	'Menu:MailInboxes+' => 'Konfiguracja skrzynek skanowanych w poszukiwaniu przychodzących wiadomości e-mail',
	 
	'MailInboxStandard:DebugTrace' => 'Ślad debugowania',
	'MailInboxStandard:DebugTraceNotActive' => 'Aktywuj ślad debugowania w tej skrzynce, aby zobaczyć szczegółowy dziennik tego, co się dzieje.',
	'MailInboxStandard:DebugTraceAccessDenied' => 'Nie masz uprawnień do wyświetlania śladu debugowania tej skrzynki.',
	
	'MailPolicy:CreateOrUpdateTicket:NoDescriptionProvided' => 'Nie podano opisu',
	
	// OAuth2
	'UI:OAuthEmailSynchro:Wizard:ResultConf:Panel:Title' => 'Utwórz skrzynkę pocztową',
	'UI:OAuthEmailSynchro:Wizard:ResultConf:Panel:Description' => 'Utwórz nową skrzynkę pocztową do pobierania wiadomości od zdalnego dostawcy poczty, używając tego połączenia OAuth jako metody uwierzytelniania',
	'UI:OAuthEmailSynchro:Wizard:ResultConf:Panel:CreateNewMailbox' => 'Utwórz nową skrzynkę pocztową',
	'UI:OAuthEmailSynchro:Error:UnknownVendor' => 'Dostawca OAuth %1$s nie istnieje',
	
	// lnkEmailUidToTicket
	'Class:lnkEmailUidToTicket' => 'Powiązanie UID wiadomości / zgłoszenie',
	'Class:lnkEmailUidToTicket/Attribute:message_uid' => 'UID wiadomości',
	'Class:lnkEmailUidToTicket/Attribute:ticket_id' => 'ID zgłoszenia',
	'Class:lnkEmailUidToTicket/Attribute:mailbox_id' => 'ID skrzynki pocztowej',
	'Class:lnkEmailUidToTicket/UniquenessRule:unique_message_uid_and_mailbox_id_and_ticket_id' => 'Kombinacja ID skrzynki pocztowej, UID wiadomości i ID zgłoszenia musi być unikalna.',
	
	
));
