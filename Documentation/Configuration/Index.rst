..  _configuration:

=============
Configuration
=============

All settings are site settings of the site set :yaml:`easyweek/booking`.
Edit them in the backend in the category "EasyWeek Booking":

*   TYPO3 14: module :guilabel:`Sites`, action "Edit site settings".
*   TYPO3 13: module :guilabel:`Site Management > Settings`.

Or write them to :file:`config/sites/<your-site>/settings.yaml`:

..  code-block:: yaml
    :caption: config/sites/<your-site>/settings.yaml

    easyweekBooking:
      url: 'https://booking.easyweek.io/your-company'
      floatingButton: true
      buttonText: 'Book now'
      showText: true
      position: right
      buttonBackground: ''

..  _configuration-settings:

Settings
========

..  confval-menu::
    :name: settings
    :display: table
    :type:
    :default:

..  confval:: easyweekBooking.url
    :name: settings-url
    :type: string
    :default: empty

    Booking link. Your EasyWeek booking link, for example
    :samp:`https://booking.easyweek.io/your-company`. It must start with
    :samp:`https://`. While it is empty the extension outputs nothing.

..  confval:: easyweekBooking.floatingButton
    :name: settings-floating-button
    :type: bool
    :default: true

    Floating button. Shows the booking button in the corner of every page.
    When it is off, the widget is still loaded, so that your own elements
    with the class :html:`easyweek-booking-button` open the booking form.

..  confval:: easyweekBooking.buttonText
    :name: settings-button-text
    :type: string
    :default: Book now

    Button text. The label of the floating button. A site has one text for
    all its languages.

..  confval:: easyweekBooking.showText
    :name: settings-show-text
    :type: bool
    :default: true

    Show the text next to the icon. Off shows the round icon only.

..  confval:: easyweekBooking.position
    :name: settings-position
    :type: string
    :default: right

    Button position. :yaml:`right` for the bottom right corner,
    :yaml:`left` for the bottom left corner.

..  confval:: easyweekBooking.buttonBackground
    :name: settings-button-background
    :type: string
    :default: empty

    Button colour. A hex colour such as :samp:`#58B44B`. Leave it empty for
    the EasyWeek green.

..  _configuration-validation:

Invalid values
==============

The settings editor of TYPO3 cannot check that the booking link starts with
:samp:`https://` or that the colour is a hex colour. The extension checks
these values when a page is rendered. An invalid value is never replaced by
a default: the page gets no widget, and the TYPO3 log
(:file:`var/log/typo3_*.log`) gets an entry that starts with
"EasyWeek Booking" and names the setting.
