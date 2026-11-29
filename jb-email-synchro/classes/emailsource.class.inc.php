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

use JeffreyBostoenExtensions\MailToTicket\MessageHandler;

/**
 * A source of messages (IMAP or File...)
 */
abstract class EmailSource {

	protected string $sLastErrorSubject;
	protected string $sLastErrorMessage;
	protected string $sPartsOrder;
	protected ?string $token;
	
	public function __construct() {
		$this->sPartsOrder = 'text/plain,text/html'; // Default value can be changed via SetPartsOrder
		$this->token = null;
	}
	
	/**
	 * Get the number of messages to process
	 * @return integer The number of available messages
	 */
	abstract public function GetMessagesCount() : int;
	
	/**
	 * Retrieves the message for the given MessageHandler.
	 * @param MessageHandler $oMsgHandler
	 * @return null|MessageFromMailbox
	 */
	abstract public function GetMessage(MessageHandler $oMsgHandler) : ?MessageFromMailbox;
	
	/**
	 * Initializes the message when it is being processed.
	 * @param MessageHandler $oMsgHandler
	 * @return void
	 */
	abstract public function InitMessage(MessageHandler $oMsgHandler) : void;
	
	/**
	 * Deletes the message of the given index [0..Count] from the mailbox
	 * @param MessageHandler $oMsgHandler The message handler.
	 */
	abstract public function DeleteMessage(MessageHandler $oMsgHandler);
	
	/**
	 * Name of the e-mail source
	 */
	abstract public function GetName() : string;

	
	/**
	 * Moves the message to another folder.
	 * 
	 * @param MessageHandler $oMsgHandler The message handler.
	 * @param string $sTargetFolder
	 * @return bool
	 */
	public function MoveMessage(MessageHandler $oMsgHandler, string $sTargetFolder) : bool {
		// Do nothing
		return false;
	}
	
	/**
	 * Copies the message to another folder.
	 * 
	 * @param MessageHandler $oMsgHandler The message handler.
	 * @param string $sTargetFolder
	 * @return bool
	 */
	public function CopyMessage(MessageHandler $oMsgHandler, string $sTargetFolder) : bool {
		// Do nothing
		return false;
	}


	/**
	 * Marks a message as read / seen.
	 */
	public function MarkAsSeen(MessageHandler $oMsgHandler) : bool {
		return false;
	}

	/**
	 * Mailbox path of the eMail source
	 */
	public function GetMailbox() : string {
		return '';
	}

	/**
	 * Gets the list (of message handlers) of all the messages
	 * @return MessageHandler[]
	 */
	abstract public function GetListing() : array;

	/**
	 * Iterates over the listing in batches, from oldest to newest.
	 * The default implementation reads the complete listing first; sources should override this when they can read the messages in batches.
	 * The keys of a batch are the original indexes of the messages in the listing.
	 *
	 * @param int $iBatchSize Maximum number of messages in a batch.
	 *
	 * @return \Generator<int, MessageHandler[]>
	 */
	public function IterateListing(int $iBatchSize) : \Generator {

		$aMessages = $this->GetListing();

		uasort($aMessages, function(MessageHandler $oHandlerA, MessageHandler $oHandlerB) {
			return $oHandlerA->GetTimestamp() <=> $oHandlerB->GetTimestamp();
		});

		foreach(array_chunk($aMessages, max(1, $iBatchSize), true) as $aBatch) {
			yield $aBatch;
		}

	}

	/**
	 * Returns whether messages were found on the server that could not be read while listing (so no identifier is known for them).
	 * Such messages are still in the mailbox, but not part of the listing.
	 *
	 * @return bool
	 */
	public function HasUnreadableMessages() : bool {
		return false;
	}

	/**
	 * Gets one page of the listing, ordered from oldest to newest.
	 * The default implementation reads the complete listing; sources should override this when they can page on the server.
	 *
	 * @param int $iStart Index (in the ordered listing) of the first message of the page.
	 * @param int $iCount Maximum number of messages on the page.
	 *
	 * @return array{total: int, messages: MessageHandler[], unreadable: int} The total number of messages in the listing, the message handlers of the page and the number of messages of the page which could not be read.
	 */
	public function GetListingPage(int $iStart, int $iCount) : array {

		$aMessages = $this->GetListing();

		uasort($aMessages, function(MessageHandler $oHandlerA, MessageHandler $oHandlerB) {
			return $oHandlerA->GetTimestamp() <=> $oHandlerB->GetTimestamp();
		});

		return [
			'total' => count($aMessages),
			'messages' => array_slice($aMessages, $iStart, $iCount),
			'unreadable' => 0,
		];

	}

	/**
	 * Gets the date, sender and subject of a message (for display purposes).
	 *
	 * @param MessageHandler $oMsgHandler The message handler.
	 *
	 * @return array{date: string, from: string, subject: string}|null Null if the message can not be read.
	 */
	public function GetMessageSummary(MessageHandler $oMsgHandler) : ?array {

		$oRawEmail = $this->GetMessage($oMsgHandler);

		if(is_null($oRawEmail)) {
			return null;
		}

		$oEmail = $oRawEmail->Decode($this->GetPartsOrder());

		return [
			'date' => $oEmail->sDate,
			'from' => $oEmail->sCallerEmail,
			'subject' => $oEmail->sSubject,
		];

	}
	
	/**
	 * Disconnect from the server
	 */
	abstract public function Disconnect() : void;

	
	public function GetLastErrorSubject() : string {
		return $this->sLastErrorSubject;
	}
	
	public function GetLastErrorMessage() : string {
		return $this->sLastErrorMessage;
	}
	
	/**
	 * This impl is bad, but it will lower the risk for children classes in extensions !
	 *
	 * @return string something to identify the source in a log
	 *                this is useful as for example EmailBackgroundProcess is working on this class and not persisted mailboxes ({@link \MailInboxBase})
	 * @since 3.6.1 N°5633 method creation
	 */
	public function GetSourceId() : string {
		return $this->token;
	}
	
	/**
	 * Preferred order for retrieving the mail "body" when scanning a multiparts emails
	 * @param $sPartsOrder string A comma separated list of MIME types e.g. text/plain,text/html
	 */
	public function SetPartsOrder(string $sPartsOrder) : void {
		$this->sPartsOrder = $sPartsOrder;
	}
	/**
	 * Preferred order for retrieving the mail "body" when scanning a multiparts emails
	 * @return string A comma separated list of MIME types e.g. text/plain,text/html
	 */
	public function GetPartsOrder() : string {
		return $this->sPartsOrder;
	}
	/**
	 * Set an opaque reference token for use by the caller...
	 * @param mixed $token
	 */
 	public function SetToken($token) : void {
 		$this->token = $token;
 	}
 	/**
 	 * Get the reference token set earlier....
 	 * @return mixed The token set by SetToken()
 	 */
 	public function GetToken() : mixed {
 		return $this->token;
 	}
}
