<?php
// Copyright (C) 2019 Combodo SARL
//
//   This program is free software; you can redistribute it and/or modify
//   it under the terms of the GNU Lesser General Public License as published by
//   the Free Software Foundation; version 3 of the License.
//
//   This program is distributed in the hope that it will be useful,
//   but WITHOUT ANY WARRANTY; without even the implied warranty of
//   MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
//   GNU General Public License for more details.
//
//   You should have received a copy of the GNU General Public License
//   along with this program; if not, write to the Free Software
//   Foundation, Inc., 59 Temple Place, Suite 330, Boston, MA  02111-1307  USA
/**
 * @copyright   Copyright (c) 2016-2026 Combodo SARL
 * @license     http://opensource.org/licenses/AGPL-3.0
 */

use Combodo\iTop\Extension\EmailSynchro\Service\IMAPEmailLogger;
use JeffreyBostoenExtensions\MailToTicket\MessageHandler;
use JeffreyBostoenExtensions\MailToTicket\{
	eEvent,
	eNextAction,
	Events,
	ProcessingHelper
};

/**
 * The interface between iBackgroundProcess (generic background tasks for iTop)
 * and the emails processing mechanism based on EmailProcessor
 */
class EmailBackgroundProcess implements iBackgroundProcess {
	protected static $aEmailProcessors = array();
	protected static $sSaveErrorsTo = '';
	protected static $sNotifyErrorsTo = '';
	protected static $sNotifyErrorsFrom = '';
	public static $iMaxEmailSize = 0;
	private $aMessageTrace = array();
	private MessageHandler $oCurrentMessageHandler;
	/**
	 * @var EmailSource
	 */
	private $oCurrentSource;
	
	/**
	 * @var string Message to print before exiting, when the iProcess time limit is exceeded
	 * @since 3.5.3 N°5043
	 */
	const CRON_TIME_LIMIT_REACHED_MESSAGE = 'iProcess time limit exceeded: exiting!';
	
	/**
	 * Activates the given EmailProcessor specified by its class name
	 * @param string $sClassName
	 */
	public static function RegisterEmailProcessor($sClassName) {
		self::$aEmailProcessors[] = $sClassName;
	}
	
	public function __construct() {

		self::$sSaveErrorsTo = MetaModel::GetModuleSetting('jb-email-synchro', 'save_errors_to', '');
		self::$sNotifyErrorsTo = MetaModel::GetModuleSetting('jb-email-synchro', 'notify_errors_to', '');
		self::$sNotifyErrorsFrom = MetaModel::GetModuleSetting('jb-email-synchro', 'notify_errors_from', '');
		$sMaxEmailSize = MetaModel::GetModuleSetting('jb-email-synchro', 'maximum_email_size', '0');
		self::$iMaxEmailSize = utils::ConvertToBytes($sMaxEmailSize);

		
	}

	protected function Trace(string $sText) : void {
		$this->aMessageTrace[] = $sText;
		ProcessingHelper::TraceCron($sText);
	}
	
    /**
     * Tries to set the error message from the $oProcessor. Sets a default error message in case of failure.
     *
     * @param EmailReplica $oEmailReplica
     * @param EmailProcessor $oProcessor
     * @param string $sErrorCode
	 * @param null|RawEmailMessage $oRawEmail
	 *
	 * @throws CoreCannotSaveObjectException
	 * @throws CoreException
	 * @throws CoreUnexpectedValue
     */
	protected function UpdateEmailReplica($oEmailReplica, $oProcessor, $sErrorCode = 'error', $oRawEmail = null) {

		try {

			// - In simulation mode, the replica is not written.
			if(ProcessingHelper::IsSimulation()) {
				$this->Trace('Simulation: the e-mail replica is not updated.');
				return;
			}

			if(is_null($oRawEmail)) {
				$oCurrentSource = $this->oCurrentSource;
				if(isset($oCurrentSource)) {
					$oRawEmail = $oCurrentSource->GetMessage($this->oCurrentMessageHandler);
				}
			}
			
			// Note: originally, the error codes were not translated. But MetaModel::GetAllowedValues_att() returns an array in the form of key/value, where key = attcode and value = localized string.
			if(!in_array($sErrorCode, array_keys(MetaModel::GetAllowedValues_att('EmailReplica', 'status')))) {
				$this->Trace('Unable to set error code to "'.$sErrorCode.'". Fallback to "error".');
				$sErrorCode = 'error';
			}
			$oEmailReplica->Set('status', $sErrorCode);
			
			if(isset($oRawEmail)) {
				$this->SaveEml($oEmailReplica, $oRawEmail);
			}

			$iMaxSize = MetaModel::GetAttributeDef('EmailReplica', 'error_message')->GetMaxSize();
			$sErrorMessage = $oProcessor->GetLastErrorSubject()." - ".$oProcessor->GetLastErrorMessage();
			// - The limit is in bytes; a multibyte character must not be cut in half.
			$sErrorMessage = mb_strcut($sErrorMessage, 0, $iMaxSize, 'UTF-8');
			$oEmailReplica->Set('error_message', $sErrorMessage);

            $sDate = $oEmailReplica->Get('message_date');
            if(empty($sDate)) {
                $oEmailReplica->SetCurrentDate('message_date');
            }
			$oEmailReplica->Set('error_trace', $this->GetMessageTrace());
			
			$oEmailReplica->DBWrite();
		}
		catch (Throwable $e) {
			$this->Trace('Error: ' . $oProcessor->GetLastErrorSubject() . " - " . $oProcessor->GetLastErrorMessage());
			$this->Trace('Email not processed for email replica of uidl "' . $oEmailReplica->Get('uidl') . '" and message_id "' . $oEmailReplica->Get('message_id') . '" : ' . $oProcessor->GetLastErrorSubject() . " - " . $oProcessor->GetLastErrorMessage());

			$sMessage = $e->getMessage();
			if(strlen($sMessage) > 10*1024) {
				$sMessage = "Truncated message: \n".mb_strcut($sMessage, 0, 8*1024, 'UTF-8')."\n[...]\n".mb_strcut($sMessage, strlen($sMessage) - 2*1024, null, 'UTF-8');
			}
			$this->Trace($sMessage);

			if(strpos($e->getMessage(), 'MySQL server has gone away') === false) {
				$oEmailReplica->Set('status', 'error');
				$oEmailReplica->Set('error_message', 'An error occurred during the processing of this email that could not be displayed here. Consult application error log for details.');
				$oEmailReplica->Set('error_trace', '');
				$oEmailReplica->DBWrite();
			}
		}
	}
	public function GetPeriodicity() {	
		return (int)MetaModel::GetModuleSetting('jb-email-synchro', 'periodicity', 30); // seconds
	}

	public function ReportError(string $sSubject, string $sMessage, MessageFromMailbox $oRawEmail) : void {
		if((self::$sNotifyErrorsTo != '') && (self::$sNotifyErrorsFrom != '')) {
			$oRawEmail->SendAsAttachment(self::$sNotifyErrorsTo, self::$sNotifyErrorsFrom, $sSubject, $sMessage);
			//@mail(self::$sNotifyErrorsTo, $sSubject, $sMessage, 'From: '.self::$sNotifyErrorsFrom);
		}
	}
	
	
	public function Process($iTimeLimit) {
		
		$iTotalMessages = 0;
		$iTotalProcessed = 0;
		$iTotalMarkedAsError = 0;
		$iTotalSkippedError = 0;
		$iTotalSkippedIgnored = 0;
		$iTotalSkippedUndesired = 0;
		$iTotalDeleted = 0;
		$iTotalMoved = 0;
        $iTotalUndesired = 0;

		$fStartTime = microtime(true);
		ProcessingHelper::ClearContext();
		Events::ResetSubscriptions();
		Events::FireEvent(eEvent::CRON_TASK_STARTED);

		$this->Trace("-----------------------------------------------------------------------------------------");
		$this->Trace('. '.count(ProcessingHelper::GetAvailableSteps()).' steps to process.');

		$bAbortAllProcessing = false;

		foreach(self::$aEmailProcessors as $sProcessorClass) {

			if($bAbortAllProcessing) {
				break;
			}

			/** @var MailInboxesEmailProcessor $oProcessor */
			$oProcessor = new $sProcessorClass();
			$aSources = $oProcessor->ListEmailSources();
			
			foreach($aSources as $oSource) {

				if($bAbortAllProcessing) {
					break;
				}

				ProcessingHelper::SetMailSource($oSource);

				// Route IMAP protocol trace lines through this specific mailbox's own Trace(), instead of
				// whichever mailbox's connection happened to be established last: IMAPEmailLogger is a
				// static singleton shared across every mailbox connection, only updated when a connection
				// is (re-)established, so it must also be updated here whenever processing switches source.
				IMAPEmailLogger::$oCurrentMailbox = $oProcessor->GetInboxFromSource($oSource);
				ProcessingHelper::ClearMessageState();
				ProcessingHelper::SetMailBox(IMAPEmailLogger::$oCurrentMailbox);

				$this->Trace("-----------------------------------------------------------------------------------------");
				$this->Trace("Processing Message Source: ".$oSource->GetName());
				try {
					$iMsgCount = $oSource->GetMessagesCount();
				}
				catch (Throwable $e) {
					$this->LogProcessException($e, $oSource);
					Events::FireEvent(eEvent::MAILBOX_CONNECTION_FAILED, ['error_message' => $e->getMessage()]);
					$oSource->Disconnect();
					continue;
				}
				$this->Trace("GetMessagesCount returned: $iMsgCount");
				Events::FireEvent(eEvent::MAILBOX_STARTED, ['message_count' => $iMsgCount]);
				
				

				if($iMsgCount != 0) {

					/** @var MailInboxBase $oInbox Mail inbox */
					$oInbox = $oProcessor->GetInboxFromSource($oSource);

					ProcessingHelper::SetMailBox($oInbox);

					// - In simulation mode, everything is processed and traced, but nothing is changed.
					$bSimulation = ProcessingHelper::IsSimulation();
					if($bSimulation) {
						$this->Trace('Simulation mode: nothing will be changed for this mailbox.');
					}

					// - The listing is read lazily, in batches: the replicas are looked up and the messages are processed batch by batch.
					//   Because the entire listing is not available at once, replicas which are no longer seen are cleaned up afterwards,
					//   but only when the entire listing has been read (see $bListingComplete).
					/** @var string $sRunStart Start of the processing of this mailbox. Replicas seen during this run get a more recent 'last_seen' value. */
					$sRunStart = date('Y-m-d H:i:s');
					/** @var bool $bListingComplete Whether all messages of the listing were reached. */
					$bListingComplete = true;
					/** @var int $iListedMessages The number of messages that was listed. */
					$iListedMessages = 0;
					/** @var bool $bInBatch Whether a batch is being handled (as opposed to a batch being read from the mail server). */
					$bInBatch = false;
					/** @var int $iMaxMessages The maximum number of new messages to process per run for this mailbox. 0 means no limit. */
					$iMaxMessages = max(0, (int)$oInbox->Get('max_messages_per_run'));
					/** @var int $iMailboxProcessed The number of new messages processed during this run for this mailbox. */
					$iMailboxProcessed = 0;
					/** @var bool $bMaxMessagesReached Whether the maximum number of messages per run was reached. */
					$bMaxMessagesReached = false;
					/** @var int $iBatchSize The number of messages that is read from the mail server at once. */
					$iBatchSize = max(1, (int)MetaModel::GetModuleSetting('jb-email-synchro', 'listing_batch_size', 100));

					try {

						/** @var MessageHandler[] $aBatch */
						foreach($oSource->IterateListing($iBatchSize) as $aBatch) {

							$bInBatch = true;
							$iListedMessages += count($aBatch);

							// - The batches are already ordered from oldest to newest by the source (server-side sort, or sorted in the source itself).

							// Get the corresponding EmailReplica object for each message
							$aInternalIdentifiers = [];

							// Gets all UIDLs to identify EmailReplicas in iTop.
							/** @var MessageHandler $oMsgHandler */
							foreach($aBatch as $oMsgHandler) {

								$aInternalIdentifiers[] = $oMsgHandler->GetInternalIdentifier();

							}

							$aReplicas = [];

							if($aInternalIdentifiers !== []) {

								$sOQL = '
									SELECT EmailReplica
									WHERE
										uidl IN (' . implode(',', CMDBSource::Quote($aInternalIdentifiers)) . ')
										AND mailbox_path = ' . CMDBSource::Quote($oInbox->Get('mailbox')).'
										AND mailbox_id = '.$oInbox->GetKey();

								$this->Trace("Searching EmailReplicas: '$sOQL'");
								$oReplicaSet = new DBObjectSet(DBObjectSearch::FromOQL($sOQL));

								/** @var EmailReplica $oReplica */
								while($oReplica = $oReplicaSet->Fetch()) {
									$aReplicas[$oReplica->Get('uidl')] = $oReplica;
								}

							}

							// Processes the actual messages in the correct order
							/** @var int $iMessage Due to sorting above with uasort(), the array keys might have changed from e.g. 0, 1, 2  to 0, 2, 1 **/
							/** @var MessageHandler $oMsgHandler */
							foreach($aBatch as $iMessage => $oMsgHandler) {

								$oEmailReplica = null;

								ProcessingHelper::SetMessageHandler($oMsgHandler);

								// - New e-mail; this no ticket object.
								ProcessingHelper::SetTicket(null);
						
								// N°3218 initialize a new CMDBChange for each message
								// we cannot use \CMDBObject::SetCurrentChange($oChange) as this would force to persist our change for each message
								// even if no CMDBChangeOp is created during the message processing !
								// By doing so we lose the ability to set the CMDBChange date
								CMDBObject::SetCurrentChange(null);
								CMDBObject::SetTrackInfo('Mail to ticket automation (background process)');
								// Important: Don't use the \Combodo\iTop\Core\CMDBChange\CMDBChangeOrigin::EMAIL_PROCESSING yet, as it is only available in iTop 3.0+
								CMDBObject::SetTrackOrigin('email-processing');
						
								$bMessageEvents = false;
						
								try {
							
									$this->InitMessageTrace($oSource, $oMsgHandler);
							
									$iTotalMessages++;

									$sUIDL = $oMsgHandler->GetInternalIdentifier();

									/** @var EmailReplica|null $oEmailReplica */
									$oEmailReplica = $aReplicas[$sUIDL] ?? null;
							
									if($oEmailReplica === null) {
								
										$this->Trace("\nDispatching new message: uidl=$sUIDL index=$iMessage");
										// Create a replica to keep track that we've processed this email
										$oEmailReplica = new EmailReplica();
										$oEmailReplica->Set('mailbox_id', $oInbox->GetKey());
										$oEmailReplica->Set('uidl', $sUIDL);
										$oEmailReplica->Set('mailbox_path', $oInbox->Get('mailbox')); // This is *still* here, in case the folder setting got updated on the mailbox (same ID).
										$oEmailReplica->Set('message_id', $iMessage); // This will be set to the actual Message-ID/UIDL in ProcessMessage().
										$oEmailReplica->Set('last_seen', date('Y-m-d H:i:s'));
								
										// Initialize e-mail for which there is currently no replica (yet, or anymore).
										if(!$bSimulation && !$oMsgHandler->InitMessage()) {
											$this->Trace("Failed to initialize message: uidl=$sUIDL index=$iMessage. The 'marked for removal' IMAP flag (if any) may not have been cleared.");
										}
								
									}
									else {
								
										if($oEmailReplica->Get('status') === 'error') {
											$this->Trace("\nSkipping old (already processed) message: uidl=$sUIDL index=$iMessage marked as 'error'");
											$iTotalSkippedError++;
											continue;
										}
										elseif($oEmailReplica->Get('status') === 'ignored') {
											$this->Trace("\nSkipping old (already processed) message: uidl=$sUIDL index=$iMessage marked as 'ignored'");
											$iTotalSkippedIgnored++;
											continue;
										}
										elseif($oEmailReplica->Get('status') === 'undesired') {
											if($bSimulation) {
												$this->Trace("Simulation: undesired message: uidl=$sUIDL index=$iMessage. It is not purged.");
												$iTotalSkippedUndesired++;
												continue;
											}
											$this->Trace("\nUndesired message: uidl=$sUIDL index=$iMessage");
											$iDelay = MetaModel::GetModuleSetting('jb-email-synchro', 'undesired_purge_delay', 7) * 86400;
											if($iDelay > 0) {
												$sDate = $oEmailReplica->Get('message_date');
												$oDate = DateTime::createFromFormat('Y-m-d H:i:s', $sDate);
												if($oDate !== false) {
													$iDate = $oDate->getTimestamp();
													$iDelay -= time() - $iDate;
												}
												else {
													// No usable message_date to measure elapsed time against: back-fill it
													// with the current time so the delay can start decaying from the next
													// run onward, instead of being recomputed from the full configured
													// delay indefinitely (which would stall the purge forever).
													$oEmailReplica->SetCurrentDate('message_date');
													$oEmailReplica->DBWrite();
												}
											}
											if($iDelay <= 0) {
												$iDelay = MetaModel::GetModuleSetting('jb-email-synchro', 'undesired_purge_delay', 7);
												$this->Trace("\nDeleting undesired message (replica kept for the retention sweep) due to purge delay threshold ({$iDelay}): uidl={$sUIDL} index={$iMessage}");
												$bDeleted = $oMsgHandler->DeleteMessage();
												$this->Trace('DeleteMessage() returned '.($bDeleted ? 'true' : 'false'));
												if($bDeleted) {
													$iTotalDeleted++;
													Events::FireEvent(eEvent::MESSAGE_DELETED, ['reason' => 'The undesired message exceeded the purge delay.']);
												}
												if(!$oEmailReplica->IsNew()) {
												   $aReplicas[$sUIDL] = $oEmailReplica;
												}
												continue;
											}
											$iTotalSkippedUndesired++;
											continue;
										}
										else {
											$this->Trace("\nDispatching old (already read) message: uidl={$sUIDL} index={$iMessage}");						
										}
									}
							
									$eAction = ProcessingHelper::DispatchEmail($oEmailReplica);

									// - Only a message that would be processed is simulated.
									if($bSimulation && $eAction !== eNextAction::PROCESS_MESSAGE) {
										$this->Trace("Simulation: uidl={$sUIDL} index={$iMessage}: the action would be {$eAction->name}.");
										continue;
									}

									// - Only messages that are actually handled are reported; not the old ones that are skipped each run.
									$bMessageEvents = !in_array($eAction, [eNextAction::NO_ACTION], true);
									if($bMessageEvents) {
										Events::FireEvent(eEvent::MESSAGE_STARTED);
									}
					
									switch($eAction) {
								
										case eNextAction::MARK_MESSAGE_AS_ERROR:
											$iTotalMarkedAsError++;
											$this->Trace("Marking the message (and replica): uidl={$sUIDL} index={$iMessage} as in error.");
											$this->UpdateEmailReplica($oEmailReplica, $oProcessor);
											Events::FireEvent(eEvent::MESSAGE_MARKED_ERROR);
											break;
								
										case eNextAction::DELETE_MESSAGE:
											$this->Trace("Deleting message (replica kept for the retention sweep): uidl={$sUIDL} index={$iMessage}");
											$bDeleted = $oMsgHandler->DeleteMessage();
											$this->Trace('DeleteMessage() returned '.($bDeleted ? 'true' : 'false'));
											if($bDeleted) {
												$iTotalDeleted++;
												Events::FireEvent(eEvent::MESSAGE_DELETED, ['reason' => 'The message has no (valid) ticket anymore.']);
											}
											if(!$oEmailReplica->IsNew()) {
												$aReplicas[$sUIDL] = $oEmailReplica;
											}
											break;
								
										case eNextAction::PROCESS_MESSAGE:
								
											$iTotalProcessed++;
											$iMailboxProcessed++;
											if($oEmailReplica->IsNew()) {
												$this->Trace("Processing new message: {$sUIDL}");
											}
											else {
												$this->Trace("Processing old (already read) message: {$sUIDL}");
											}
			
			
											$oRawEmail = $oSource->GetMessage($oMsgHandler);

											// The message could not be fetched.
											if(is_null($oRawEmail)) {

												// - GetMessage() returns null both when this one message is broken and when the whole connection dropped.
												//   A cheap call on the same connection (the message count) tells them apart: when it fails, the connection is dead.
												//   Marking every remaining message as error would then be wrong, so the rest of this mailbox is skipped.
												//   Only this mailbox is skipped: every other configured mailbox still deserves a chance in this cron run.
												try {
													$oSource->GetMessagesCount();
												}
												catch(Throwable $e) {
													$this->Trace("Could not get message (raw email): {$sUIDL}. Skipping the rest of this mailbox due to an IMAP error: ".$e->getMessage());
													Events::FireEvent(eEvent::MAILBOX_CONNECTION_FAILED, ['error_message' => $e->getMessage()]);
													$oSource->Disconnect();
													continue 4;
												}

												// - The connection works: this message is the problem. It is marked as error, so it does not block the other messages in every run.
												$iTotalMarkedAsError++;
												$this->Trace("Could not get message (raw email): {$sUIDL}. The connection still works; marking the message (and replica) as in error.");
												$oProcessor->SetLastError("Failed to fetch the message ({$sUIDL})", 'The message could not be fetched from the mailbox.');
												$this->UpdateEmailReplica($oEmailReplica, $oProcessor);
												$aReplicas[$sUIDL] = $oEmailReplica;
												Events::FireEvent(eEvent::MESSAGE_MARKED_ERROR, ['reason' => 'The message could not be fetched.']);
												break;

											}


											$oEmail = $oRawEmail->Decode($oSource->GetPartsOrder());
											ProcessingHelper::SetMail($oEmail);
									
											// Checks for valid caller (name, email), UIDL and attachments
											if(!$oEmail->IsValid()) {

												$eNextAction = $oProcessor->OnDecodeError($oSource, $sUIDL, $oEmail, $oRawEmail);
												Events::FireEvent(eEvent::MESSAGE_DECODE_FAILED, ['invalid_reasons' => implode(', ', $oEmail->GetInvalidReasons())]);
												$this->FireOutcomeEvent($eNextAction);

												if($bSimulation) {
													$this->Trace("Simulation: uidl={$sUIDL} index={$iMessage}: the action would be {$eNextAction->name}.");
													$eNextAction = eNextAction::SKIP_FOR_NOW;
												}

												switch($eNextAction) {
													case eNextAction::MARK_MESSAGE_AS_ERROR:
														$iTotalMarkedAsError++;
														$this->Trace("Failed to decode the message, marking the message (and replica): uidl={$sUIDL} index={$iMessage} as in error.");
														$this->UpdateEmailReplica($oEmailReplica, $oProcessor);
														$aReplicas[$sUIDL] = $oEmailReplica; // Remember this new replica, don't delete it later as "unused"
														break;
								
													case eNextAction::DELETE_MESSAGE:
														$this->Trace("Failed to decode the message, deleting it (and its replica): {$sUIDL}");
														if($oMsgHandler->DeleteMessage()) {
															$iTotalDeleted++;
														}
														else {
															$this->Trace("Failed to delete the message: {$sUIDL}");
														}
														if(!$oEmailReplica->IsNew()) {
															$aReplicas[$sUIDL] = $oEmailReplica;
														}
												}
											}
									 
											else {

												$eNextAction = $oProcessor->ProcessMessage($oSource, $iMessage, $oEmail, $oEmailReplica);									  
												$this->FireOutcomeEvent($eNextAction);
												$this->Trace("EmailReplica ID after ProcessMessage(): ".$oEmailReplica->GetKey());
						
												if($bSimulation) {
													$this->Trace("Simulation: uidl={$sUIDL} index={$iMessage}: the action would be {$eNextAction->name}.");
													$eNextAction = eNextAction::SKIP_FOR_NOW;
												}

												switch($eNextAction) {
											
													case eNextAction::MARK_MESSAGE_AS_ERROR:

														$iTotalMarkedAsError++;
														$this->Trace("Marking the valid message (and replica): uidl={$sUIDL} index={$iMessage} as in error.");
														$this->UpdateEmailReplica($oEmailReplica, $oProcessor);							
														$aReplicas[$sUIDL] = $oEmailReplica; // Remember this new replica, don't delete it later as "unused"
														break;
	 
													case eNextAction::MARK_MESSAGE_AS_UNDESIRED:

														$iTotalUndesired++;
														$this->Trace("Marking the message (and replica): uidl={$sUIDL} index={$iMessage} as undesired.");
														$this->UpdateEmailReplica($oEmailReplica, $oProcessor, 'undesired');
														$aReplicas[$sUIDL] = $oEmailReplica; // Remember this new replica, don't delete it later as "unused"
														break;
	 
													case eNextAction::DELETE_MESSAGE:

														$this->Trace("Deleting message (marked as DELETE_MESSAGE) (but not replica): {$sUIDL}");
														if($oMsgHandler->DeleteMessage()) {
															$iTotalDeleted++;
														}
														else {
															$this->Trace("Failed to delete the message: {$sUIDL}");
														}
														if(!$oEmailReplica->IsNew()) { 
															$aReplicas[$sUIDL] = $oEmailReplica;
														}
														break;
											
													case eNextAction::MOVE_MESSAGE:

														$iTotalMoved++;
														$this->Trace("Move message (and replica): $sUIDL / index $iMessage");
														$bMoved = false;
														try {
															$sTargetFolder = $oInbox->Get('target_folder');
															$bMoved = (bool) $oSource->MoveMessage($oMsgHandler, $sTargetFolder);
														}
														catch(Throwable $e) {
															$this->Trace("Unable to move message: ".$e->getMessage());
														}
														if($bMoved) {
															// Persist the replica even for a brand-new message: the moved
															// message still physically exists (just in another folder), so
															// without a replica row, a mailbox config also watching the
															// target folder would see it as unprocessed and could create a
															// duplicate ticket for it.
															$this->UpdateEmailReplica($oEmailReplica, $oProcessor, 'ok', $oRawEmail);
															Events::FireEvent(eEvent::MESSAGE_MOVED, ['target_folder' => $sTargetFolder]);
														}
														else {
															// The move didn't actually happen: don't mark the replica 'ok',
															// that would claim success for a message that's still sitting
															// unmoved in its original folder.
															$this->Trace("Move failed; marking the message (and replica) as in error instead of 'ok'.");
															$this->UpdateEmailReplica($oEmailReplica, $oProcessor);
															Events::FireEvent(eEvent::MESSAGE_MARKED_ERROR, ['reason' => 'The message could not be moved.']);
														}
														$aReplicas[$sUIDL] = $oEmailReplica;
														break;
											
													// @todo Seems to be unused in this fork. Clean up?
													case eNextAction::PROCESS_ERROR:
											
														$sSubject = $oProcessor->GetLastErrorSubject();
														$sMessage = $oProcessor->GetLastErrorMessage();
														EmailBackgroundProcess::ReportError($sSubject, $sMessage, $oRawEmail);
														$this->Trace("Deleting message (but not replica) due to process error: {$sUIDL}");
														if($oMsgHandler->DeleteMessage()) {
															$iTotalDeleted++;
														}
														else {
															$this->Trace("Failed to delete the message: {$sUIDL}");
														}
														if(!$oEmailReplica->IsNew()) {								
															$aReplicas[$sUIDL] = $oEmailReplica;
														}
														break;
			
											
												
													case eNextAction::SKIP_FOR_NOW:
											
														// Keep an already-persisted replica's existing row untouched: deleting it
														// here would make the still-present message look brand new on the next
														// poll (and could result in a duplicate ticket) instead of genuinely skipped.
														$this->Trace('Skip for now.');
														if(!$oEmailReplica->IsNew()) {
															$aReplicas[$sUIDL] = $oEmailReplica;
														}
														break 2;
												
													case eNextAction::ABORT_ALL_FURTHER_PROCESSING:

														// Keep an already-persisted replica's existing row untouched: deleting it
														// here would make the still-present message look brand new on the next
														// poll (and could result in a duplicate ticket) instead of genuinely skipped.
														$this->Trace('Abort all further processing.');
														if(!$oEmailReplica->IsNew()) {
															$aReplicas[$sUIDL] = $oEmailReplica;
														}
														$bAbortAllProcessing = true;
														break 3;
												
													default:
													case eNextAction::NO_ACTION:
											
														$this->Trace("No more action for EmailReplica ID: ".$oEmailReplica->GetKey());
														$this->UpdateEmailReplica($oEmailReplica, $oProcessor, 'ok', $oRawEmail);
														$aReplicas[$sUIDL] = $oEmailReplica; // Remember this new replica, don't delete it later as "unused"
														break;
												
												}

											}
									

											break;
					
										case eNextAction::NO_ACTION:
										default:
											$this->Trace("No action for message (and replica): {$sUIDL}");
											$aReplicas[$sUIDL] = $oEmailReplica; // Remember this new replica, don't delete it later as "unused"
											break;
									
									}

									if(time() > $iTimeLimit) {
								
										$this->Trace(self::CRON_TIME_LIMIT_REACHED_MESSAGE);
										break; // We'll do the rest later

									}

									if($iMaxMessages > 0 && $iMailboxProcessed >= $iMaxMessages) {

										$this->Trace("Maximum number of messages per run ({$iMaxMessages}) reached for this mailbox: the rest is processed later.");
										$bMaxMessagesReached = true;
										break; // We'll do the rest later

									}

							
							
								}
								catch(Throwable $e) {

									Events::FireEvent(eEvent::ERROR_PROCESSING, ['error_code' => get_class($e), 'error_message' => $e->getMessage()]);

									if(!empty($oEmailReplica)) {
										$this->Trace($e->getMessage());
										$this->UpdateEmailReplica($oEmailReplica, $oProcessor);
									}

									$this->LogProcessException($e, $oSource);

									// Don't let one message's failure abort the entire cron run: move on to the next
									// message. The mailbox's IMAP connection is still valid and reused by the rest of
									// this foreach, so it's not disconnected here (unlike the IMAP-error path above).
									continue;
								}
								finally {

									if($bMessageEvents) {
										Events::FireEvent(eEvent::MESSAGE_FINISHED);
									}
									ProcessingHelper::ClearMessageState();

								}
						
							}

							// - Remember last seen in order to not delete message because the IMAP connection failed only briefly. Occurs often with Microsoft Exchange Online.
							foreach($aReplicas as $oUsedReplica) {
								if(!$bSimulation && is_object($oUsedReplica) && ($oUsedReplica->GetKey() != null)) {
									$oUsedReplica->Set('last_seen', date('Y-m-d H:i:s'));
									$oUsedReplica->DBUpdate();
								}
							}

							if($bAbortAllProcessing || $bMaxMessagesReached || time() > $iTimeLimit) {
								// The rest of the messages is processed later: not all messages of the listing were reached.
								$bListingComplete = false;
								break;
							}

							$bInBatch = false;

						}

					}
					catch (Throwable $e) {

						// - A failure while handling a batch (e.g. looking up the replicas) is not a connection problem.
						//   Either way, only this mailbox is abandoned: the other mailboxes still get their turn in this run.
						$this->LogProcessException($e, $oSource);
						if($bInBatch) {
							Events::FireEvent(eEvent::ERROR_PROCESSING, ['error_code' => get_class($e), 'error_message' => $e->getMessage()]);
						}
						else {
							Events::FireEvent(eEvent::MAILBOX_CONNECTION_FAILED, ['error_message' => $e->getMessage()]);
						}
						ProcessingHelper::ClearMessageState();
						Events::FireEvent(eEvent::MAILBOX_FINISHED);
						$oSource->Disconnect();
						continue;

					}

					if($iListedMessages === 0) {
						$this->Trace("Unexpected: listing of e-mail messages returned 0 messages.");
						Events::FireEvent(eEvent::MAILBOX_FINISHED);
						$oSource->Disconnect();
						continue;
					}

					if(time() > $iTimeLimit) {
						// Process the other e-mails later

						break;
					}

					if($bListingComplete && $oSource->HasUnreadableMessages()) {

						// - Messages that exist on the server but could not be read have no known identifier: their replicas can not be refreshed.
						//   Cleaning up now could remove the replica of a message that is still in the mailbox.
						$bListingComplete = false;
						$this->Trace('Some messages of the listing could not be read.');

					}

					if($bListingComplete) {

						// Clean up the unused replicas for this mailbox configuration.
						// - Replicas which were seen during this run have a 'last_seen' value of at least the start of this run.
						$iRetentionPeriod = MetaModel::GetModuleSetting('jb-email-synchro', 'retention_period', 24);
						$sOQL = "SELECT EmailReplica ".
							" WHERE mailbox_path = " . CMDBSource::Quote($oInbox->Get('mailbox')) .
							" AND mailbox_id = ".$oInbox->GetKey().
							" AND last_seen < ".CMDBSource::Quote($sRunStart).
							" AND last_seen < DATE_SUB(NOW(), INTERVAL ".$iRetentionPeriod." HOUR)";
						$this->Trace("Searching for unused EmailReplicas: {$sOQL}");
						$oUnusedReplicaSet = new DBObjectSet(DBObjectSearch::FromOQL($sOQL));
						$oUnusedReplicaSet->OptimizeColumnLoad(['EmailReplica' => ['uidl']]);
						while(!$bSimulation && ($oReplica = $oUnusedReplicaSet->Fetch())) {
							// Replica not used for at least N days
							$this->Trace("Deleting unused EmailReplica since ".$iRetentionPeriod." hours (#".$oReplica->GetKey()."), UIDL: ".$oReplica->Get('uidl'));
							$oReplica->DBDelete();

							if (time() > $iTimeLimit)  {

								$this->Trace(self::CRON_TIME_LIMIT_REACHED_MESSAGE);
								break; // We'll do the rest later

							}
						}

					}
					else {
						$this->Trace('Not all messages of the listing were reached: unused replicas are not cleaned up during this run.');
					}

				}
				ProcessingHelper::ClearMessageState();
				Events::FireEvent(eEvent::MAILBOX_FINISHED);
				$oSource->Disconnect();
			}
			if (time() > $iTimeLimit) {
				
				$this->Trace(self::CRON_TIME_LIMIT_REACHED_MESSAGE);
				break; // We'll do the rest later
				
			}
		}
		ProcessingHelper::ClearContext();
		Events::FireEvent(eEvent::CRON_TASK_FINISHED, [
			'message_count' => $iTotalMessages,
			'processed_count' => $iTotalProcessed,
			'deleted_count' => $iTotalDeleted,
			'moved_count' => $iTotalMoved,
			'marked_as_error_count' => $iTotalMarkedAsError,
			'undesired_count' => $iTotalUndesired,
			'skipped_count' => $iTotalSkippedError + $iTotalSkippedIgnored + $iTotalSkippedUndesired,
			'duration_seconds' => round(microtime(true) - $fStartTime, 2),
		]);

		return "Message(s) read: $iTotalMessages, message(s) skipped: $iTotalSkippedError in error / $iTotalSkippedIgnored ignored / $iTotalSkippedUndesired undesired, message(s) processed: $iTotalProcessed, message(s) deleted: $iTotalDeleted, message(s) marked as error: $iTotalMarkedAsError, undesired message(s): $iTotalUndesired, message(s) moved: $iTotalMoved";
	}
	
	/**
	 * @param \Exception $e
	 * @param \EmailSource $oSource
	 *
	 * @return void
	 *
	 * @since 3.6.1 N°5633 Method creation
	 */
	protected function LogProcessException($e, $oSource) {
		
		$sExceptionMessage = $e->getMessage();
		$sSourceId = $oSource->GetSourceId();
		$sSimpleErrorMessage = __CLASS__.': an exception occurred when reading content for mailbox: '.$e->getMessage();

		// MailInboxStandard
		$sMailboxId = $oSource->GetToken(); // see init in \MailInboxeseEmailProcessor::ListEmailSources
		/** @var MailInboxStandard $oMailbox */
		try {
			$oMailbox = MetaModel::GetObject(MailInboxStandard::class, $sMailboxId, false);
		}
		catch (ArchivedObjectException $e) { // cannot group exceptions before PHP 7.1.0 (see https://www.php.net/manual/en/language.exceptions.php)
			$oMailbox = null;
		}
		catch (CoreException $e) {
			$oMailbox = null;
		}
		
		$sDetailedErrorMessage = $sSimpleErrorMessage;
		
		if(is_null($oMailbox) == true) {
			$sDetailedErrorMessage .= " `{$sSourceId}`: {$sExceptionMessage}";
		}
		else {

			/** @var MailInboxStandard $oMailbox */
			$oMailbox->Trace($sSimpleErrorMessage);

			try {
				$sMailboxName = $oMailbox->GetName();
			}
			catch (CoreException $e) {
				// shouldn't happen, but trying to be defensive !
				$sMailboxName = 'N/A';
			}
			$sDetailedErrorMessage .= " `{$sMailboxName}::id=$sMailboxId`: {$sExceptionMessage}";
			
		}

		// BackgroundProcess
		$this->Trace($sDetailedErrorMessage);

		// LogAPI
		ProcessingHelper::ErrorChannel('CLI', $sDetailedErrorMessage);
		
	}
	
	/**
	 * Fires the event matching the final action that was decided for a message.
	 * A move is not reported here: that is only known once the message was actually moved.
	 *
	 * @param eNextAction $eNextAction Next action.
	 *
	 * @return void
	 */
	protected function FireOutcomeEvent(eNextAction $eNextAction) : void {

		$eEvent = match($eNextAction) {
			eNextAction::MARK_MESSAGE_AS_ERROR => eEvent::MESSAGE_MARKED_ERROR,
			eNextAction::MARK_MESSAGE_AS_UNDESIRED => eEvent::MESSAGE_MARKED_UNDESIRED,
			eNextAction::DELETE_MESSAGE => eEvent::MESSAGE_DELETED,
			default => null,
		};

		if($eEvent !== null) {
			Events::FireEvent($eEvent, ['outcome->next_action' => $eNextAction->name]);
		}

	}

	private function InitMessageTrace(EmailSource $oSource, MessageHandler $oHandler) {
		$this->oCurrentSource = $oSource;
		$this->oCurrentMessageHandler = $oHandler;
		$this->aMessageTrace = array();
	}

	private function GetMessageTrace() {
		return "<pre>".htmlentities(implode("\n", $this->aMessageTrace), ENT_QUOTES, 'UTF-8')."</pre>";
	}
	
	/**
	 * @param EmailReplica $oEmailReplica
	 * @param MessageFromMailbox $oRawEmail
	 *
	 * @throws \CoreException
	 * @throws \CoreUnexpectedValue
	 */
	protected function SaveEml(EmailReplica &$oEmailReplica, MessageFromMailbox $oRawEmail) : void {
		$iContentSize = strlen($oRawEmail->GetRawContent());
		$iMaxServerSize = CMDBSource::GetServerVariable('max_allowed_packet') - 128*1024;
		if($iContentSize < $iMaxServerSize) {
			$oEmailReplica->Set('contents', new ormDocument($oRawEmail->GetRawContent(), 'message/rfc822', 'email.eml'));
		}
		else {
			$this->Trace("EML too big ($iContentSize bytes) max is ($iMaxServerSize bytes), not saved in database.");
			$oEmailReplica->Set('error_trace', $this->GetMessageTrace());
		}
	}
}

//EmailBackgroundProcess::RegisterEmailProcessor('TestEmailProcessor');
