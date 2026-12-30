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

        // A real photo, public domain, since 2.4.3. The full frame is green-street-1963-full.jpg, used in the article.
        'green-street-1963' => array( 'alt' => 'Patterned brick and tile, bracketed cornice and side bay of 2223 Green Street in 1963', 'caption' => 'Photo: Jack Boucher, Historic American Buildings Survey, Library of Congress, 1963', 'top' => true ),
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
 * Real articles that replace the demo posts: old address => article. The text is in
 * inc/content/stories. 'slug' is the new address, when it changes. 'date' is GMT.
 */
function rowhome_content_rewrites() {
    return array(
        'flashback-philadelphia-in-the-1970s' => array(
            'title'   => 'Flashback: Philadelphia in the 1970s',
            'excerpt' => 'The Bullies, the Bicentennial, the sound of Broad Street and a boxer from South Philly. A look back at ten loud, proud and difficult years.',
            'tags'    => array( 'History', '1970s', 'South Philadelphia', 'Music' ),
            'date'    => '2026-12-29 09:00:00',
        ),
        'the-lost-novels-of-philadelphia-a-writers-block-special' => array(
            'title'   => 'The Lost Novels of Philadelphia: A Writer’s Block Special',
            'excerpt' => 'Seven books set in this city that deserve another look, from a yellow fever story of 1799 to a piano player hiding out in Port Richmond.',
            'tags'    => array( 'Books', 'History', 'Writers', 'Reading' ),
            'date'    => '2026-12-29 09:30:00',
        ),
        'community-spotlight-the-volunteers-of-germantown' => array(
            'title'   => 'Community Spotlight: The Volunteers of Germantown',
            'excerpt' => 'Sidewalk fridges, old gardens, a park and a stop on the Underground Railroad. Meet the volunteer groups that look after them, and find out how to help.',
            'tags'    => array( 'Community', 'Germantown', 'Volunteering', 'History' ),
            'date'    => '2026-12-29 10:00:00',
        ),
        'fashion-forward-philadelphia-designers-making-national-waves' => array(
            'title'   => 'Fashion Forward: Philadelphia Designers to Know',
            'excerpt' => 'The city that once dressed the country still has people cutting and sewing in small studios. Here are some of the names to look for.',
            'tags'    => array( 'Fashion', 'Designers', 'Shopping', 'Local' ),
            'date'    => '2026-12-29 10:30:00',
        ),
        'street-art-walking-tour-fishtown-to-kensington' => array(
            'title'   => 'Street Art Walking Tour: Fishtown to Kensington',
            'excerpt' => 'A self-guided walk past the painted walls between Girard Avenue and South Kensington, with a few places to stop along the way.',
            'tags'    => array( 'Art', 'Murals', 'Walking Tour', 'Fishtown' ),
            'date'    => '2026-12-29 11:00:00',
        ),
        'yoga-on-the-schuylkill-free-classes-return-for-summer' => array(
            'slug'    => 'outdoor-yoga-along-philadelphias-rivers',
            'title'   => 'Outdoor Yoga Along Philadelphia’s Rivers',
            'excerpt' => 'Grass, water and a mat you don’t mind getting dirty. Where people practice outside in Philadelphia, and how to make your first class a good one.',
            'tags'    => array( 'Health', 'Yoga', 'Outdoors', 'Parks' ),
            'date'    => '2026-12-29 11:30:00',
        ),
        'inside-the-renovation-of-a-1920s-brewerytown-row-home' => array(
            'slug'    => 'renovating-a-brewerytown-row-home',
            'title'   => 'Renovating a Century-Old Brewerytown Row Home',
            'excerpt' => 'What to check, what to save and what order to do it in when you take on an old house in Brewerytown.',
            'tags'    => array( 'Real Estate', 'Renovation', 'Brewerytown', 'Rowhomes' ),
            'date'    => '2026-12-29 12:00:00',
            'caption' => 'AI-generated image',
        ),
        'philadelphias-underground-supper-club-scene' => array(
            'title'   => 'Philadelphia’s Underground Supper Club Scene',
            'excerpt' => 'One long table, a set menu and a room full of strangers. How supper clubs work here, how to find one, and how to be a good guest.',
            'tags'    => array( 'Food', 'Dining', 'Supper Clubs', 'Community' ),
            'date'    => '2026-12-29 12:30:00',
        ),
        'weekend-getaway-cape-may-from-a-philadelphians-perspective' => array(
            'title'   => 'Weekend Getaway: Cape May from a Philadelphian’s Perspective',
            'excerpt' => 'Philadelphians have been going to Cape May for two hundred years. How to get there, what to do with two days, and which season to pick.',
            'tags'    => array( 'Travel', 'Cape May', 'Jersey Shore', 'Weekend Trips' ),
            'date'    => '2026-12-29 13:00:00',
        ),
        'brides-guide-top-10-wedding-venues-in-philadelphia' => array(
            'title'   => 'Bride’s Guide: 10 Philadelphia Wedding Venues to Tour',
            'excerpt' => 'A former school, a tall ship, a garden and a few grand old rooms. Ten places to see, and the questions to ask at every one.',
            'tags'    => array( 'Weddings', 'Venues', 'Planning', 'Philadelphia' ),
            'date'    => '2026-12-29 13:30:00',
        ),
        'how-fishtown-became-philadelphias-coolest-neighborhood' => array(
            'title'   => 'How Fishtown Became Philadelphia’s Coolest Neighborhood',
            'excerpt' => 'Mills, music, beer gardens and a lot of stubborn neighbors. The long story behind a very fast change.',
            'tags'    => array( 'Fishtown', 'Neighborhoods', 'History', 'Community' ),
            'date'    => '2026-12-29 14:00:00',
        ),
        'meet-the-woman-behind-philadelphias-biggest-real-estate-deal' => array(
            'slug'    => 'leslie-smallwood-lewis-navy-yard-homes',
            'title'   => 'Meet Leslie Smallwood-Lewis, a Developer Behind the Navy Yard’s New Homes',
            'short'   => 'The New Navy Yard',
            'subtitle' => 'Leslie Smallwood-Lewis is helping people move in',
            'excerpt' => 'She left a law career, put her retirement savings into a company of her own, and is now helping to bring the first residents to the Navy Yard.',
            'tags'    => array( 'Business', 'Navy Yard', 'South Philadelphia', 'Development' ),
            'date'    => '2026-12-29 14:30:00',
        ),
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

/**
 * Posts that had wrong facts, corrected on December 29 and 30, 2026: old post slug => what changes.
 * 'was' is wording from the wrong version. If it's gone, someone already edited the post and it is left alone.
 */
function rowhome_content_corrections() {
    return array(
        'why-philadelphia-row-homes-deserve-their-own-magazine' => array(
            'was'     => 'there has never been a publication dedicated to them',
            'excerpt' => 'Philadelphia’s row homes are not just houses. They are what makes the city look and feel like itself. Here’s why they deserve a magazine of their own.',
        ),
        'the-10-row-home-neighborhoods-you-need-to-know' => array(
            'was' => 'in depth over our first year of publication',
        ),
        'block-portrait-the-2200-block-of-meredith-street' => array(
            'was'     => 'runs east-west through the Graduate Hospital neighborhood',
            'slug'    => 'block-portrait-the-2400-block-of-meredith-street',
            'title'   => 'Block Portrait: The 2400 Block of Meredith Street',
            'excerpt' => 'Three stories on one side, two on the other. A slow walk down a narrow Fairmount block a short way from the Art Museum.',
        ),
        'who-built-that-the-gridded-row-home-plan' => array(
            'was' => 'James Dobson, a textile manufacturer',
        ),
        'block-portrait-the-east-passyunk-singing-fountain-block' => array(
            'was'     => 'a small circular fountain installed in 1991',
            'excerpt' => 'Where East Passyunk Avenue, 11th and Tasker streets meet, a former gas station lot became the corner where a fountain sings.',
        ),
        '5-things-to-do-in-philadelphia-this-weekend' => array(
            'was'     => 'An incredible lineup this weekend featuring three Philly-based bands',
            'title'   => '5 Things to Do on a Philadelphia Weekend, Any Time of Year',
            'excerpt' => 'Five easy plans that work again and again, with a note on when each one is at its best.',
        ),
        'eagles-preview-what-to-watch-in-the-upcoming-season' => array(
            'was'     => 'Training camp is underway',
            'slug'    => 'eagles-2026-season-how-it-got-away',
            'title'   => 'Eagles 2026: How the Season Got Away',
            'excerpt' => 'A 2-0 start, seven straight losses and one great Thanksgiving. Looking back at a hard year for the Birds, with two games left.',
            'date'    => '2026-12-29 05:05:00', // Just after midnight here, so it doesn't take over the homepage.
        ),
        'your-first-row-home-renovation-what-nobody-tells-you' => array(
            'was'     => 'Your Walls Are Probably Load-Bearing',
            'excerpt' => 'What’s holding up the house, what your neighbor needs to know and which jobs need a permit. Six things to sort out before the first wall comes down.',
        ),
        'facade-of-the-week-2-a-fishtown-ironfront' => array(
            'was'     => 'there are at least four ironfront buildings',
            'excerpt' => 'At Frankford and Wildey, an 1850s mill is wearing iron at street level. Here’s how to read it, and where to find whole buildings made of the stuff.',
        ),
        'the-rooftop-deck-guide-permits-drainage-design' => array(
            'was'     => 'The guardrail must be at least 42 inches high',
            'excerpt' => 'A view, a breeze and a lot of rules. Here’s what to check before anyone carries lumber up the stairs, from permits to the drain you can’t see.',
        ),
        'neighborhood-market-snapshot-may-2026' => array(
            'was'     => 'running in the high-6-percent range',
            'excerpt' => 'We went through the city’s deed records to see what row homes really sold for this spring, from Graduate Hospital to Kensington to the Northeast.',
        ),
        'preservation-watch-threatened-row-home-blocks-in-2026' => array(
            'was'     => 'The Kensington Industrial Corridor (KIC)',
            'excerpt' => 'Three houses on Cherry Street, one on Viola and a beauty on West Girard. Where the year’s row home fights stand, and how to help with the next one.',
        ),
        'the-party-wall-problem-a-row-home-owners-legal-guide' => array(
            'was'     => 'Pennsylvania does not have a comprehensive party wall statute',
            'excerpt' => 'You share a wall with your neighbor. Here’s what they can do to it, when they have to tell you first and where to get help if it goes wrong.',
        ),
        'facade-of-the-week-3-the-brownstones-of-strawberry-mansion' => array(
            'was'     => 'is one of the finest intact examples',
            'slug'    => 'facade-of-the-week-3-a-strawberry-mansion-row',
            'title'   => 'Facade of the Week #3: A Strawberry Mansion Row With a Famous Address',
            'excerpt' => 'Six houses, two designs and a rhythm you can see from the park. John Coltrane bought one of them in 1952.',
            'caption' => 'AI-generated image. It doesn’t show the actual house',
        ),
        'row-home-archive-2-northern-liberties-before-the-boom' => array(
            'was'     => 'which operated on American Street from 1860 until 1987',
            'excerpt' => 'Before the restaurants and the dog park, there were tanneries, a giant brewery and a lot of churches. You can still find pieces of all of it.',
        ),
    );
}

/**
 * Posts whose people, quotes, businesses or figures could not be confirmed. They were hidden, then
 * replaced by articles built on published sources. 'was' is text only the old version has.
 * Old slug => new details; anything left out stays as it was.
 */
function rowhome_content_unconfirmed_posts() {
    return array(
        'renovation-diary-1-a-fishtown-shell-gets-new-life' => array(
            'was'     => '1247 Frankford Avenue',
            'slug'    => 'what-it-takes-to-bring-back-a-fishtown-shell',
            'title'   => 'What It Takes to Bring Back a Fishtown Shell',
            'excerpt' => 'You’ve walked past that boarded-up row home a hundred times. Before you buy it, here’s what you’ll deal with, in order.',
            'tags'    => array( 'Fishtown', 'Renovation', 'Permits', 'Row Homes' ),
            'date'    => '2026-12-29 05:10:00',
        ),
        'floor-plan-friday-1-a-west-philly-victorian-makeover' => array(
            'was'     => '4712 Osage Avenue',
            'slug'    => 'floor-plan-friday-1-inside-a-west-philly-victorian-from-1885',
            'title'   => 'Floor Plan Friday #1: Inside a West Philly Victorian From 1885',
            'excerpt' => 'An insurance man walked through a brand-new house on Spruce Street and wrote down every room. His report lets us take the same tour today.',
            'tags'    => array( 'Floor Plan Friday', 'West Philadelphia', 'Victorian', 'History' ),
            'date'    => '2026-12-29 05:25:00',
        ),
        'ask-a-contractor-2-53-row-homes-what-i-learned' => array(
            'was'     => 'Marco Santelli',
            'slug'    => 'how-to-hire-a-contractor-for-your-row-home',
            'title'   => 'How to Hire a Contractor for Your Row Home',
            'excerpt' => 'The number to look up, the deposit limit most people don’t know about and the questions to ask before you sign anything.',
            'tags'    => array( 'Contractors', 'Renovation', 'Home Repair', 'Row Homes' ),
            'date'    => '2026-12-29 05:40:00',
        ),
        'new-neighbor-spotlight-1-a-kensington-first-timer' => array(
            'was'     => 'Maya Torres',
            'slug'    => 'buying-your-first-row-home-in-kensington',
            'title'   => 'Buying Your First Row Home in Kensington: A Starter Guide',
            'excerpt' => 'What it costs, the class to take before you sign, the programs that can help and how to check a house and the ones beside it.',
            'tags'    => array( 'Kensington', 'First-Time Buyers', 'Real Estate', 'Row Homes' ),
            'date'    => '2026-12-29 05:55:00',
        ),
        'row-home-archive-1-passyunk-square-1910-vs-today' => array(
            'was'     => 'Anna Kowalski',
            'excerpt' => 'In 1910 there was a prison where the Acme is, a cemetery where kids now play ball, and “Passyunk Square” was the name of a park. A look at then and now.',
            'tags'    => array( 'Row Home Archive', 'Passyunk Square', 'History', 'South Philadelphia' ),
            'date'    => '2026-12-29 06:10:00',
        ),
        'ask-a-contractor-1-a-south-philly-masonry-pro-on-what-makes-row-homes-different' => array(
            'was'     => 'We are calling him Mike',
            'slug'    => 'repointing-101-brick-mortar-and-your-row-home',
            'title'   => 'Repointing 101: Brick, Mortar and Your Row Home',
            'excerpt' => 'How to tell when your brick needs work, what a good job looks like and the one mistake that can ruin an old wall.',
            'tags'    => array( 'Repointing', 'Brick', 'Home Repair', 'Row Homes' ),
            'dept'    => 'renovation-restoration',
            'date'    => '2026-12-29 06:25:00',
        ),
        'facade-of-the-week-1-a-spring-garden-gem' => array(
            'was'     => 'August Deibert',
            'title'   => 'Facade of the Week #1: A Spring Garden Gem',
            'excerpt' => 'Two windows wide, three stories tall and covered in pattern from top to bottom. Meet 2223 Green Street, built in 1880 by an architect who didn’t whisper.',
            'tags'    => array( 'Facade of the Week', 'Spring Garden', 'Architecture', 'Willis Hale' ),
            'photo'   => 'green-street-1963',
            'date'    => '2026-12-29 06:40:00',
        ),
        'the-running-revolution-how-philadelphia-became-americas-most-walkable-wellness-city' => array(
            'was'     => 'Patricia Ogunleye',
            'slug'    => 'running-philadelphia-the-trails-the-clubs-and-the-big-races',
            'title'   => 'Running Philadelphia: The Trails, the Clubs and the Big Races',
            'excerpt' => 'A new bridge, miles of riverside trail and free clubs that meet all winter. Where to run in Philadelphia, who to go with and what to train for.',
            'tags'    => array( 'Running', 'Trails', 'Fitness', 'Health' ),
            'date'    => '2026-12-29 06:55:00',
        ),
        'philadelphias-tech-renaissance-why-startups-are-choosing-philly-over-silicon-valley' => array(
            'was'     => 'Sarah Chen',
            'slug'    => 'philadelphias-startup-scene-by-the-numbers',
            'title'   => 'Philadelphia’s Startup Scene, by the Numbers',
            'excerpt' => 'Billions in investment, fewer deals, great science and a tax everyone complains about. A plain look at how young companies are doing here.',
            'tags'    => array( 'Startups', 'Business', 'Technology', 'Jobs' ),
            'date'    => '2026-12-29 07:10:00',
        ),
        'the-hidden-soul-of-south-philadelphia-how-one-block-tells-the-story-of-a-city' => array(
            'was'     => 'Maria Russo',
            'title'   => 'The Hidden Soul of South Philadelphia: How One Street Tells the Story of a City',
            'excerpt' => 'Italian butchers, Vietnamese kitchens and shops run by families from Puebla. Walk 9th Street and you can read the city’s history off the awnings.',
            'tags'    => array( 'South Philadelphia', 'Italian Market', '9th Street', 'Immigration' ),
            'date'    => '2026-12-29 07:25:00',
        ),
        'row-home-renaissance-the-neighborhoods-where-history-meets-modern-living' => array(
            'was'     => 'Jennifer Walsh',
            'title'   => 'Row Home Renaissance: The Neighborhoods Where History Meets Modern Living',
            'excerpt' => 'Four in ten Philadelphia homes were built before 1940. Here’s where values have grown the most, what a house costs now and what’s worth keeping when you renovate.',
            'tags'    => array( 'Real Estate', 'Row Homes', 'Renovation', 'Neighborhoods' ),
            'date'    => '2026-12-29 07:40:00',
        ),
        'the-mural-capital-how-philadelphias-street-art-scene-conquered-the-art-world' => array(
            'was'     => 'Jane Golden',
            'slug'    => 'the-mural-capital-how-philadelphia-turned-its-walls-into-art',
            'title'   => 'The Mural Capital: How Philadelphia Turned Its Walls Into Art',
            'excerpt' => 'It started as a campaign against graffiti. Now the city has more than 4,500 murals. Here’s how it happened, and six to go see.',
            'tags'    => array( 'Murals', 'Public Art', 'Mural Arts', 'History' ),
            'date'    => '2026-12-29 07:55:00',
        ),
        'the-best-new-coffee-shops-in-philadelphia-ranked' => array(
            'was'     => 'Morning Ritual',
            'slug'    => 'six-newer-coffee-shops-to-try-in-philadelphia',
            'title'   => 'Six Newer Coffee Shops to Try in Philadelphia',
            'excerpt' => 'Vietnamese egg coffee, pumpernickel syrup and a library upstairs. Six shops that opened in 2025 and 2026, from Pennsport to Mt. Airy.',
            'tags'    => array( 'Coffee', 'Cafés', 'Food', 'Neighborhoods' ),
            'date'    => '2026-12-29 08:10:00',
        ),
        'beyond-the-cheesesteak-12-restaurants-redefining-philadelphia-dining-in-2026' => array(
            'was'     => 'Craig LaBan',
            'title'   => 'Beyond the Cheesesteak: 12 Philadelphia Restaurants to Know in 2026',
            'excerpt' => 'A Beard Award winner in Fishtown, a Cambodian noodle house on 9th Street and a sandwich counter on Pine. Twelve places that show how wide the city’s cooking is.',
            'tags'    => array( 'Restaurants', 'Dining', 'Food', 'Philadelphia' ),
            'date'    => '2026-12-29 08:25:00',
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
