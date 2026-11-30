<?php

declare(strict_types=1);

use EasyWeek\EasyweekBooking\Backend\Preview\BookingFormPreviewRenderer;
use EasyWeek\EasyweekBooking\Evaluation\BookingLinkEvaluation;
use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;

defined('TYPO3') or die();

(static function (): void {
    $labels = 'LLL:EXT:easyweek_booking/Resources/Private/Language/locallang_db.xlf:';
    $tabs = 'LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:';

    ExtensionManagementUtility::addTCAcolumns('tt_content', [
        'tx_easyweekbooking_type' => [
            'label' => $labels . 'tt_content.tx_easyweekbooking_type',
            'onChange' => 'reload',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectSingle',
                'items' => [
                    ['label' => $labels . 'tt_content.tx_easyweekbooking_type.embed', 'value' => 'embed'],
                    ['label' => $labels . 'tt_content.tx_easyweekbooking_type.page', 'value' => 'page'],
                    ['label' => $labels . 'tt_content.tx_easyweekbooking_type.button', 'value' => 'button'],
                ],
                'default' => 'embed',
            ],
        ],
        'tx_easyweekbooking_url' => [
            'label' => $labels . 'tt_content.tx_easyweekbooking_url',
            'description' => $labels . 'tt_content.tx_easyweekbooking_url.description',
            'config' => [
                'type' => 'input',
                'size' => 50,
                'max' => 1024,
                'eval' => 'trim,' . BookingLinkEvaluation::class,
                'placeholder' => 'https://booking.easyweek.io/your-company',
                'default' => '',
            ],
        ],
        'tx_easyweekbooking_width' => [
            'label' => $labels . 'tt_content.tx_easyweekbooking_width',
            'displayCond' => 'FIELD:tx_easyweekbooking_type:=:embed',
            'config' => [
                'type' => 'number',
                'size' => 10,
                'range' => ['lower' => 1, 'upper' => 9999],
                'default' => 550,
                'required' => true,
            ],
        ],
        'tx_easyweekbooking_height' => [
            'label' => $labels . 'tt_content.tx_easyweekbooking_height',
            'displayCond' => 'FIELD:tx_easyweekbooking_type:=:embed',
            'config' => [
                'type' => 'number',
                'size' => 10,
                'range' => ['lower' => 1, 'upper' => 9999],
                'default' => 600,
                'required' => true,
            ],
        ],
        'tx_easyweekbooking_text' => [
            'label' => $labels . 'tt_content.tx_easyweekbooking_text',
            'displayCond' => 'FIELD:tx_easyweekbooking_type:=:button',
            'config' => [
                'type' => 'input',
                'size' => 30,
                'max' => 255,
                'eval' => 'trim',
                'default' => 'Book now',
                'required' => true,
            ],
        ],
        'tx_easyweekbooking_title' => [
            'label' => $labels . 'tt_content.tx_easyweekbooking_title',
            'description' => $labels . 'tt_content.tx_easyweekbooking_title.description',
            'displayCond' => 'FIELD:tx_easyweekbooking_type:!=:button',
            'config' => [
                'type' => 'input',
                'size' => 30,
                'max' => 255,
                'eval' => 'trim',
                'default' => 'Online booking',
                'required' => true,
            ],
        ],
    ]);

    $GLOBALS['TCA']['tt_content']['palettes']['easyweekbooking_size'] = [
        'label' => $labels . 'tt_content.palette.easyweekbooking_size',
        'showitem' => 'tx_easyweekbooking_width, tx_easyweekbooking_height',
    ];

    ExtensionManagementUtility::addRecordType(
        [
            'label' => $labels . 'tt_content.CType.easyweekbooking_form',
            'description' => $labels . 'tt_content.CType.easyweekbooking_form.description',
            'value' => 'easyweekbooking_form',
            'icon' => 'content-easyweek-booking',
            'group' => 'forms',
        ],
        implode(',', [
            '--palette--;;general',
            'header;LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:header.ALT.html_formlabel',
            'tx_easyweekbooking_type',
            'tx_easyweekbooking_url',
            '--palette--;;easyweekbooking_size',
            'tx_easyweekbooking_text',
            'tx_easyweekbooking_title',
            '--div--;' . $tabs . 'language',
            '--palette--;;language',
            '--div--;' . $tabs . 'access',
            '--palette--;;hidden',
            '--palette--;;access',
            '--div--;' . $tabs . 'notes',
            'rowDescription',
        ]),
        [
            'previewRenderer' => BookingFormPreviewRenderer::class,
        ]
    );
})();
