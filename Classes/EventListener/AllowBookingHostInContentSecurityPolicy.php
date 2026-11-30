<?php

declare(strict_types=1);

namespace EasyWeek\EasyweekBooking\EventListener;

use EasyWeek\EasyweekBooking\Configuration\WidgetSettingsFactory;
use TYPO3\CMS\Core\Attribute\AsEventListener;
use TYPO3\CMS\Core\Exception\SiteNotFoundException;
use TYPO3\CMS\Core\Security\ContentSecurityPolicy\Directive;
use TYPO3\CMS\Core\Security\ContentSecurityPolicy\Event\PolicyMutatedEvent;
use TYPO3\CMS\Core\Security\ContentSecurityPolicy\UriValue;
use TYPO3\CMS\Core\Site\SiteFinder;

/**
 * Allows the host of the site's booking link for scripts and frames in the frontend Content-Security-Policy.
 */
#[AsEventListener(identifier: 'easyweek-booking/allow-booking-host')]
final readonly class AllowBookingHostInContentSecurityPolicy
{
    public function __construct(
        private WidgetSettingsFactory $settingsFactory,
        private SiteFinder $siteFinder,
    ) {}

    public function __invoke(PolicyMutatedEvent $event): void
    {
        if (!$event->scope->type->isFrontend() || $event->scope->siteIdentifier === null) {
            return;
        }

        try {
            $site = $this->siteFinder->getSiteByIdentifier($event->scope->siteIdentifier);
        } catch (SiteNotFoundException) {
            // A policy scope can outlive its site, there is nothing to allow then.
            return;
        }

        $link = $this->settingsFactory->getBookingLink($site);
        if ($link === null) {
            return;
        }

        $host = new UriValue($link->getOrigin());
        $policy = $event->getCurrentPolicy()
            ->extend(Directive::ScriptSrc, $host)
            ->extend(Directive::FrameSrc, $host);
        // A site that sets script-src-elem itself no longer falls back to script-src for script tags.
        if ($policy->has(Directive::ScriptSrcElem)) {
            $policy = $policy->extend(Directive::ScriptSrcElem, $host);
        }

        $event->setCurrentPolicy($policy);
    }
}
