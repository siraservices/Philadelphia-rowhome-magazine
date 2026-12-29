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

/**
 * Photos. 'top' keeps the upper part when WordPress crops the picture, so heads stay in frame.
 * 'caption' is the photo credit; without it the credit is "AI-generated image".
 */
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

        // For the older posts, since 2.3.0.
        'warehouse-office'     => array( 'alt' => 'Long wooden desks in an office inside a brick warehouse with timber columns' ),
        'river-runners'        => array( 'alt' => 'Four runners seen from behind on a riverside path', 'top' => true ),
        'staircase'            => array( 'alt' => 'Worn wooden staircase rising to a skylight in an old rowhome' ),
        'pasta-pass'           => array( 'alt' => 'A cook scattering herbs over a bowl of fresh pasta' ),
        'mural-painter'        => array( 'alt' => 'An artist on low scaffolding painting leaves and flowers on the side of a rowhome', 'caption' => 'AI-generated image. It isn’t an actual Philadelphia mural' ),
        'football'             => array( 'alt' => 'A leather football on the white yard line of a grass field' ),
        'pour-over'            => array( 'alt' => 'Hot water poured from a kettle over a ceramic coffee dripper' ),
        'rowhomes-dusk'        => array( 'alt' => 'A narrow street of brick rowhomes at dusk with lights on in the windows' ),
        'waterfront-cranes'    => array( 'alt' => 'Two cranes above an unfinished building on a riverfront at dusk', 'caption' => 'AI-generated image. It doesn’t show the actual project' ),
        'river-yoga'           => array( 'alt' => 'An outdoor yoga class seated on mats beside a river' ),
        'parlor-restoration'   => array( 'alt' => 'Front parlor under restoration with a stepladder, a marble mantel and a half-sanded oak floor', 'caption' => 'AI-generated image. It doesn’t show the actual house' ),
        'supper-club'          => array( 'alt' => 'Long candlelit dinner table under string lights in a brick warehouse' ),
        'mural-walk'           => array( 'alt' => 'Two people looking up at a mural of birds and geometric shapes on a rowhome wall', 'caption' => 'AI-generated image. It isn’t an actual Philadelphia mural' ),
        'ballroom'             => array( 'alt' => 'Historic ballroom with arched windows set for a wedding reception', 'caption' => 'AI-generated image. It doesn’t show any of these venues' ),
        'old-novels'           => array( 'alt' => 'A stack of worn cloth-bound books and reading glasses on a wooden desk' ),
        'dress-form'           => array( 'alt' => 'Half-finished wool coat on a dress form in a sewing studio' ),
        'victorian-porch'      => array( 'alt' => 'White porch with rocking chairs and hydrangeas on a Victorian house near the beach', 'caption' => 'AI-generated image. It isn’t an actual Cape May house' ),
        'garden-volunteers'    => array( 'alt' => 'Four people planting vegetables in raised garden beds', 'caption' => 'AI-generated image. It doesn’t show the actual volunteers', 'top' => true ),
        'slide-projector'      => array( 'alt' => 'A slide projector switched on beside a small pile of slides', 'caption' => 'AI-generated image. It is not a historical photo' ),
        'rowhome-block'        => array( 'alt' => 'A long block of two-story rowhomes, some brick and some painted in pale colors' ),
        'repointing'           => array( 'alt' => 'Gloved hands pressing fresh mortar between old red bricks', 'caption' => 'AI-generated image. It doesn’t show the actual house' ),
        'gutted-room'          => array( 'alt' => 'Rowhome interior stripped to brick, studs and joists during renovation' ),
        'mason-tools'          => array( 'alt' => 'Trowels, a brick hammer, a level, bricks and a bucket of mortar on a plank' ),
        'brick-sunlight'       => array( 'alt' => 'Late-afternoon sun and tree shadows on a brick wall with a flower box', 'caption' => 'AI-generated image. It doesn’t show the actual block' ),
        'marble-steps'         => array( 'alt' => 'A straw broom and a bucket beside freshly scrubbed marble steps', 'caption' => 'AI-generated image. It is not a historical photo' ),
        'rowhouse-grid'        => array( 'alt' => 'Straight rows of attached brick rowhomes seen from above' ),
        'cast-iron'            => array( 'alt' => 'Green cast-iron facade with fluted columns and arched windows', 'caption' => 'AI-generated image. It doesn’t show the actual building' ),
        'narrow-living-room'   => array( 'alt' => 'Narrow living room with a slim sofa, a large mirror and a view through to the kitchen' ),
        'roof-deck'            => array( 'alt' => 'Wooden roof deck with chairs and planters among rowhome rooftops' ),
        'moving-day'           => array( 'alt' => 'Moving boxes, a plant and a lamp on the steps of a brick rowhome', 'caption' => 'AI-generated image. It doesn’t show the actual house' ),
        'stoop-reader'         => array( 'alt' => 'A person reading a magazine on the marble steps of a rowhome', 'top' => true ),
        'for-sale'             => array( 'alt' => 'Blank real estate sign beside the blue front door of a brick rowhome' ),
        'vacant-rowhome'       => array( 'alt' => 'Boarded-up brick rowhome standing alone beside an empty lot', 'caption' => 'AI-generated image. It doesn’t show any of these blocks' ),
        'party-wall'           => array( 'alt' => 'Outline of a removed staircase and rooms on the exposed side wall of a rowhome' ),
        'worktable'            => array( 'alt' => 'Hard hat, gloves, a tape measure and rolled plans on a contractor’s worktable' ),
        'fountain'             => array( 'alt' => 'Water splashing in a round stone fountain at dusk', 'caption' => 'AI-generated image. It doesn’t show the actual fountain' ),
        'old-bricks'           => array( 'alt' => 'A stack of old red bricks beside a bucket of mortar' ),
        'parlor-mantel'        => array( 'alt' => 'Marble mantel and plaster crown molding in an old rowhome parlor', 'caption' => 'AI-generated image. It doesn’t show the actual house' ),
        'brownstone-steps'     => array( 'alt' => 'Brownstone steps lined with flower pots at a brick rowhome', 'caption' => 'AI-generated image. It doesn’t show the actual block' ),
        'bare-brick-room'      => array( 'alt' => 'Lumber and a work light beside a bare brick wall in an empty rowhome', 'caption' => 'AI-generated image. It doesn’t show the actual house' ),
        'wall-traces'          => array( 'alt' => 'Traces of a staircase and plastered rooms on an exposed brick wall', 'caption' => 'AI-generated image. It is not a historical photo' ),
    );
}

/** Photos for posts that were on the site before the import: post slug => photo. */
function rowhome_content_post_photos() {
    return array(
        'the-hidden-soul-of-south-philadelphia-how-one-block-tells-the-story-of-a-city' => 'market',
        'philadelphias-tech-renaissance-why-startups-are-choosing-philly-over-silicon-valley' => 'warehouse-office',
        'the-running-revolution-how-philadelphia-became-americas-most-walkable-wellness-city' => 'river-runners',
        'row-home-renaissance-the-neighborhoods-where-history-meets-modern-living' => 'staircase',
        'beyond-the-cheesesteak-12-restaurants-redefining-philadelphia-dining-in-2026' => 'pasta-pass',
        'the-mural-capital-how-philadelphias-street-art-scene-conquered-the-art-world' => 'mural-painter',
        '5-things-to-do-in-philadelphia-this-weekend' => 'gallery-night',
        'eagles-preview-what-to-watch-in-the-upcoming-season' => 'football',
        'the-best-new-coffee-shops-in-philadelphia-ranked' => 'pour-over',
        'how-fishtown-became-philadelphias-coolest-neighborhood' => 'rowhomes-dusk',
        'meet-the-woman-behind-philadelphias-biggest-real-estate-deal' => 'waterfront-cranes',
        'yoga-on-the-schuylkill-free-classes-return-for-summer' => 'river-yoga',
        'inside-the-renovation-of-a-1920s-brewerytown-row-home' => 'parlor-restoration',
        'philadelphias-underground-supper-club-scene' => 'supper-club',
        'street-art-walking-tour-fishtown-to-kensington' => 'mural-walk',
        'brides-guide-top-10-wedding-venues-in-philadelphia' => 'ballroom',
        'the-lost-novels-of-philadelphia-a-writers-block-special' => 'old-novels',
        'fashion-forward-philadelphia-designers-making-national-waves' => 'dress-form',
        'weekend-getaway-cape-may-from-a-philadelphians-perspective' => 'victorian-porch',
        'community-spotlight-the-volunteers-of-germantown' => 'garden-volunteers',
        'flashback-philadelphia-in-the-1970s' => 'slide-projector',
        'why-philadelphia-row-homes-deserve-their-own-magazine' => 'rowhomes-morning',
        'the-10-row-home-neighborhoods-you-need-to-know' => 'rowhome-block',
        'facade-of-the-week-1-a-spring-garden-gem' => 'repointing',
        'your-first-row-home-renovation-what-nobody-tells-you' => 'gutted-room',
        'ask-a-contractor-1-a-south-philly-masonry-pro-on-what-makes-row-homes-different' => 'mason-tools',
        'block-portrait-the-2200-block-of-meredith-street' => 'brick-sunlight',
        'row-home-archive-1-passyunk-square-1910-vs-today' => 'marble-steps',
        'who-built-that-the-gridded-row-home-plan' => 'rowhouse-grid',
        'facade-of-the-week-2-a-fishtown-ironfront' => 'cast-iron',
        'interior-design-for-14-foot-wide-homes-7-rules-that-work' => 'narrow-living-room',
        'the-rooftop-deck-guide-permits-drainage-design' => 'roof-deck',
        'new-neighbor-spotlight-1-a-kensington-first-timer' => 'moving-day',
        'stoop-season-guide-2026' => 'stoop-reader',
        'neighborhood-market-snapshot-may-2026' => 'for-sale',
        'preservation-watch-threatened-row-home-blocks-in-2026' => 'vacant-rowhome',
        'the-party-wall-problem-a-row-home-owners-legal-guide' => 'party-wall',
        'ask-a-contractor-2-53-row-homes-what-i-learned' => 'worktable',
        'block-portrait-the-east-passyunk-singing-fountain-block' => 'fountain',
        'material-of-the-month-philadelphia-red-brick' => 'old-bricks',
        'floor-plan-friday-1-a-west-philly-victorian-makeover' => 'parlor-mantel',
        'facade-of-the-week-3-the-brownstones-of-strawberry-mansion' => 'brownstone-steps',
        'renovation-diary-1-a-fishtown-shell-gets-new-life' => 'bare-brick-room',
        'row-home-archive-2-northern-liberties-before-the-boom' => 'wall-traces',
    );
}

/** Posts that went live with demo text instead of an article. */
function rowhome_content_demo_posts() {
    return array(
        'how-fishtown-became-philadelphias-coolest-neighborhood',
        'meet-the-woman-behind-philadelphias-biggest-real-estate-deal',
        'yoga-on-the-schuylkill-free-classes-return-for-summer',
        'inside-the-renovation-of-a-1920s-brewerytown-row-home',
        'philadelphias-underground-supper-club-scene',
        'street-art-walking-tour-fishtown-to-kensington',
        'brides-guide-top-10-wedding-venues-in-philadelphia',
        'the-lost-novels-of-philadelphia-a-writers-block-special',
        'fashion-forward-philadelphia-designers-making-national-waves',
        'weekend-getaway-cape-may-from-a-philadelphians-perspective',
        'community-spotlight-the-volunteers-of-germantown',
        'flashback-philadelphia-in-the-1970s',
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
