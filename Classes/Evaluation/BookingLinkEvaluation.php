<?php

declare(strict_types=1);

namespace EasyWeek\EasyweekBooking\Evaluation;

use EasyWeek\EasyweekBooking\Configuration\BookingLink;
use TYPO3\CMS\Core\Authentication\BackendUserAuthentication;
use TYPO3\CMS\Core\Localization\LanguageServiceFactory;
use TYPO3\CMS\Core\Messaging\FlashMessage;
use TYPO3\CMS\Core\Messaging\FlashMessageService;
use TYPO3\CMS\Core\Type\ContextualFeedbackSeverity;

/**
 * TCA "eval" for the booking link of a content element: an invalid link is not saved.
 */
final readonly class BookingLinkEvaluation
{
    private const LANGUAGE_FILE = 'LLL:EXT:easyweek_booking/Resources/Private/Language/locallang.xlf:';

    public function __construct(
        private FlashMessageService $flashMessageService,
        private LanguageServiceFactory $languageServiceFactory,
    ) {}

    /**
     * Called by DataHandler: with $set = false the field keeps the value it had.
     */
    public function evaluateFieldValue(string $value, string $isIn, bool &$set): string
    {
        $value = trim($value);
        if ($value === '' || BookingLink::tryFrom($value) !== null) {
            return $value;
        }

        $set = false;
        $backendUser = isset($GLOBALS['BE_USER']) && $GLOBALS['BE_USER'] instanceof BackendUserAuthentication ? $GLOBALS['BE_USER'] : null;
        $languageService = $this->languageServiceFactory->createFromUserPreferences($backendUser);
        $this->flashMessageService->getMessageQueueByIdentifier()->enqueue(new FlashMessage(
            $languageService->sL(self::LANGUAGE_FILE . 'error.bookingLink'),
            $languageService->sL(self::LANGUAGE_FILE . 'error.bookingLink.title'),
            ContextualFeedbackSeverity::ERROR,
            true
        ));

        return $value;
    }
}
