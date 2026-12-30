# Ads on rowhomemag.com

Every ad space shows the first of these it can: a sponsor ad you booked, then a network ad
(Google AdSense or another network), then one of RowHome's own promos.

## Add a sponsor's ad

WordPress admin > **Ads** > **Add sponsor ad**. Enter the advertiser's name, choose the image, paste
their link, tick where it shows and set the first and last day. It starts and stops by itself.

## Google AdSense

Connected on December 30, 2026 to the account `pub-6329830361302081`. The publisher ID, the four ad units,
the ownership tag and `/ads.txt` are built into the theme, and Google is reviewing the site.

1. Google emails the account owner when the review is done. It usually takes a few days, sometimes 2 to 4 weeks.
   Ads start by themselves once the site is approved. Until then RowHome's promos show in those spaces.
2. In AdSense, open **Payments** and add the name and address Google should pay.
3. Leave **Auto ads** off. They put extra ads in places the design doesn't plan for.

### Consent pop-up for European visitors

Google asks visitors in the EEA, UK and Switzerland before using their data for ads. The message was published
on December 30, 2026 and loads through the AdSense code, so there is nothing to add to the theme. Change it in
AdSense under **Privacy & messaging > European regulations**.

- **Do not consent** sits next to **Consent** in every country. Keep it that way so saying no is as easy as yes.
- **Optimize consent message** is off, so every European visitor gets the same message.
- To see it from the US, open `https://rowhomemag.com/?fc=alwaysshow&fctype=gdpr` in a private window. It was
  not showing yet an hour after publishing, while the site was still in review. Check again once the site is
  approved, before counting on it.

To use another account, change the numbers in **Ads > Google and networks**. What's saved there wins over
the theme.

Staff who are logged in see a note where Google ads run, not the ads. Clicking your own ads can get the
account closed.

## For developers

Spots, promos and settings live in `inc/ads.php`; styles in `assets/css/ads.css`. Place a spot with
`<?php rowhome_ad( 'home_top' ); ?>`. When a new issue comes out, add it to `inc/content/issues.php`
and the promos pick up the new cover.
