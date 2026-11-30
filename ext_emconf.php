<?php

$EM_CONF[$_EXTKEY] = [
    'title' => 'EasyWeek Booking',
    'description' => 'Online appointment booking for TYPO3: a floating Book now button on every page and a content element with the EasyWeek booking form.',
    'category' => 'plugin',
    'author' => 'EasyWeek',
    'author_company' => 'EasyWeek GmbH',
    'state' => 'stable',
    'version' => '1.0.0',
    'constraints' => [
        'depends' => [
            'php' => '8.2.0-8.5.99',
            'typo3' => '13.4.0-14.3.99',
        ],
        'conflicts' => [],
        'suggests' => [],
    ],
];
