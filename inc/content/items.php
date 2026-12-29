<?php
/**
 * What inc/content-import.php adds, plus the events shown on the Events page.
 *
 * @package RowHome_Magazine
 * @since 2.2.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/** Photos. 'top' keeps the upper part when WordPress crops the picture, so heads stay in frame. */
function rowhome_content_photos() {
    return array(
        'cheesesteak'      => array( 'alt' => 'Cheesesteak with peppers, onions and arugula on a seeded roll' ),
        'family-kitchen'   => array( 'alt' => 'A grandmother, mother and adult granddaughter rolling gnocchi at a kitchen table', 'top' => true ),
        'loft'             => array( 'alt' => 'Loft apartment with brick walls, timber beams and tall factory windows' ),
        'mural'            => array( 'alt' => 'Mural of flowers and birds on the side of a brick rowhome' ),
        'coffee-roaster'   => array( 'alt' => 'A coffee roaster checking beans in the cooling tray of a drum roaster', 'top' => true ),
        'yoga'             => array( 'alt' => 'Five adults seated on yoga mats in a brick-walled studio', 'top' => true ),
        'wedding-stoop'    => array( 'alt' => 'Newlyweds laughing on the marble steps of a brick rowhome as neighbors applaud', 'top' => true ),
        'wedding-table'    => array( 'alt' => 'Reception table with candles, flowers and a large tray of Italian cookies' ),
        'stoop-neighbors'  => array( 'alt' => 'Four neighbors and a dog sitting on and around a marble stoop' ),
        'market'           => array( 'alt' => 'Crates of tomatoes, peppers and greens under striped awnings' ),
        'mosaic'           => array( 'alt' => 'Hands setting colored glass into a mosaic wall' ),
        'rowhomes-morning' => array( 'alt' => 'Brick rowhomes with painted doors and marble steps' ),
        'restaurant'       => array( 'alt' => 'Diners at candlelit tables beside a brick wall' ),
        'gallery-night'    => array( 'alt' => 'Visitors looking at paintings in a gallery' ),
    );
}

/**
 * Stories, oldest first. 'date' is GMT. Optional homepage text: 'ribbon' (label), 'subtitle'
 * (line under the headline) and 'short' (stacked headline in the Business section).
 */
function rowhome_content_stories() {
    return array(
        'south-philly-wedding-cookie-tray' => array(
            'title'   => 'The Cookie Tray: A South Philly Wedding Tradition',
            'excerpt' => 'The cake gets the photograph, but the cookies get eaten. What to put on the tray, how many to make, and how to share the baking.',
            'photo'   => 'wedding-table',
            'dept'    => 'dept-brides-guide',
            'tags'    => array( 'Weddings', 'Food', 'Tradition', 'Baking' ),
            'date'    => '2026-12-22 15:00:00',
        ),
        'stoop-wedding-getting-married-on-your-block' => array(
            'title'   => 'The Stoop Wedding: Getting Married on Your Own Block',
            'excerpt' => 'Marble steps, string lights and neighbors who already feel like family. How to plan a wedding on a South Philadelphia block, from the license to the cleanup.',
            'photo'   => 'wedding-stoop',
            'dept'    => 'dept-brides-guide',
            'tags'    => array( 'Weddings', 'South Philadelphia', 'Planning', 'Neighborhood' ),
            'date'    => '2026-12-23 15:00:00',
        ),
        'wellness-yoga-studios-zen-urban-living' => array(
            'title'   => 'Wellness Wednesday: Yoga Studios Bringing Zen to Urban Living',
            'excerpt' => 'Curious about yoga but never made it through the door? A beginner’s guide to finding a quiet hour in a loud city.',
            'photo'   => 'yoga',
            'dept'    => 'dept-health',
            'tags'    => array( 'Health', 'Wellness', 'Yoga', 'Mindfulness' ),
            'date'    => '2026-12-24 15:00:00',
        ),
        'small-business-coffee-roasters-local-movement' => array(
            'title'   => 'Small Business Spotlight: Coffee Roasters Leading the Local Movement',
            'excerpt' => 'What small-batch roasters really do, why they matter to a neighborhood, and how to be a better coffee customer.',
            'photo'   => 'coffee-roaster',
            'dept'    => 'dept-business',
            'short'   => 'Local Coffee Roasters',
            'subtitle' => 'What small-batch roasters bring to a neighborhood',
            'tags'    => array( 'Business', 'Coffee', 'Entrepreneurship', 'Local' ),
            'date'    => '2026-12-25 15:00:00',
        ),
        'street-art-renaissance-murals-philadelphia' => array(
            'title'   => 'Street Art Renaissance: Murals Transforming Philadelphia',
            'excerpt' => 'How an effort to clean up graffiti helped turn Philadelphia’s blank rowhome walls into a citywide gallery, and how to go see it.',
            'photo'   => 'mural',
            'dept'    => 'dept-music-art',
            'ribbon'  => 'ART',
            'tags'    => array( 'Art', 'Murals', 'Culture', 'Community' ),
            'date'    => '2026-12-26 15:00:00',
        ),
        'boutique-real-estate-fishtown-rise' => array(
            'title'   => 'The Rise of Boutique Real Estate in Fishtown',
            'excerpt' => 'Former industrial buildings are finding new life as small, distinctive homes. What draws people to them, and what to check before you buy.',
            'photo'   => 'loft',
            'dept'    => 'dept-real-estate',
            'tags'    => array( 'Real Estate', 'Fishtown', 'Development', 'Architecture' ),
            'date'    => '2026-12-27 15:00:00',
        ),
        'tribute-family-traditions-food-stories' => array(
            'title'   => 'A Tribute to Family Traditions: Passing Down Stories Through Food',
            'excerpt' => 'Family recipes keep heritage alive in Philadelphia kitchens. Here is why they matter, and how to save yours before the index card fades.',
            'photo'   => 'family-kitchen',
            'dept'    => 'dept-life',
            'tags'    => array( 'Family', 'Tradition', 'Culture', 'Food' ),
            'date'    => '2026-12-28 15:00:00',
        ),
        'skinny-cheesesteaks-healthier-philly-classic' => array(
            'title'   => 'Skinny Cheesesteaks: A Healthier Take on Philly’s Classic',
            'excerpt' => 'Leaner beef, more vegetables and sharper cheese: how to make a lighter version of the city’s favorite sandwich at home without losing what makes it great.',
            'photo'   => 'cheesesteak',
            'dept'    => 'dept-menu',
            'subtitle' => 'The city’s favorite sandwich, made lighter at home',
            'tags'    => array( 'Food', 'Health', 'Philadelphia', 'Cheesesteak' ),
            'date'    => '2026-12-29 15:00:00',
        ),
    );
}

/** Pages the site did not have. */
function rowhome_content_pages() {
    return array(
        'events'        => array( 'title' => 'Events', 'excerpt' => 'Upcoming events in South Philadelphia and around the city.' ),
        'team'          => array( 'title' => 'Our Team', 'excerpt' => 'The people who make Philadelphia RowHome Magazine.' ),
        'careers'       => array( 'title' => 'Careers', 'excerpt' => 'Work with or contribute to Philadelphia RowHome Magazine.' ),
        'submit'        => array( 'title' => 'Submit News', 'excerpt' => 'Send Philadelphia RowHome Magazine a story idea, event, letter or photo.' ),
        'accessibility' => array( 'title' => 'Accessibility', 'excerpt' => 'Our accessibility goals and how to get help using this site.' ),
        'directory'     => array( 'title' => 'Local Directory', 'excerpt' => 'City services, transit, parks and shopping districts in South Philadelphia, with links and phone numbers.' ),
        // A Section Landing page that lists the neighborhood guides already on the site.
        'neighborhood'  => array(
            'title'   => 'Neighborhood',
            'excerpt' => 'Stories about the blocks, traditions and people of Philadelphia neighborhoods.',
            'section' => 'neighborhood-guides',
            'photo'   => 'rowhomes-morning',
        ),
    );
}

/** Header photos for section pages that have no working photo of their own. */
function rowhome_content_section_photos() {
    return array(
        'life'         => 'stoop-neighbors',
        'menu'         => 'restaurant',
        'business'     => 'market',
        'real-estate'  => 'loft',
        'health'       => 'yoga',
        'music-art'    => 'mosaic',
        'brides-guide' => 'wedding-table',
    );
}

/**
 * Real public events, checked on the organizers' pages on December 29, 2026.
 * Add new ones here. Finished events drop off by the date in Philadelphia.
 *
 * @param bool $upcoming_only False returns every event, finished ones included.
 */
function rowhome_upcoming_events( $upcoming_only = true ) {
    $events = array(
        array(
            'title' => 'Mummers Parade',
            'start' => '2027-01-01',
            'end'   => '2027-01-01',
            'time'  => '9 a.m. to about 7 p.m.',
            'place' => 'Broad Street, City Hall to Washington Avenue',
            'photo' => 'rowhomes-morning',
            'url'   => 'https://www.visitphilly.com/things-to-do/events/the-mummers-parade/',
            'text'  => array(
                'String bands, comics and fancy costumes strut down Broad Street on New Year’s Day. The parade starts at City Hall and heads south to Washington Avenue.',
                'Watching from the street is free. Seats in the City Hall viewing area need a ticket, and so do the Fancy Brigade Finale shows at the Pennsylvania Convention Center at 11:30 a.m. and 5 p.m.',
                'Broad Street closes to traffic along the route, so take SEPTA if you can. Trains and buses run on a Sunday schedule on New Year’s Day.',
            ),
        ),
        array(
            'title' => 'Center City District Restaurant Week',
            'start' => '2027-01-24',
            'end'   => '2027-02-06',
            'time'  => 'Lunch and dinner, varies by restaurant',
            'place' => 'Center City',
            'photo' => 'restaurant',
            'url'   => 'https://centercityphila.org/explore-center-city/ccd-restaurant-week',
            'text'  => array(
                'Two weeks of fixed-price lunches and dinners at restaurants across Center City. Three-course dinners are $45 or $60, and two-course lunches are $20.',
                'Menus and days vary by restaurant, and some don’t take part on Saturdays. Check the official list before you book.',
            ),
        ),
        array(
            'title' => 'First Friday in Old City',
            'start' => '2027-02-05',
            'end'   => '2027-02-05',
            'time'  => 'Evening, hours vary by venue',
            'place' => 'Old City',
            'photo' => 'gallery-night',
            'url'   => 'https://www.oldcitydistrict.org/first-friday',
            'text'  => array(
                'Old City galleries and shops stay open late on the first Friday of every month. Galleries open their doors for new exhibitions, and many shops and restaurants run special programs.',
                'The Old City District lists what’s on each month.',
            ),
        ),
    );
    if ( ! $upcoming_only ) {
        return $events;
    }
    $today = ( new DateTime( 'now', new DateTimeZone( 'America/New_York' ) ) )->format( 'Y-m-d' );
    return array_values( array_filter( $events, function ( $event ) use ( $today ) {
        return $event['end'] >= $today;
    } ) );
}
