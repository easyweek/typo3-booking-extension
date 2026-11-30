<?php

declare(strict_types=1);

namespace EasyWeek\EasyweekBooking\Configuration;

use TYPO3\CMS\Core\Utility\GeneralUtility;

/**
 * A booking link that passed validation: an https URL with a plain host name.
 */
final readonly class BookingLink
{
    private function __construct(
        public string $url,
        public string $host,
    ) {}

    public static function tryFrom(string $url): ?self
    {
        if (!GeneralUtility::isValidUrl($url)) {
            return null;
        }

        $parts = parse_url($url);
        if (!is_array($parts) || !isset($parts['scheme'], $parts['host']) || $parts['scheme'] !== 'https') {
            return null;
        }

        // The host is written into the Content-Security-Policy header, so only host name characters pass.
        if (preg_match('/^[a-z0-9](?:[a-z0-9.-]*[a-z0-9])?$/i', $parts['host']) !== 1) {
            return null;
        }

        return new self($url, $parts['host']);
    }

    /**
     * The widget loader lives on the host of the booking link.
     */
    public function getLoaderUrl(): string
    {
        return $this->getOrigin() . '/widget.js';
    }

    public function getOrigin(): string
    {
        return 'https://' . $this->host;
    }
}
