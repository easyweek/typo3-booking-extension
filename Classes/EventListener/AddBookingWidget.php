<?php

declare(strict_types=1);

namespace EasyWeek\EasyweekBooking\EventListener;

use EasyWeek\EasyweekBooking\Configuration\WidgetSettingsFactory;
use Psr\Http\Message\ServerRequestInterface;
use TYPO3\CMS\Core\Attribute\AsEventListener;
use TYPO3\CMS\Core\Http\ApplicationType;
use TYPO3\CMS\Core\Information\Typo3Version;
use TYPO3\CMS\Core\Page\Event\BeforeJavaScriptsRenderingEvent;
use TYPO3\CMS\Core\Site\Entity\Site;
use TYPO3\CMS\Core\Utility\GeneralUtility;

/**
 * Adds the widget loader and its init call to every frontend page of a site with a valid booking link.
 */
#[AsEventListener(identifier: 'easyweek-booking/add-booking-widget')]
final class AddBookingWidget
{
    public const LOADER_IDENTIFIER = 'easyweek-booking-loader';
    public const INIT_IDENTIFIER = 'easyweek-booking-init';

    /**
     * @var \WeakMap<ServerRequestInterface, true>
     */
    private \WeakMap $handledRequests;

    public function __construct(
        private readonly WidgetSettingsFactory $settingsFactory,
        private readonly Typo3Version $typo3Version,
    ) {
        $this->handledRequests = new \WeakMap();
    }

    public function __invoke(BeforeJavaScriptsRenderingEvent $event): void
    {
        if ($event->isPriority()) {
            return;
        }

        // The event carries no request and is also dispatched in the backend.
        if (!isset($GLOBALS['TYPO3_REQUEST']) || !$GLOBALS['TYPO3_REQUEST'] instanceof ServerRequestInterface) {
            return;
        }
        $request = $GLOBALS['TYPO3_REQUEST'];
        if (!ApplicationType::fromRequest($request)->isFrontend()) {
            return;
        }

        // The event comes once for inline and once for external scripts: both assets are added on the first one.
        if (isset($this->handledRequests[$request])) {
            return;
        }
        $this->handledRequests[$request] = true;

        $site = $request->getAttribute('site');
        if (!$site instanceof Site) {
            return;
        }

        $settings = $this->settingsFactory->fromSite($site);
        if ($settings === null) {
            return;
        }

        $options = GeneralUtility::jsonEncodeForHtmlAttribute($settings->toWidgetOptions(), false);
        // The TYPO3 encoder returns an empty string when a value is not valid UTF-8.
        if ($options === '') {
            $this->settingsFactory->logInvalid($site, WidgetSettingsFactory::SETTING_BUTTON_TEXT, 'The widget options cannot be encoded as JSON.');
            return;
        }

        $assetCollector = $event->getAssetCollector();
        $assetCollector->addJavaScript(self::LOADER_IDENTIFIER, $settings->link->getLoaderUrl());
        $assetCollector->addInlineJavaScript(
            self::INIT_IDENTIFIER,
            'window.easyweekBooking = new EasyWeekWidget(' . $options . ');',
            [],
            // TYPO3 14 renamed the asset option that lets the inline script pass the Content-Security-Policy.
            [$this->typo3Version->getMajorVersion() >= 14 ? 'csp' : 'useNonce' => true]
        );
    }
}
