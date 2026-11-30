<?php

declare(strict_types=1);

namespace EasyWeek\EasyweekBooking\Backend\Preview;

use EasyWeek\EasyweekBooking\Configuration\BookingLink;
use EasyWeek\EasyweekBooking\Configuration\WidgetSettingsFactory;
use EasyWeek\EasyweekBooking\DataProcessing\BookingFormProcessor;
use TYPO3\CMS\Backend\Preview\StandardContentPreviewRenderer;
use TYPO3\CMS\Backend\View\BackendLayout\Grid\GridColumnItem;
use TYPO3\CMS\Core\Domain\RecordInterface;
use TYPO3\CMS\Core\Exception\SiteNotFoundException;
use TYPO3\CMS\Core\Site\Entity\Site;
use TYPO3\CMS\Core\Site\SiteFinder;

/**
 * Page module preview of the content element "EasyWeek booking form".
 */
final class BookingFormPreviewRenderer extends StandardContentPreviewRenderer
{
    private const LANGUAGE_FILE = 'LLL:EXT:easyweek_booking/Resources/Private/Language/locallang.xlf:';
    private const DATABASE_LANGUAGE_FILE = 'LLL:EXT:easyweek_booking/Resources/Private/Language/locallang_db.xlf:';

    public function __construct(
        private readonly WidgetSettingsFactory $settingsFactory,
        private readonly SiteFinder $siteFinder,
    ) {}

    public function renderPageModulePreviewContent(GridColumnItem $item): string
    {
        $row = $this->rowOf($item->getRecord());
        $languageService = $this->getLanguageService();
        $lines = [];

        $type = $this->textOf($row, 'tx_easyweekbooking_type');
        if (in_array($type, BookingFormProcessor::TYPES, true)) {
            $lines[] = '<strong>' . htmlspecialchars($languageService->sL(self::DATABASE_LANGUAGE_FILE . 'tt_content.tx_easyweekbooking_type.' . $type)) . '</strong>';
        }
        if ($type === 'button' && $this->textOf($row, 'tx_easyweekbooking_text') !== '') {
            $lines[] = htmlspecialchars($this->textOf($row, 'tx_easyweekbooking_text'));
        }

        $site = $this->findSite($row);
        if ($site instanceof Site && !$this->settingsFactory->hasSettings($site)) {
            $lines[] = $this->renderNotice($languageService->sL(self::LANGUAGE_FILE . 'preview.notice.noSiteSet'));
        }

        $ownUrl = $this->textOf($row, 'tx_easyweekbooking_url');
        if ($ownUrl !== '') {
            $link = BookingLink::tryFrom($ownUrl);
            $lines[] = $link === null
                ? $this->renderNotice($languageService->sL(self::LANGUAGE_FILE . 'error.bookingLink'))
                : htmlspecialchars($link->url);
        } else {
            $link = $site instanceof Site ? $this->settingsFactory->getBookingLink($site) : null;
            $lines[] = $link === null
                ? $this->renderNotice($languageService->sL(self::LANGUAGE_FILE . 'preview.notice.noLink'))
                : htmlspecialchars($link->url) . ' <span class="text-body-secondary">(' . htmlspecialchars($languageService->sL(self::LANGUAGE_FILE . 'preview.fromSiteSettings')) . ')</span>';
        }

        return implode('<br>', $lines);
    }

    /**
     * TYPO3 13 hands out the database row, TYPO3 14 a record object that wraps it.
     *
     * @return array<string, mixed>
     */
    private function rowOf(mixed $record): array
    {
        if (is_array($record)) {
            return $record;
        }
        if ($record instanceof RecordInterface && $record->getRawRecord() !== null) {
            return $record->getRawRecord()->toArray();
        }

        throw new \UnexpectedValueException('The page module handed out a content element without its database row.', 1796072000);
    }

    /**
     * A field that is missing or holds no text counts as empty.
     *
     * @param array<string, mixed> $row
     */
    private function textOf(array $row, string $field): string
    {
        return array_key_exists($field, $row) && is_string($row[$field]) ? trim($row[$field]) : '';
    }

    /**
     * @param array<string, mixed> $row
     */
    private function findSite(array $row): ?Site
    {
        if (!array_key_exists('pid', $row) || !is_numeric($row['pid'])) {
            return null;
        }

        try {
            return $this->siteFinder->getSiteByPageId((int)$row['pid']);
        } catch (SiteNotFoundException) {
            // A page outside of every site has no site settings to read.
            return null;
        }
    }

    private function renderNotice(string $text): string
    {
        return '<div class="alert alert-warning mb-0">' . htmlspecialchars($text) . '</div>';
    }
}
