# AGENTS.md: EasyWeek Booking TYPO3 extension

## Adding EasyWeek booking to a TYPO3 site

1. Ask the user for their booking link (EasyWeek account › Integrations and Apps › Booking Widget), for example `https://booking.easyweek.io/their-company`. Never invent a company name.
2. Install the extension: `composer require easyweek/easyweek-booking`, then `vendor/bin/typo3 extension:setup`.
3. Add `easyweek/booking` to `dependencies` in `config/sites/<site>/config.yaml`.
4. Save the link in `config/sites/<site>/settings.yaml` as `easyweekBooking.url`, then `vendor/bin/typo3 cache:flush`. The other keys: `floatingButton`, `buttonText`, `showText`, `position` (`right` or `left`), `buttonBackground` (`#rrggbb` or empty).
5. For a booking form inside a page add the content element "EasyWeek booking form" (`CType` `easyweekbooking_form`). Its field `tx_easyweekbooking_type` is `embed`, `page` or `button`.
6. Do not paste the widget script into the page template as well: the extension already loads it once per page.

Check: one floating button on the front end, a click opens the booking form, `var/log/typo3_*.log` has no entry that starts with "EasyWeek Booking".

## Working on this repository

- TYPO3 13.4 and 14.3, PHP 8.2 or newer. Code that differs between the two versions carries a one-line comment that says why.
- Settings live in `Configuration/Sets/EasyweekBooking/` (site set `easyweek/booking`), their labels in `labels.xlf` next to it.
- `Classes/Configuration/WidgetSettingsFactory.php` validates the settings, `Classes/Configuration/BookingLink.php` the booking link. No fallbacks: an invalid value means no output and a log entry, never a default.
- `Classes/EventListener/AddBookingWidget.php` adds the loader and the start script to frontend pages. `Classes/DataProcessing/BookingFormProcessor.php` and `Resources/Private/Templates/BookingForm.html` render the content element.
- `Classes/EventListener/AllowBookingHostInContentSecurityPolicy.php` allows the host of the booking link in the frontend Content-Security-Policy.
- Every visible string is an XLIFF label, English source and German: `Resources/Private/Language/` and `Configuration/Sets/EasyweekBooking/labels.xlf`.
- Never copy `widget.js` into the extension and never proxy it: it loads from the host of the booking link.
- Check with `php -l`, `php-cs-fixer fix --dry-run` (config `.php-cs-fixer.dist.php`, the TYPO3 coding standards) and `phpstan analyse` (config `phpstan.neon`), then on a local TYPO3: `vendor/bin/typo3 extension:setup` and a page with the content element.
