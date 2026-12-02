<?php
/**
 * @copyright   Copyright (c) 2020-2026 Jeffrey Bostoen
 * @license     See license.md
 * @version     3.2.261127
 */


namespace JeffreyBostoenExtensions\MailToTicket\Steps;

use JeffreyBostoenExtensions\MailToTicket\{
	ProcessingHelper
};

use utils;

/**
 * Class AttachmentMaxSize.
 * A policy to deal with attachments that are too large.
 * Unlike LimitMailSize, which considers the size of the entire raw message, this policy considers each (decoded) attachment individually.
 * Optionally, the message is still processed without the offending attachments.
 */
abstract class AttachmentMaxSize extends Base {

	/**
	 * @inheritDoc
	 */
	public static int $iPrecedence = 10;

	/**
	 * @inheritDoc
	 */
	public static string $sXMLSettingsPrefix = 'policy_attachment_max_size';

	/**
	 * @inheritDoc
	 */
	public static function Execute() : void {

		$oEmail = ProcessingHelper::GetMail();

		$iMaxSizeMB = (int)static::GetStepSetting('max_size_MB');

		if($iMaxSizeMB <= 0) {
			static::Trace('.. No maximum attachment size specified.');
			return;
		}

		$iLimitSize = utils::ConvertToBytes($iMaxSizeMB.'M');
		$sBehavior = static::GetStepSetting('behavior');
		static::Trace('.. Maximum attachment size: %1$s MB. Behavior: %2$s. # Attachments: %3$s', $iMaxSizeMB, $sBehavior, count($oEmail->aAttachments));

		switch($sBehavior) {

			case 'fallback_ignore_large_attachments':

				// The message is processed. Attachments that are too large are removed here.
				foreach($oEmail->aAttachments as $iIndex => $aAttachment) {

					$iSize = strlen((string)($aAttachment['content'] ?? ''));

					if($iSize > $iLimitSize) {
						static::Trace('... Attachment #%1$s (%2$s) is too large (%3$s bytes). Removing it.', $iIndex, $aAttachment['filename'] ?? '', $iSize);
						unset($oEmail->aAttachments[$iIndex]);
					}

				}
				break;

			default:
				// Also the safe fallback for an unrecognized behavior: fail closed (block) rather than let large attachments through.

				foreach($oEmail->aAttachments as $iIndex => $aAttachment) {

					$iSize = strlen((string)($aAttachment['content'] ?? ''));

					if($iSize > $iLimitSize) {

						static::Trace('... Attachment #%1$s (%2$s) is too large (%3$s bytes), limit is %4$s MB.', $iIndex, $aAttachment['filename'] ?? '', $iSize, $iMaxSizeMB);
						static::HandleViolation();

						// Stop processing any further!
						return;

					}

				}
				break;

		}

	}

}
