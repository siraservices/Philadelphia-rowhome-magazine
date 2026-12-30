<?php
/**
 * Keeps unfinished parts of the magazine away from visitors and search engines.
 *
 * - A section with no stories is left out of the menus, search engines and the sitemap, and runs no
 *   network ads. It returns by itself when its first story is published.
 * - A photo essay with no photos gives visitors a "not found" page. Staff can still open it, and it
 *   returns by itself when photos are attached.
 *
 * @package RowHome_Magazine
 * @since 2.6.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/** IDs of a section's term and of the sub-sections whose stories it also shows. */
function rowhome_section_term_ids( $term ) {
    // Slugs without the dept- prefix; both forms are tried.
    $children = array(
        'life'      => array( 'health', 'fashion', 'brides-guide', 'community', 'writers-block' ),
        'business'  => array( 'real-estate', 'tech', 'education', 'politics' ),
        'arts'      => array( 'music-art', 'film', 'flashback', 'history' ),
        'lifestyle' => array( 'menu', 'travel', '2025-hotspots', 'events' ),
    );
    if ( ! $term instanceof WP_Term ) {
        return array();
    }
    $ids = array( $term->term_id );
    $key = preg_replace( '/^dept-/', '', $term->slug );
    foreach ( isset( $children[ $key ] ) ? $children[ $key ] : array() as $slug ) {
        $child = get_term_by( 'slug', $slug, 'department_category' );
        if ( ! $child ) {
            $child = get_term_by( 'slug', 'dept-' . $slug, 'department_category' );
        }
        if ( $child ) {
            $ids[] = $child->term_id;
        }
    }
    return $ids;
}

/** Whether a section (by its department slug) has a published story to show. */
function rowhome_section_has_stories( $slug ) {
    static $cache = array();
    if ( ! isset( $cache[ $slug ] ) ) {
        $ids            = rowhome_section_term_ids( get_term_by( 'slug', $slug, 'department_category' ) );
        $cache[ $slug ] = $ids && get_posts( array(
            'post_type'      => array( 'post', 'department' ),
            'posts_per_page' => 1,
            'fields'         => 'ids',
            'tax_query'      => array( array( 'taxonomy' => 'department_category', 'field' => 'term_id', 'terms' => $ids ) ),
        ) );
    }
    return (bool) $cache[ $slug ];
}

/** Department slug a Section Landing page shows (found the same way as in template-section.php), or ''. */
function rowhome_section_page_slug( $page_id ) {
    if ( 'template-section.php' !== get_page_template_slug( $page_id ) ) {
        return '';
    }
    $slug = get_post_meta( $page_id, '_section_category', true );
    $slug = $slug ? $slug : get_post_field( 'post_name', $page_id );
    foreach ( array( $slug, 'dept-' . $slug ) as $try ) {
        if ( get_term_by( 'slug', $try, 'department_category' ) ) {
            return $try;
        }
    }
    return '';
}

function rowhome_pictorial_has_photos( $post_id ) {
    return (bool) get_children( array(
        'post_parent'    => $post_id,
        'post_type'      => 'attachment',
        'post_mime_type' => 'image',
        'fields'         => 'ids',
        'numberposts'    => 1,
    ) );
}

/** Whether the page being shown is an empty section, photo essay or list of photo essays. */
function rowhome_is_unfinished() {
    if ( is_tax( 'department_category' ) ) {
        return ! rowhome_section_has_stories( get_queried_object()->slug );
    }
    if ( is_singular( 'pictorial' ) ) {
        return ! rowhome_pictorial_has_photos( get_queried_object_id() );
    }
    if ( is_post_type_archive( 'pictorial' ) || is_tax( 'gallery_category' ) ) {
        return ! $GLOBALS['wp_query']->posts;
    }
    $slug = is_page() ? rowhome_section_page_slug( get_queried_object_id() ) : '';
    return $slug && ! rowhome_section_has_stories( $slug );
}

add_filter( 'wp_robots', function ( $robots ) {
    return rowhome_is_unfinished() ? array_merge( $robots, array( 'noindex' => true, 'follow' => true ) ) : $robots;
} );

add_action( 'template_redirect', function () {
    if ( is_singular( 'pictorial' ) && ! current_user_can( 'edit_posts' ) && rowhome_is_unfinished() ) {
        global $wp_query;
        $wp_query->set_404();
        status_header( 404 );
        nocache_headers();
    }
}, 0 );

/** IDs of the published pages or photo essays that are unfinished. */
function rowhome_unfinished_ids( $post_type ) {
    static $cache = array();
    if ( ! isset( $cache[ $post_type ] ) ) {
        $cache[ $post_type ] = array_values( array_filter(
            get_posts( array( 'post_type' => $post_type, 'posts_per_page' => -1, 'fields' => 'ids' ) ),
            function ( $id ) use ( $post_type ) {
                if ( 'pictorial' === $post_type ) {
                    return ! rowhome_pictorial_has_photos( $id );
                }
                $slug = rowhome_section_page_slug( $id );
                return $slug && ! rowhome_section_has_stories( $slug );
            }
        ) );
    }
    return $cache[ $post_type ];
}

/** Whether any photo essay is ready to show. */
function rowhome_has_pictorials() {
    return (int) wp_count_posts( 'pictorial' )->publish > count( rowhome_unfinished_ids( 'pictorial' ) );
}

/** Leave empty photo essays out of lists and search results. */
add_action( 'pre_get_posts', function ( $query ) {
    if ( ! is_admin() && $query->is_main_query() && ( $query->is_search() || $query->is_post_type_archive( 'pictorial' ) || $query->is_tax( 'gallery_category' ) ) ) {
        $query->set( 'post__not_in', array_merge( (array) $query->get( 'post__not_in' ), rowhome_unfinished_ids( 'pictorial' ) ) );
    }
} );

/** Leave unfinished pages out of the sitemap: WordPress's own, then Yoast SEO's. */
add_filter( 'wp_sitemaps_posts_query_args', function ( $args, $post_type ) {
    if ( in_array( $post_type, array( 'page', 'pictorial' ), true ) ) {
        $args['post__not_in'] = array_merge( isset( $args['post__not_in'] ) ? $args['post__not_in'] : array(), rowhome_unfinished_ids( $post_type ) );
    }
    return $args;
}, 10, 2 );
add_filter( 'wpseo_exclude_from_sitemap_by_post_ids', function ( $ids ) {
    return array_merge( (array) $ids, rowhome_unfinished_ids( 'page' ), rowhome_unfinished_ids( 'pictorial' ) );
} );
add_filter( 'wpseo_sitemap_exclude_post_type', function ( $exclude, $post_type ) {
    return $exclude || ( 'pictorial' === $post_type && ! rowhome_has_pictorials() );
}, 10, 2 );
add_filter( 'wpseo_sitemap_exclude_taxonomy', function ( $exclude, $taxonomy ) {
    return $exclude || ( 'gallery_category' === $taxonomy && ! rowhome_has_pictorials() );
}, 10, 2 );

/** The menus list only sections with stories, so publishing or hiding one can change every page. */
add_action( 'transition_post_status', function ( $new, $old, $post ) {
    if ( $new !== $old && in_array( 'publish', array( $new, $old ), true ) && in_array( $post->post_type, array( 'post', 'department', 'pictorial' ), true ) ) {
        do_action( 'litespeed_purge_all' );
    }
}, 10, 3 );
