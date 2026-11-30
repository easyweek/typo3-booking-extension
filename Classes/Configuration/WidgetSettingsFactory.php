<?php

declare(strict_types=1);

namespace EasyWeek\EasyweekBooking\Configuration;

use Psr\Log\LoggerInterface;
use TYPO3\CMS\Core\Site\Entity\Site;

/**
 * Reads the site settings of the site set "easyweek/booking" and validates them.
 *
 * Nothing is replaced by a default here: an invalid value means no output and a log entry.
 */
final readonly class WidgetSettingsFactory
{
    public const SETTING_URL = 'easyweekBooking.url';
    public const SETTING_FLOATING_BUTTON = 'easyweekBooking.floatingButton';
    public const SETTING_BUTTON_TEXT = 'easyweekBooking.buttonText';
    public const SETTING_SHOW_TEXT = 'easyweekBooking.showText';
    public const SETTING_POSITION = 'easyweekBooking.position';
    public const SETTING_BUTTON_BACKGROUND = 'easyweekBooking.buttonBackground';

    public const INVALID_LINK_REASON = 'The booking link must start with https://, for example https://booking.easyweek.io/your-company.';

    public function __construct(
        private LoggerInterface $logger,
    ) {}

    /**
     * False while the site does not use the site set: its settings do not exist then.
     */
    public function hasSettings(Site $site): bool
    {
        return $site->getSettings()->has(self::SETTING_URL);
    }

    /**
     * True once something is saved as the booking link, valid or not.
     */
    public function hasSavedUrl(Site $site): bool
    {
        if (!$this->hasSettings($site)) {
            return false;
        }

        $url = $site->getSettings()->get(self::SETTING_URL);

        return is_string($url) ? trim($url) !== '' : $url !== null;
    }

    /**
     * The booking link of the site, null while it is empty or invalid. Does not log.
     */
    public function getBookingLink(Site $site): ?BookingLink
    {
        if (!$this->hasSavedUrl($site)) {
            return null;
        }

        $url = $site->getSettings()->get(self::SETTING_URL);

        return is_string($url) ? BookingLink::tryFrom(trim($url)) : null;
    }

    /**
     * The settings for the widget on public pages, null when nothing must be output.
     */
    public function fromSite(Site $site): ?WidgetSettings
    {
        // Not configured yet: stay silent until the integrator sets the booking link.
        if (!$this->hasSavedUrl($site)) {
            return null;
        }

        $link = $this->getBookingLink($site);
        if ($link === null) {
            $this->logInvalid($site, self::SETTING_URL, self::INVALID_LINK_REASON);
            return null;
        }

        $settings = $site->getSettings();
        $floatingButton = $settings->get(self::SETTING_FLOATING_BUTTON);
        if (!is_bool($floatingButton)) {
            $this->logInvalid($site, self::SETTING_FLOATING_BUTTON, 'Expected true or false.');
            return null;
        }

        $buttonText = $settings->get(self::SETTING_BUTTON_TEXT);
        if (!is_string($buttonText)) {
            $this->logInvalid($site, self::SETTING_BUTTON_TEXT, 'Expected a text.');
            return null;
        }

        $showText = $settings->get(self::SETTING_SHOW_TEXT);
        if (!is_bool($showText)) {
            $this->logInvalid($site, self::SETTING_SHOW_TEXT, 'Expected true or false.');
            return null;
        }

        $position = $settings->get(self::SETTING_POSITION);
        if (!is_string($position) || !in_array($position, WidgetSettings::POSITIONS, true)) {
            $this->logInvalid($site, self::SETTING_POSITION, 'Expected "right" or "left".');
            return null;
        }

        $buttonBackground = $settings->get(self::SETTING_BUTTON_BACKGROUND);
        if (!is_string($buttonBackground) || ($buttonBackground !== '' && preg_match('/^#[0-9a-f]{6}$/i', $buttonBackground) !== 1)) {
            $this->logInvalid($site, self::SETTING_BUTTON_BACKGROUND, 'Expected a hex colour such as #58B44B or an empty value.');
            return null;
        }

        return new WidgetSettings($link, $floatingButton, $buttonText, $showText, $position, $buttonBackground);
    }

    public function logInvalid(Site $site, string $setting, string $reason): void
    {
        $this->logger->error(
            'EasyWeek Booking: the site setting "{setting}" of site "{site}" is invalid, nothing is output. {reason}',
            ['setting' => $setting, 'site' => $site->getIdentifier(), 'reason' => $reason]
        );
    }
}
