# Configuration

This document describes most of the settings.
It also contains additional info about the available default steps and policies.

A policy should be interpreted as a 'mail processing step' which may entirely block the processing. 
It can be used to check a condition; but it can also actually perform a step in the ticket creation/update process (for example: matching a caller).

Mailbox settings are mostly similar to [Combodo's original version](https://www.itophub.io/wiki/page?id=extensions%3Aticket-from-email).

One thing is important here: it's actually recommended to set **use_message_id_as_uid** to 'true' in the config file in a lot of cases to avoid duplicates 
(Combodo sets it to 'false' by default but this could be very undesired for IMAP connections!). 
Also make sure the **PHP IMAP extension is enabled**.

Mind that especially when processing lots of new e-mails, it may be important to increase your PHP memory limit!


## Mailbox Configuration

* **Mail Server** 
* **Login**
* **Password** - Warning: just like Combodo's Mail to Ticket Automation, the password is still saved unencrypted!
* **OAuth client** - Only if OAuth is needed. Details: please see [Combodo's documentation on OAuth clients](https://www.itophub.io/wiki/page?id=2_7_0%253Aadmin%253Aoauth).
* **Protocol** - IMAP
* **Port (993 for IMAP)** - often 993 for IMAP.
* **Mailbox folder (for IMAP)** - the folder, for example InboxTest/SomeSubFolder.
* **Mail From Address** - The e-mail address shown as "Sender" for any error/bounce e-mails that are sent
* **Active** - Check mailbox.
* **Simulation mode** - E-mails are processed and traced, but nothing is changed: no tickets, contacts, attachments or references are created or updated, no e-mails are deleted, moved or marked, no replicas are written, and no event triggers or notifications are sent. The outcome that would have happened is traced. Messages are processed again in every run, so turn it off once the configuration is validated.
* **Maximum messages per run** - The maximum number of new messages that is processed per run for this mailbox (default: 0, which means no limit). The remaining messages are processed in the next runs. Messages that were processed before, or that are skipped (error, ignored, undesired), do not count. In simulation mode, the same messages are processed again in every run, so the limit also applies to the simulated messages.
* **Debug trace** - Debug log.
* **Mail Aliases** - One per line. Regex patterns allowed. List each email address (minimum 1)
* **Encryption** - How the connection to the server is secured: SSL/TLS (implicit TLS, usually port 993; default and recommended), STARTTLS (usually port 143) or none. Without encryption, credentials and mail content are sent unprotected.
* **Validate certificate** - Validate the certificate of the server (default: yes). Only disable this for a server with a self-signed or otherwise untrusted certificate: credentials and mail content are then exposed to man-in-the-middle attacks. A warning is written to the log (mailtoticket.log) each time such a mailbox is processed.

## Hints


### Office 365 / OAuth 2.0

* [Combodo's documentation: Configure OAuth2 in iTop](https://www.itophub.io/wiki/page?id=2_7_0%3Aadmin%3Aoauth)
* [Microsoft documentation: Configuration on Azure / Exchange Online](https://docs.microsoft.com/en-us/exchange/client-developer/legacy-protocols/how-to-authenticate-an-imap-pop-smtp-application-by-using-oauth#use-client-credentials-grant-flow-to-authenticate-imap-and-pop-connections)

Advanced scope for the OAuth client should look like this for most use cases (including regular sending using SMTP, which is not used by this extension):

```
https://outlook.office.com/SMTP.Send
https://outlook.office.com/IMAP.AccessAsUser.All
offline_access
```


Known issue:

```
Failed to initialize the mailbox: xxx@xxx.org. Reason: cannot change folder, maybe it does not exist
```

* Verify in Microsoft Entra (Azure) - Apps (the place where you registred the application) whether the 3 APIs mentioned above, are configured for this application.
* Verify if the mailbox user (linked to the OAuth client) needs proper permissions on the mailbox.
* Verify if the mailbox folder name is fully correct. It may appear with a different/localized name in Microsoft Outlook.


### Microsoft Office 365 (Exchange Online)

Enable the account, and set a password if needed.

### GMail - enabling IMAP

* You need to explicitly enable IMAP access for your GMail account.
* Often Google blocks initial requests. You'll receive an e-mail notification from Google in the inbox to address this. 
* It will involve enabling 'less secure access'. It takes some time on Google's end before this is active.

### OAuth 2.0

* Nothing special here, just check .



# Policies 

Policies are mail processing steps that may enforce a rule.  
For instance, a policy could reject messages with an empty subject.

## Basics about policies

Common options are:

| Behavior (on conflict/not compliant with policy) | Effect |
|--------------------------------------------------|--------|
| Delete | The message is deleted from the mailbox. |
| Do nothing | For tests. The policy is processed and might result in some output, without taking further action. |
| Inactive | Contrary to "Do nothing", the policy is not even processed. |
| Mark as undesired | The message is kept, but ignored in future processing. It is deleted after a while. |
| Mark as error | The message is kept. |

Informing the sender (or anyone else) that a message was rejected is no longer a setting of the policy.  
Every policy fires an event when it is violated, and a trigger subscribed to that event can send an e-mail (or do something else).  
See [events and triggers](events%20and%20triggers.md).


## Available placeholders

The actions linked to a trigger (see [events and triggers](events%20and%20triggers.md)) can make use of variables in their subject, body, recipients, ...  
The full list of values per event is documented there.

The following variables are exposed for the e-mail:

* `mail` object.
* `sender` object (Only after the sender was successfully linked to an iTop person).

The `sender` object exposes the attribute values of the person in iTop.  
For example, you can use `$sender->first_name$ $sender->name$` .

The `mail` object is custom.  
You can view the list of available attributes below.  
In the same way, you can use `mail->caller_email` etc.  

```
body_format
body_text
body_text_plain (not a property of Email Message, but gives a version with HTML tags stripped)
caller_email
caller_email_suffix
caller_name
date (formatted as Y-m-d H:i:s)
message_id
recipient
subject
timestamp (the Unix timestamp of "date")
uidl
```

Note: `mail->date` is based on the e-mail's Date header, which is set by the sender.  
For the date or the time only, use the verbs `date_only()` and `time_only()`: `$mail->date_only(date)$` (Y-m-d), `$mail->time_only(date)$` (H:i:s).  
To escape a value for an HTML body, use `html_escape()`: `$mail->html_escape(subject)$`.

The date and time of processing are also available, in iTop's internal formats (so they can be used as values of date/datetime attributes):

* `$current_date$` (Y-m-d)
* `$current_time$` (H:i:s)
* `$current_datetime$` (Y-m-d H:i:s)

In the ticket values (on creation and on update), the ticket itself is available as the `this` object, e.g. `$this->ref$`.  
It refers to the ticket as it is right before the values are applied.


## Trigger "When updated by mail"

For triggers on policy violations, cron tasks, messages, ... see [events and triggers](events%20and%20triggers.md).

The trigger is activated after a ticket has been updated by an incoming e-mail.  
Its notifications can use the following placeholders:

* `this` object: the ticket. Example: `$this->ref$`.
* `sender` object (only after the sender was successfully linked to an iTop person). Example: `$sender->first_name$`.
* `mail` placeholders (see the list above). Example: `$mail->subject$`. These values are HTML-escaped.
* Date/time of processing (see above). Example: `$current_datetime$`.

The **filter** (OQL) of the trigger restricts which tickets activate it.  
The same arguments can be used in this filter (with the raw, unescaped `mail` values). Examples:

```
SELECT UserRequest WHERE caller_id = :sender->id
SELECT UserRequest WHERE agent_id != :sender->id
```

Notes:
* When the sender is unknown, a filter referring to `:sender` does not match.
* Other query arguments are rejected when saving the trigger.


## Behavior on Incoming emails

* **Policy violation behavior** - Only create new tickets, only update existing tickets; or do both.
* **After processing the email** - Options:
  * Delete the e-mail right away. Best for clean-up.
  * Keep the e-mail on the mail server in the same folder. Will slow down processing, as iTop needs to go over each e-mail every time.
  * Move to a different folder. Best for archiving purposes.
* **Ticket Class** - Which ticket class (see iTop data model, usually UserRequest)
* **Default values for new ticket** - Default values for new tickets (see iTop data model, example below).
* **Values for updated ticket** - Values applied to an existing ticket when it is updated by an incoming e-mail (same format as the default values). Example: `last_reply_date:$current_datetime$`.
* **Title Pattern** - Pattern which will be used to match tickets based on a reference. Example: /R-([0-9]{6})/
* **Ignore patterns in subject** - Regex patterns, one per line. To make other patterns ignored while processing/finding related ticket (e.g. another ticket system with IR-123456 numbering).
* **Stimuli to apply on creation** - Applied right after a new ticket has been created. Example: automatically assign a new ticket (new:ev_assign), combined with default values for the team and agent.
* **Stimuli to apply on update** - Applied after an existing ticket has been updated. Example: reopen a ticket which was in a pending state (pending:ev_reopen).
* **Target folder**  
  When enabled (see "After processing the email") and a target folder is specified, processed e-mail messages will be moved to this folder.  
  Use case: useful when the e-mail should be kept (for archive purposes), but the inbox should contain as few e-mails as possible (for performance).
  


```
service_id:1
impact:3
agent_id:395
team_id:2
status:assigned
```	 
	 
## Emails in Error

This handles technical issues with emails; not policy violations.
* **Policy violation behavior**
  * Delete
  * Mark as error
* **Forward emails (in error) To Address**



## Available policies

A list of included policies which have settings that can be edited in the MailBox configuration.  
With some programming skills, it's easy to implement your own policy (see further in this document).  
If it's a common use case, make a pull request to include it.

### Email Size

* Use case: The e-mail size is too big (often related to PHP or MySQL limits).
* **Policy violation behavior**
  * Delete
  * Do nothing
  * Inactive
  * Mark as undesired
* **Max size (MB)** - The default limit is 10 MB.
 
### Attachment - Maximum size

* Use case: Individual attachments that are too large, while the rest of the e-mail is fine.
  Unlike the e-mail size, this considers each attachment on its own.
* **Policy violation behavior**
  * Delete
  * Do nothing
  * Inactive
  * Fallback: ignore large attachments (the message is processed without the offending attachments)
  * Mark as undesired
* **Max size (MB)** - The default limit is 100 MB. Set to 0 to disable.

### Attachment - Forbidden mime types

* Use case: You might not want .exe attachments
* **Policy violation behavior**
  * Delete
  * Do nothing
  * Inactive
  * Fallback: ignore forbidden attachments
  * Mark as undesired
* **MIME Types** - One per line. Example: application/exe
	
### Attachment - image dimensions

* Use case: Ignoring images which are too small (likely part of email signatures) or resize images which are too big. Resizing requires the php-gd extension).
* **Min width**
* **Max width**
* **Min height**
* **Max height**

Only inline images are processed.

If the e-mail points to external images, they are not processed by this policy.
 
### No subject

* Use case: you want to enforce people to at least supply a subject.
* **Policy violation behavior**
  * Delete
  * Do nothing
  * Inactive
  * Fallback: default subject
* **Default subject** - specify a default title. Example: (no subject)
 
### Other e-mail caller than original ticket caller

Recommendation: enable this for security reasons.  
Anyone replying (even by guessing or just going over ticket numbers) to a ticket,  
may trigger a notification with the new log entry to the original ticket caller.
  
* Use case: block others from replying to a ticket.
* **Policy violation behavior**
  * Delete
  * Do nothing
  * Inactive
  * Fallback: default subject
* **Enabled** - yes/no.
 

### Closed tickets

* Use case: despite very clear warnings a ticket has been closed, user still replies.
* **Policy violation behavior**
  * Delete
  * Do nothing
  * Inactive
  * Fallback: reopen ticket
  * Mark as undesired

### Resolved tickets

* Use case: despite very clear warnings a ticket has been resolved, user still replies.
* **Policy violation behavior**
  * Delete
  * Do nothing
  * Inactive
  * Fallback: reopen ticket
  * Mark as undesired
	 
### Unknown tickets

* Use case: if the extension (mis)interprets a pattern similar to the ticket reference pattern in the email subject or header and can't find the ticket.
* **Policy violation behavior**
  * Delete
  * Do nothing
  * Inactive
  * Mark as undesired

### Unknown caller

* Use case: first time caller
* **Policy violation behavior**
  * Delete
  * Do nothing
  * Inactive
  * Fallback: create person (with specified default values)
  * Mark as undesired
* **Default values for new contact** - see example for minimal configuration

```
org_id:1 
first_name:Unknown 
name:Caller
```

( creates a person named 'Unknown Caller', belonging to first organization in iTop)

⚠ You can also use the placeholders such as the caller's name and e-mail in values! (See above: Available placeholders)


	 
### Limit accepted e-mail replies to original ticket caller's e-mail address

* Use case: security measure. Only accept e-mail replies to a ticket if it's from the same e-mail address as the original caller.
  * Limitation: it will still be problematic if the ticket reference pattern is exactly the same!
* **Policy violation behavior**
  * Delete
  * Do nothing
  * Inactive
  * Mark as undesired

### Non Delivery Reports

* Use case: avoid spending time on Non Delivery Reports (Mail Delivery Failure).
* **Policy violation behavior**
  * Delete
  * Do nothing
  * Inactive
  * Mark as undesired
* **Mark caller as inactive**: The caller will be marked as inactive, if the mail delivery failure seems to be permanent and there is high confidence the recipient is no longer reachable through this e-mail address.


### Other recipients specified in To: or CC:

* Use case:
  * If other recipients (To: or CC:) to processed inboxes are allowed, it's likely people will reply to the initial email from the caller. 
  * This would lead to multiple new tickets, since there is no ticket reference in the email header or subject.
* **Policy violation behavior**
  * Delete
  * Do nothing
  * Inactive
  * Fallback: ignore other contacts
  * Fallback: add other contacts, create if necessary
  * Fallback: add other existing contacts
  * Mark as undesired 

The default values work the same as for unknown callers.  

In addition, for each recipient, you can use these:
```
$recipient->email$
$recipient->name$
```

### Auto-replies

* Use case: ignore auto-replies. Auto-replies are detected when there are e-mail headers such as X-Autoreply, X-Autorespond, Precedence: Auto_Reply and Auto-Submitted.
* Hint: this policy does not take subjects such as "Automatic reply:" (or localized variants) into account. This can be enforced using the "Undesired patterns in title" policy.
* **Policy violation behavior**
  * Delete
  * Do nothing
  * Inactive
  * Mark as undesired

### Undesired patterns in title

* Use case: out-of-office or automatic replies such as 'new ticket created' (in another service desk tool), email should NOT be processed
* **Policy violation behavior**
  * Delete
  * Do nothing
  * Inactive
  * Mark as undesired
* **Undesired patterns in subject** - (regex patterns, one per line)

### Patterns to remove from title

* Use case: getting rid of unwanted content in subjects/titles
  * Limitation: it will still be problematic if the ticket reference pattern is exactly the same!
* **Policy violation behavior**
  * Fallback - Remove: it's removed completely in the title, even when viewing in iTop.
  * Do nothing
  * Inactive
* **Patterns to remove from subject** - (regex patterns, one per line)


