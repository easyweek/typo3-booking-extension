..  _content-element:

===============
Content element
===============

The content element "EasyWeek booking form" shows the booking form inside
a page. Add it in the page module: create new content, tab "Form elements".

..  _content-element-fields:

Fields
======

Show as
    *   Booking form inside the page: the form stands between your other
        content, in a frame of the width and height you set.
    *   Booking form over the full height of the screen: for a separate
        booking page.
    *   Link that opens the booking form: a link with your text. A click opens
        the booking form on top of the page.

Booking link
    Leave it empty to use the booking link of the site. Any deeper booking
    link works here: a location, a service, a specialist, a gift card,
    a membership. The formats are listed in the
    `widget reference <https://support.easyweek.io/hc/en-us/articles/19318693889076>`__.
    A link that does not start with :samp:`https://` is not saved.

Width in pixels, Height in pixels
    The size of the form inside the page, 550 x 600 by default.

Link text
    The text of the link, "Book now" by default.

Title of the form
    Screen readers read it as the name of the form, "Online booking"
    by default.

Name (not visible in frontend)
    A name for the element in the backend.

The page module shows which link the element uses. When neither the element
nor the site has a booking link, it shows the notice "EasyWeek Booking: set
your booking link in the site settings or in the content element itself."
and visitors see nothing.

Your own buttons and links
==========================

Give any element of your templates the class :html:`easyweek-booking-button`,
for example a menu item. A click opens the booking form of the site.
