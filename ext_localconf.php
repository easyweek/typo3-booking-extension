<?php

declare(strict_types=1);

use EasyWeek\EasyweekBooking\Evaluation\BookingLinkEvaluation;

defined('TYPO3') or die();

$GLOBALS['TYPO3_CONF_VARS']['SC_OPTIONS']['tce']['formevals'][BookingLinkEvaluation::class] = '';
