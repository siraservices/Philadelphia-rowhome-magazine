<?php
/**
 * What search engines see: page descriptions, one address per section, and which lists to skip.
 *
 * Meta descriptions are the short summary shown under a page's title in search results.
 * Yoast SEO prints the tag, but only when it has text. This file supplies the text when nobody has
 * written one in Yoast. In order of preference:
 *
 * 1. The "Meta description" box in Yoast SEO, on any post, page or section.
 * 2. The post's excerpt, or the section's description, in WordPress.
 * 3. The lists below, for sections and pages.
 * 4. The start of the post, or a sentence built from the section or topic name.
 *
 * Without Yoast, rowhome_magazine_seo_meta() in functions.php prints the same text.
 *
 * @package RowHome_Magazine
 * @since 2.6.4
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

const ROWHOME_DESC_MIN = 70;
const ROWHOME_DESC_MAX = 160;

/** For the homepage and anything not covered below. */
const ROWHOME_DESC_SITE = 'Philadelphia RowHome Magazine tells the story of the city one block at a time: neighborhoods, row homes, food, real estate, arts and the people next door.';

/** The homepage's title in search results. */
const ROWHOME_TITLE_HOME = 'Philadelphia RowHome Magazine | Row Homes & City Life';

/** Descriptions by department or category slug. */
function rowhome_section_descriptions() {
    return array(
        'uncategorized'          => 'Browse every story from Philadelphia RowHome Magazine: neighborhoods, row home repairs, food, real estate, health, travel and local history.',
        'architecture-design'    => 'Facades, brick and ironwork up close. Learn who built Philadelphia’s row homes, how to read their details and why they still matter.',
        'history-preservation'   => 'How Philadelphia’s row home blocks came to be, what they looked like a century ago and which ones need help now.',
        'lifestyle-interiors'    => 'Make a narrow house work for you. Get design rules for 14-foot-wide homes, tour a Victorian floor plan and get your stoop ready for the season.',
        'neighborhood-guides'    => 'Get to know Philadelphia’s row home neighborhoods, from East Passyunk to Kensington, with block portraits, local history and home buying tips.',
        'renovation-restoration' => 'Fixing up a Philadelphia row home? Learn about repointing brick, hiring a contractor, roof decks, party walls and permits before work begins.',
        'dept-arts'              => 'Murals, music and a look back at the Philadelphia of years gone by. Take a street art walk and find out how the city’s walls became a gallery.',
        'dept-brides-guide'      => 'Planning a Philadelphia wedding? Find venues to tour, tips for getting married on your own block and the story of the South Philly cookie tray.',
        'dept-business'          => 'Meet the developers, founders and small business owners at work in Philadelphia, from the Navy Yard to your neighborhood coffee roaster.',
        'dept-fashion'           => 'This city once dressed the country. Meet the Philadelphia designers who are still cutting and sewing in small studios today.',
        'dept-flashback'         => 'Remember when? Look back at the teams, music and big moments that shaped Philadelphia, starting with the loud, proud and difficult 1970s.',
        'dept-health'            => 'Feel good in the city. Find yoga by the river, quiet studios, running trails and free clubs, with advice for beginners across Philadelphia.',
        'dept-life'              => 'Life in Philadelphia, one block at a time: neighborhood stories, family traditions and easy weekend plans for people who love this city.',
        'dept-lifestyle'         => 'Where to eat, what to cook and where to go for the weekend: Philadelphia restaurants, coffee shops, supper clubs and getaways.',
        'dept-menu'              => 'Eat and drink like a Philadelphian: restaurants to know, new coffee shops, supper clubs and a lighter cheesesteak you can make at home.',
        'dept-music-art'         => 'See Philadelphia’s walls the way locals do. Follow a street art walk from Fishtown to Kensington and learn how the city became a mural capital.',
        'dept-people'            => 'Meet the neighbors who keep Philadelphia going, starting with the volunteers who look after Germantown’s gardens, park and sidewalk fridges.',
        'dept-real-estate'       => 'What row homes sell for in Philadelphia, where values have grown and what to check before you buy or renovate, from Fishtown to Brewerytown.',
        'dept-sports'            => 'Philadelphia sports from a fan’s seat: the big wins, the hard losses and honest season recaps, starting with the Eagles.',
        'dept-travel'            => 'Weekend trips that start in Philadelphia. How to get there, what to do with two days and when to go, starting with a classic: Cape May.',
        'dept-writers-block'     => 'Philadelphia on the page. Rediscover novels set in the city, from the yellow fever of 1799 to a piano player hiding out in Port Richmond.',
    );
}

/** Descriptions by page slug. Section pages such as /life/ use their department's description. */
function rowhome_page_descriptions() {
    return array(
        'home'           => ROWHOME_DESC_SITE,
        'about'          => 'Sisters Dawn and Dorette founded RowHome in 2004 to celebrate South Philadelphia. See how a neighborhood publication became a quarterly magazine.',
        'accessibility'  => 'Our goal is a RowHome site everyone can read. See what we’re working toward, the limits we know about and how to get help with any page.',
        'advertise'      => 'Put your business in front of more than 20,000 Philadelphia readers, in print and online. See who reads RowHome and ask for a media kit.',
        'careers'        => 'Do you write, take photos, design or sell advertising, and know the neighborhood? Find out how to work with Philadelphia RowHome Magazine.',
        'contact'        => 'Get in touch with Philadelphia RowHome Magazine. Send a story idea, ask about a subscription or advertising, or request a correction.',
        'events'         => 'See what’s coming up in South Philly and around the city, with dates, times, places and links to each event’s official page.',
        'issues'         => 'Read recent issues of Philadelphia RowHome Magazine online for free, browse past covers or get the quarterly print edition sent to your home.',
        'privacy-policy' => 'What information Philadelphia RowHome Magazine collects when you visit rowhomemag.com, how we use it and the choices you have.',
        'subscribe'      => 'Get Philadelphia RowHome Magazine by mail four times a year, read recent issues online for free or sign up for our e-newsletter.',
        'team'           => 'Meet the people who make Philadelphia RowHome Magazine: our publishers, editors, designers, photographers, sales team and contributors.',
        'terms-of-use'   => 'The rules for using rowhomemag.com, including how our stories and photos may be shared and how comments and submissions work.',
    );
}

/** Plain text no longer than a search result shows: whole sentences when they fit, else whole words. */
function rowhome_fit_description( $text ) {
    $text = html_entity_decode( wp_strip_all_tags( strip_shortcodes( (string) $text ) ), ENT_QUOTES | ENT_HTML5, 'UTF-8' );
    $text = trim( preg_replace( '/[\s\x{00A0}]+/u', ' ', $text ) );
    if ( mb_strlen( $text ) <= ROWHOME_DESC_MAX ) {
        return $text;
    }
    // The last sentence that ends in range. "Mt." and the like don't end one.
    $sentences = '/^.{' . ( ROWHOME_DESC_MIN - 1 ) . ',' . ( ROWHOME_DESC_MAX - 2 ) . '}(?<!\bMt|\bSt|\bDr|\bMr|\bMs|\bJr|\bvs|\bNo)[.!?][”’"]?(?=\s)/u';
    if ( preg_match( $sentences, $text, $match ) ) {
        return $match[0];
    }
    $text = preg_replace( '/\s+\S*$/u', '', mb_substr( $text, 0, ROWHOME_DESC_MAX ) );
    return preg_replace( '/[\s,;:—–-]+$/u', '', $text ) . '…';
}

/** Description for a post, page, section or topic. Anything else gets the site's own. */
function rowhome_describe( $object ) {
    $options = array();
    if ( $object instanceof WP_Post ) {
        $options[] = $object->post_excerpt;
        if ( 'page' === $object->post_type ) {
            $pages     = rowhome_page_descriptions();
            $options[] = isset( $pages[ $object->post_name ] ) ? $pages[ $object->post_name ] : '';
            $section   = rowhome_section_page_slug( $object->ID );
            $options[] = $section ? rowhome_describe( get_term_by( 'slug', $section, 'department_category' ) ) : '';
        }
        $options[] = $object->post_password ? '' : $object->post_content;
    } elseif ( $object instanceof WP_Term ) {
        $sections  = rowhome_section_descriptions();
        $options[] = $object->description;
        $options[] = isset( $sections[ $object->slug ] ) ? $sections[ $object->slug ] : '';
        $options[] = sprintf(
            'post_tag' === $object->taxonomy
                ? 'Stories about %s from Philadelphia RowHome Magazine, the magazine of the city’s neighborhoods, homes, food and people.'
                : 'The %s section of Philadelphia RowHome Magazine, the magazine of the city’s neighborhoods, homes, food and people.',
            $object->name
        );
    }
    foreach ( $options as $option ) {
        $option = rowhome_fit_description( $option );
        if ( mb_strlen( $option ) >= ROWHOME_DESC_MIN ) {
            return $option;
        }
    }
    return ROWHOME_DESC_SITE;
}

/**
 * Give Yoast SEO a description when it has none. Yoast says which page it means, which matters because
 * it also builds these tags for the REST API, where there is no page being shown.
 */
add_filter( 'wpseo_metadesc', function ( $description, $presentation = null ) {
    if ( '' !== trim( (string) $description ) || empty( $presentation->model ) ) {
        return $description;
    }
    $page = $presentation->model;
    if ( 'system-page' === $page->object_type ) {
        return $description; // Search results and "not found" pages.
    }
    if ( 'post' === $page->object_type ) {
        return rowhome_describe( get_post( $page->object_id ) );
    }
    return rowhome_describe( 'term' === $page->object_type ? get_term( $page->object_id ) : null );
}, 10, 2 );

/**
 * The homepage's search title, in place of Yoast's "Home - Philadelphia RowHome Magazine". A title
 * written in the page's own Yoast box wins. The title shown when the page is shared follows it.
 */
function rowhome_home_title( $title, $presentation = null ) {
    $home = (int) get_option( 'page_on_front' );
    if ( ! $home || empty( $presentation->model ) || 'post' !== $presentation->model->object_type || $home !== (int) $presentation->model->object_id ) {
        return $title;
    }
    $box = 'wpseo_opengraph_title' === current_filter() ? array( '_yoast_wpseo_title', '_yoast_wpseo_opengraph-title' ) : array( '_yoast_wpseo_title' );
    foreach ( $box as $key ) {
        if ( '' !== trim( (string) get_post_meta( $home, $key, true ) ) ) {
            return $title;
        }
    }
    return ROWHOME_TITLE_HOME;
}
add_filter( 'wpseo_title', 'rowhome_home_title', 10, 2 );
add_filter( 'wpseo_opengraph_title', 'rowhome_home_title', 10, 2 );

/**
 * One address per section. A department with a Section Landing page shows the same stories there
 * (/menu/) as in its archive (/department_category/dept-menu/), so the archive forwards to the page.
 * Departments without a page keep their archive. Feeds stay where they are.
 */
add_action( 'template_redirect', function () {
    if ( ! is_tax( 'department_category' ) || is_feed() ) {
        return;
    }
    $page = rowhome_section_page( get_queried_object()->slug );
    if ( ! $page ) {
        return;
    }
    // Keep campaign tags and the like, but not the arguments that ask for the archive.
    wp_parse_str( isset( $_SERVER['QUERY_STRING'] ) ? $_SERVER['QUERY_STRING'] : '', $args );
    $args = array_diff_key( $args, array_flip( array( 'department_category', 'taxonomy', 'term', 'paged' ) ) );
    wp_safe_redirect( add_query_arg( urlencode_deep( $args ), get_permalink( $page ) ), 301 );
    exit;
} );

/** "Uncategorized" lists nearly every story, so it isn't a useful search result. */
add_filter( 'wp_robots', function ( $robots ) {
    return is_category( 'uncategorized' ) ? array_merge( $robots, array( 'noindex' => true, 'follow' => true ) ) : $robots;
} );

/** Terms that forward elsewhere or are hidden from search engines, for the sitemap to leave out. */
function rowhome_unlisted_term_ids() {
    $terms = array( get_term_by( 'slug', 'uncategorized', 'category' ) );
    foreach ( (array) get_terms( array( 'taxonomy' => 'department_category', 'hide_empty' => false ) ) as $term ) {
        if ( $term instanceof WP_Term && rowhome_section_page( $term->slug ) ) {
            $terms[] = $term;
        }
    }
    return wp_list_pluck( array_filter( $terms ), 'term_id' );
}
add_filter( 'wpseo_exclude_from_sitemap_by_term_ids', function ( $ids ) {
    return array_merge( (array) $ids, rowhome_unlisted_term_ids() );
} );
add_filter( 'wp_sitemaps_taxonomies_query_args', function ( $args ) {
    $args['exclude'] = array_merge( isset( $args['exclude'] ) ? (array) $args['exclude'] : array(), rowhome_unlisted_term_ids() );
    return $args;
} );

/** An empty sitemap reads as an error, so list categories only once a real one has stories. */
add_filter( 'wpseo_sitemap_exclude_taxonomy', function ( $exclude, $taxonomy ) {
    return $exclude || ( 'category' === $taxonomy && ! get_terms( array(
        'taxonomy' => 'category',
        'exclude'  => rowhome_unlisted_term_ids(),
        'fields'   => 'ids',
    ) ) );
}, 10, 2 );
