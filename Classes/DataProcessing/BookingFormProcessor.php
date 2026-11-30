<?php

declare(strict_types=1);

namespace EasyWeek\EasyweekBooking\DataProcessing;

use EasyWeek\EasyweekBooking\Configuration\BookingLink;
use EasyWeek\EasyweekBooking\Configuration\WidgetSettings;
use EasyWeek\EasyweekBooking\Configuration\WidgetSettingsFactory;
use EasyWeek\EasyweekBooking\EventListener\AddBookingWidget;
use Psr\Log\LoggerInterface;
use TYPO3\CMS\Core\Page\AssetCollector;
use TYPO3\CMS\Core\Security\ContentSecurityPolicy\Directive;
use TYPO3\CMS\Core\Security\ContentSecurityPolicy\Mutation;
use TYPO3\CMS\Core\Security\ContentSecurityPolicy\MutationCollection;
use TYPO3\CMS\Core\Security\ContentSecurityPolicy\MutationMode;
use TYPO3\CMS\Core\Security\ContentSecurityPolicy\PolicyRegistry;
use TYPO3\CMS\Core\Security\ContentSecurityPolicy\UriValue;
use TYPO3\CMS\Core\Site\Entity\Site;
use TYPO3\CMS\Core\Utility\MathUtility;
use TYPO3\CMS\Frontend\ContentObject\ContentObjectRenderer;
use TYPO3\CMS\Frontend\ContentObject\DataProcessorInterface;

/**
 * Prepares the content element "EasyWeek booking form": the variable "booking" is null when nothing must be shown.
 */
final readonly class BookingFormProcessor implements DataProcessorInterface
{
    public const TYPES = ['embed', 'page', 'button'];

    public function __construct(
        private WidgetSettingsFactory $settingsFactory,
        private AssetCollector $assetCollector,
        private PolicyRegistry $policyRegistry,
        private LoggerInterface $logger,
    ) {}

    /**
     * @param array<string, mixed> $contentObjectConfiguration
     * @param array<string, mixed> $processorConfiguration
     * @param array<string, mixed> $processedData
     * @return array<string, mixed>
     */
    public function process(
        ContentObjectRenderer $cObj,
        array $contentObjectConfiguration,
        array $processorConfiguration,
        array $processedData
    ): array {
        $processedData['booking'] = $this->buildBooking($cObj);

        return $processedData;
    }

    /**
     * @return array{type: string, url: string, title: string, text: string, width: int, height: int}|null
     */
    private function buildBooking(ContentObjectRenderer $cObj): ?array
    {
        $row = $cObj->data;
        foreach (['type', 'url', 'width', 'height', 'text', 'title'] as $field) {
            if (!array_key_exists('tx_easyweekbooking_' . $field, $row)) {
                $this->logSkipped($row, 'the database field "tx_easyweekbooking_' . $field . '" is missing, run the database schema update');
                return null;
            }
        }

        $type = $row['tx_easyweekbooking_type'];
        if (!is_string($type) || !in_array($type, self::TYPES, true)) {
            $this->logSkipped($row, 'the type must be "embed", "page" or "button"');
            return null;
        }

        $link = $this->resolveLink($cObj, $row);
        if ($link === null) {
            return null;
        }

        $title = $this->textOf($row['tx_easyweekbooking_title']);
        $text = $this->textOf($row['tx_easyweekbooking_text']);
        $width = $row['tx_easyweekbooking_width'];
        $height = $row['tx_easyweekbooking_height'];
        if ($type === 'button' && $text === '') {
            $this->logSkipped($row, 'the link text is empty');
            return null;
        }
        if ($type !== 'button' && $title === '') {
            $this->logSkipped($row, 'the title is empty');
            return null;
        }
        if ($type === 'embed' && !($this->isPositiveInteger($width) && $this->isPositiveInteger($height))) {
            $this->logSkipped($row, 'width and height must be positive whole numbers');
            return null;
        }

        // The loader has to be on the page of the form, once, also when the floating button is off.
        $this->assetCollector->addJavaScript(AddBookingWidget::LOADER_IDENTIFIER, $link->getLoaderUrl());
        $this->allowInContentSecurityPolicy($link);

        return [
            'type' => $type,
            'url' => $link->url,
            'title' => $title,
            'text' => $text,
            // The widget opens the site link only, so a link of its own stays a plain link.
            'linkClass' => $this->textOf($row['tx_easyweekbooking_url']) === '' ? WidgetSettings::TRIGGER_CLASS : WidgetSettings::LINK_CLASS,
            'width' => (int)$width,
            'height' => (int)$height,
        ];
    }

    /**
     * The link of the content element itself, otherwise the booking link of the site.
     *
     * @param array<string, mixed> $row
     */
    private function resolveLink(ContentObjectRenderer $cObj, array $row): ?BookingLink
    {
        $ownUrl = $this->textOf($row['tx_easyweekbooking_url']);
        if ($ownUrl !== '') {
            $link = BookingLink::tryFrom($ownUrl);
            if ($link === null) {
                $this->logSkipped($row, 'its booking link is invalid. ' . WidgetSettingsFactory::INVALID_LINK_REASON);
            }
            return $link;
        }

        $site = $cObj->getRequest()->getAttribute('site');
        if (!$site instanceof Site) {
            return null;
        }

        $link = $this->settingsFactory->getBookingLink($site);
        // An empty booking link is a site that is not configured yet, only an invalid one is worth a log entry.
        if ($link === null && $this->settingsFactory->hasSavedUrl($site)) {
            $this->logSkipped($row, 'the booking link in the site settings is invalid. ' . WidgetSettingsFactory::INVALID_LINK_REASON);
        }

        return $link;
    }

    /**
     * Core keeps these mutations with the page cache, the listener for the site link cannot know this host.
     */
    private function allowInContentSecurityPolicy(BookingLink $link): void
    {
        $host = new UriValue($link->getOrigin());
        $this->policyRegistry->appendMutationCollection(new MutationCollection(
            new Mutation(MutationMode::Extend, Directive::ScriptSrc, $host),
            new Mutation(MutationMode::Extend, Directive::FrameSrc, $host),
        ));
    }

    /**
     * A database value that is not a text counts as empty.
     */
    private function textOf(mixed $value): string
    {
        return is_string($value) ? trim($value) : '';
    }

    private function isPositiveInteger(mixed $value): bool
    {
        return MathUtility::canBeInterpretedAsInteger($value) && (int)$value > 0;
    }

    /**
     * @param array<string, mixed> $row
     */
    private function logSkipped(array $row, string $reason): void
    {
        $this->logger->error(
            'EasyWeek Booking: the content element {uid} is not rendered, {reason}',
            ['uid' => array_key_exists('uid', $row) ? $row['uid'] : 'without uid', 'reason' => $reason]
        );
    }
}
