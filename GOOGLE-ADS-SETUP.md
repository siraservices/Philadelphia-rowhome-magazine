# Ads on rowhomemag.com

Every ad space shows the first of these it can: a sponsor ad you booked, then a network ad
(Google AdSense or another network), then one of RowHome's own promos.

## Add a sponsor's ad

WordPress admin > **Ads** > **Add sponsor ad**. Enter the advertiser's name, choose the image, paste
their link, tick where it shows and set the first and last day. It starts and stops by itself.

## Turn on Google AdSense

1. Sign up at https://adsense.google.com with the site address `rowhomemag.com`.
2. Copy the publisher ID (`pub-` and 16 digits) into **Ads > Google and networks** and save. This adds
   Google's code, the ownership tag and `/ads.txt` to the site.
3. In AdSense, confirm the site and ask for a review. It usually takes a few days, sometimes 2 to 4 weeks.
4. Once approved, make three Display ad units (wide, tall, sidebar) and one In-article unit. Copy each
   `data-ad-slot` number into the same settings page.
5. In AdSense, open **Privacy & messaging** and turn on the consent messages Google offers.

Staff who are logged in see a note where Google ads run, not the ads. Clicking your own ads can get the
account closed.

## For developers

Spots, promos and settings live in `inc/ads.php`; styles in `assets/css/ads.css`. Place a spot with
`<?php rowhome_ad( 'home_top' ); ?>`. When a new issue comes out, add it to `inc/content/issues.php`
and the promos pick up the new cover.
