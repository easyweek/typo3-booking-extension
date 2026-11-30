..  _installation:

============
Installation
============

..  rst-class:: bignums

1.  Install the extension

    With Composer:

    ..  code-block:: bash

        composer require easyweek/easyweek-booking
        vendor/bin/typo3 extension:setup

    In a TYPO3 without Composer, install "EasyWeek Booking"
    (:t3ext:`easyweek_booking`) in the Extension Manager.

2.  Add the site set to your site

    Edit your site and add "EasyWeek Booking" in the field
    "Sets for this Site". Or add the set to
    :file:`config/sites/<your-site>/config.yaml`:

    ..  code-block:: yaml
        :caption: config/sites/<your-site>/config.yaml

        dependencies:
          - easyweek/booking

3.  Set your booking link

    Copy your booking link from your EasyWeek account:
    `Integrations and Apps › Booking Widget <https://my.easyweek.io/apps/widget>`__.
    It looks like :samp:`https://booking.easyweek.io/your-company`.

    Paste it into the setting "Booking link" of the site settings, see
    :ref:`configuration`.

The floating "Book now" button now shows in the corner of every page of that
site.

Updating and removing
=====================

The extension adds six fields to the table :sql:`tt_content`, all with the
prefix :sql:`tx_easyweekbooking_`. TYPO3 creates them from the TCA when you
run :bash:`vendor/bin/typo3 extension:setup` or the database analyzer.
After you remove the extension, the database analyzer offers to remove
the fields.
