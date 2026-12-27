<?php

namespace Combodo\iTop\Extension\EmailSynchro\Service;

use JeffreyBostoenExtensions\MailToTicket\Helper;
use JeffreyBostoenExtensions\MailToTicket\ProcessingHelper;
use CMDBSource;
use DBObjectSearch;
use DBObjectSet;
use DirectoryTree\ImapEngine\Connection\Loggers\LoggerInterface;
use MailInboxBase;
use MetaModel;
use Throwable;

class IMAPEmailLogger implements LoggerInterface {

	public const LOG_CHANNEL = 'IMAP';

	/**
	 * @var MailInboxBase|null The mailbox currently being processed. Log lines are routed through its
	 * own Trace() method, which also feeds that mailbox's own "debug_trace" field, instead of only the
	 * generic application log. The IMAP engine instantiates this logger itself with no constructor
	 * arguments, so IMAPEmailSource hands the mailbox over via this static property.
	 */
	public static ?MailInboxBase $oCurrentMailbox = null;

	/**
	 * @var bool Whether the next "sent" line is expected to itself be a credential: the raw base64
	 * SASL continuation line the client sends after an "AUTHENTICATE" command with no inline argument.
	 * Instance property, not static: the IMAP engine instantiates this logger once per connection, and
	 * this flag must not leak across connections if one is aborted mid-handshake.
	 */
	private bool $bNextSentLineIsCredential = false;

	/**
	 * @var int Number of subsequent "sent" lines still expected to be raw RFC 3501 literal data
	 * (`{<octet-count>}`) belonging to a "LOGIN" command, e.g. `a1 LOGIN {5}` followed by the userid
	 * bytes and then the password bytes as separate continuation lines. LOGIN takes exactly 2
	 * arguments, so this only ever counts down from at most 2.
	 */
	private int $iPendingLoginLiterals = 0;

	/**
	 * @var array<int, bool> Per IMAP UID: whether the message was processed before (it has an EmailReplica).
	 * Filled when the header of the message is received; used for the body as well, which has no Message-ID.
	 * Instance property, as UIDs are only meaningful within one connection.
	 */
	private array $aProcessedBefore = [];

	/**
	 * @var int|null UID of the message requested by the last single-message "UID FETCH" command.
	 */
	private ?int $iLastFetchedUid = null;

	/**
	 * Log when a message is sent.
	 */
	public function sent(string $message): void {
		// - Remember the UID of a single-message fetch: its response does not repeat the UID.
		if(preg_match('/\bUID\s+FETCH\s+(\d+)\s+\(/i', $message, $aMatches)) {
			$this->iLastFetchedUid = (int)$aMatches[1];
		}
		static::Log('IMAP Sent: '.$this->RedactCredentials($message));
	}

	/**
	 * Log when a message is received.
	 *
	 * The header/body data of a message that was processed before (it has an EmailReplica) is not dumped:
	 * such messages are listed again on every run and would otherwise flood the log.
	 */
	public function received(string $message): void {
		static::Log('IMAP Received: '.$this->OmitProcessedMessageData($message));
	}

	/**
	 * Replaces the message data (headers or body) of a FETCH response by a short note if the message was processed before.
	 * New messages, and every other kind of response, are returned unchanged.
	 *
	 * @param string $sResponse Raw response, as received from the IMAP server.
	 * @return string
	 */
	private function OmitProcessedMessageData(string $sResponse) : string {

		// - Only FETCH responses carrying message data (BODY[...]) are of interest. This check is cheap and comes first.
		if(!str_starts_with($sResponse, '*') || !preg_match('/^\*\s+\d+\s+FETCH\s+\(.{0,80}?BODY\s*\[/is', $sResponse)) {
			return $sResponse;
		}

		// - No analysis (and no database query) if the output would not be shown anyway.
		if(!MetaModel::GetModuleSetting('jb-email-synchro', 'debug', false) || static::$oCurrentMailbox === null) {
			return $sResponse;
		}

		// - The UID is only part of the response if it was requested; otherwise, it is the one of the "UID FETCH" command that was just sent.
		if(preg_match('/^\*\s+\d+\s+FETCH\s+\(.{0,80}?\bUID\s+(\d+)/is', $sResponse, $aUidMatches)) {
			$iUid = (int)$aUidMatches[1];
		}
		elseif($this->iLastFetchedUid !== null) {
			$iUid = $this->iLastFetchedUid;
		}
		else {
			return $sResponse;
		}

		$bIsHeader = (preg_match('/^\*\s+\d+\s+FETCH\s+\(.{0,80}?BODY\s*\[HEADER/is', $sResponse) === 1);

		if($bIsHeader) {

			// - Same identifier as MessageHandler::FromMessage() uses for the EmailReplica lookup.
			$sIdentifier = (string)$iUid;
			if(Helper::UseMessageIdAsUid()) {
				$sIdentifier = preg_match('/^Message-ID:\s*(<[^>]*>)/im', $sResponse, $aIdMatches) ? trim($aIdMatches[1], '<>') : '';
			}

			$this->aProcessedBefore[$iUid] = ($sIdentifier !== '') && $this->HasReplica($sIdentifier);

		}

		// - Data of which the header was not seen on this connection (so unknown) is always logged.
		if(!($this->aProcessedBefore[$iUid] ?? false)) {
			return $sResponse;
		}

		return sprintf('* FETCH UID %1$d: %2$s of a message that was processed before is not logged (%3$d bytes).', $iUid, $bIsHeader ? 'header' : 'body', strlen($sResponse));

	}

	/**
	 * Returns whether an EmailReplica exists for the identifier in the mailbox being processed.
	 *
	 * @param string $sIdentifier Message-ID (without angle brackets) or IMAP UID, depending on the configuration.
	 * @return bool
	 */
	private function HasReplica(string $sIdentifier) : bool {

		// - The Message-ID may be stored with or without the angle brackets.
		$aIdentifiers = array_unique([$sIdentifier, '<'.$sIdentifier.'>']);

		try {
			$oSearch = DBObjectSearch::FromOQL('
				SELECT EmailReplica
				WHERE
					uidl IN ('.implode(',', CMDBSource::Quote($aIdentifiers)).')
					AND mailbox_path = '.CMDBSource::Quote(static::$oCurrentMailbox->Get('mailbox')).'
					AND mailbox_id = '.static::$oCurrentMailbox->GetKey()
			);
			return (new DBObjectSet($oSearch))->Count() > 0;
		}
		catch(Throwable $e) {
			// - The log output must never break the processing; the data is simply logged in full.
			return false;
		}

	}

	/**
	 * Routes a log line through the current mailbox's own Trace() method, if known; falls back to the
	 * generic application log otherwise (e.g. if no mailbox was registered before the engine connected).
	 *
	 * @param string $sMessage
	 * @return void
	 */
	private static function Log(string $sMessage) : void {

		if(static::$oCurrentMailbox !== null) {
			static::$oCurrentMailbox->Trace($sMessage);
		}
		else {
			ProcessingHelper::TraceChannel(static::LOG_CHANNEL, $sMessage);
		}

	}

	/**
	 * Redacts credentials from a raw protocol line before it is logged, so mailbox passwords and
	 * OAuth access tokens are never written to iTop's log files when IMAP debug logging is enabled.
	 * Covers both plain "LOGIN user password" authentication and SASL "AUTHENTICATE" exchanges
	 * (e.g. XOAUTH2), whose credential can appear inline or as a separate continuation line.
	 *
	 * @param string $sLine Raw protocol line, as sent to the IMAP server.
	 * @return string
	 */
	private function RedactCredentials(string $sLine) : string {

		// A previous "AUTHENTICATE" command had no inline argument; this line is the raw
		// (base64) credential the client sends once the server replies with a "+" continuation.
		if($this->bNextSentLineIsCredential) {
			$this->bNextSentLineIsCredential = false;
			return '********';
		}

		// A previous "LOGIN" command used RFC 3501 literal syntax (e.g. "a1 LOGIN {5}"); this line
		// is raw literal data (the userid or password itself), possibly followed by another literal
		// spec continuing the same command (e.g. "admin {8}") if more literals remain.
		if($this->iPendingLoginLiterals > 0) {
			$this->iPendingLoginLiterals--;
			if(preg_match('/\{[0-9]+\+?\}\s*$/', $sLine)) {
				$this->iPendingLoginLiterals++;
			}
			return '********';
		}

		// LOGIN command using RFC 3501 literal syntax for one or both arguments, e.g. "a1 LOGIN {5}":
		// the literal data itself follows as separate line(s), handled by the branch above.
		if(preg_match('/^(\S+\s+LOGIN\b)/i', $sLine, $aMatches) && preg_match_all('/\{[0-9]+\+?\}/', $sLine, $aLiterals) > 0) {
			$this->iPendingLoginLiterals = count($aLiterals[0]);
			return $aMatches[1].' ********';
		}

		// LOGIN command: redact the password argument.
		if(preg_match('/^\S+\s+LOGIN\s+\S+\s+/i', $sLine)) {
			return preg_replace('/^(\S+\s+LOGIN\s+\S+\s+).+$/i', '$1"********"', $sLine);
		}

		// AUTHENTICATE with an inline credential (SASL-IR), e.g. "a1 AUTHENTICATE XOAUTH2 <base64>".
		if(preg_match('/^(\S+\s+AUTHENTICATE\s+\S+\s+)\S.*$/i', $sLine, $aMatches)) {
			return $aMatches[1].'********';
		}

		// AUTHENTICATE with no inline argument: the credential follows as a separate line.
		if(preg_match('/^\S+\s+AUTHENTICATE\s+\S+\s*$/i', $sLine)) {
			$this->bNextSentLineIsCredential = true;
			return $sLine;
		}

		return $sLine;

	}

}
