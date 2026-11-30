..  _developer:

================
For integrators
================

..  _developer-output:

What the extension outputs
==========================

On every frontend page of a site with a valid booking link, once, before the
closing body tag:

..  code-block:: html

    <script src="https://booking.easyweek.io/widget.js"></script>
    <script>window.easyweekBooking = new EasyWeekWidget({"url":"...","button":{"text":"Book now","showText":true,"position":"right"}});</script>

The host of the loader is the host of the booking link. Both scripts are
registered through the TYPO3 asset collector with the identifiers
:php:`easyweek-booking-loader` and :php:`easyweek-booking-init`.

..  _developer-template:

Template of the content element
===============================

The content element is rendered by :typoscript:`tt_content.easyweekbooking_form`,
a :typoscript:`FLUIDTEMPLATE` with the template
:file:`EXT:easyweek_booking/Resources/Private/Templates/BookingForm.html`.
To change the markup, copy the template and add your folder:

..  code-block:: typoscript

    tt_content.easyweekbooking_form.templateRootPaths.10 = EXT:my_sitepackage/Resources/Private/Templates/EasyweekBooking/

Keep :html:`referrerpolicy="origin"` on the frame: the form uses it to know
which site it stands on.

..  _developer-csp:

Content Security Policy
=======================

When the feature :php:`security.frontend.enforceContentSecurityPolicy` is on,
the extension changes the policy of the frontend through the TYPO3 API:

*   The host of the booking link of the site is added to
    :html:`script-src` and :html:`frame-src` on every page of the site.
*   A content element with its own booking link adds the host of that link
    on its page.
*   The start script of the widget carries the nonce of the page.

The widget styles itself with a :html:`<style>` element that it adds to the
page. The default policy of TYPO3 does not allow style elements without
a nonce. If your site enforces the policy, allow them for the site:

..  code-block:: yaml
    :caption: config/sites/<your-site>/csp.yaml

    mutations:
      - mode: extend
        directive: style-src-elem
        sources:
          - "'self'"
          - "'unsafe-inline'"

..  _developer-log:

Log entries
===========

The extension writes to the TYPO3 log with the level "error" when it does
not output something: an invalid site setting, or a content element with
an invalid booking link, type or size. Every entry starts with
"EasyWeek Booking". An empty booking link is not logged: the site is simply
not configured yet.
