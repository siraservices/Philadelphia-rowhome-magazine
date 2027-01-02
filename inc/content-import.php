<?php
/**
 * One-time content import: eight stories, their photos and the pages the site was missing.
 *
 * Same pattern as the page and section seeders: runs on admin_init until every item is in,
 * then never again, so later edits and deletions made in wp-admin are kept.
 *
 * - The lists are in inc/content/items.php, the text in inc/content/stories and inc/content/pages.
 * - Photos live in assets/images/library/ and are copied into the media library.
 * - Nothing that already exists is changed. If a slug is taken, that item is skipped.
 *   Two exceptions: posts that still hold the demo text are hidden, then replaced by real articles,
 *   and posts with wrong facts are corrected, as long as the wrong text is still there.
 * - Everything created here carries the post meta `_rowhome_content_key`.
 *
 * @package RowHome_Magazine
 * @since 2.2.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'ROWHOME_CONTENT_VERSION', 8 ); // 2: photos for the older posts. 3: demo posts hidden. 4: demo posts rewritten. 5: seven posts corrected. 6: 14 unconfirmed posts hidden. 7: those 14 replaced. 8: eight more posts corrected.

require_once get_template_directory() . '/inc/content/items.php';

/** Post of a type at a slug, in any status, or null. */
function rowhome_content_find( $type, $slug ) {
    $found = get_posts( array(
        'post_type'      => $type,
        'name'           => $slug,
        'post_status'    => array( 'publish', 'future', 'draft', 'pending', 'private', 'inherit' ),
        'posts_per_page' => 1,
    ) );
    return $found ? $found[0] : null;
}

/**
 * Copy one theme photo into the media library.
 *
 * @return int|WP_Error Attachment ID.
 */
function rowhome_content_add_photo( $name ) {
    $photos = rowhome_content_photos();
    $slug   = 'rowhome-photo-' . $name;
    $old    = rowhome_content_find( 'attachment', $slug );
    if ( $old && file_exists( (string) get_attached_file( $old->ID ) ) && wp_get_attachment_metadata( $old->ID ) ) {
        return $old->ID;
    }
    if ( $old ) {
        wp_delete_attachment( $old->ID, true ); // Left half-finished by an interrupted run.
    }

    $source = get_template_directory() . '/assets/images/library/' . $name . '.jpg';
    $bytes  = is_readable( $source ) ? file_get_contents( $source ) : false;
    if ( ! $bytes ) {
        return new WP_Error( 'rowhome_photo', "Photo $name is missing from the theme." );
    }
    $file = wp_upload_bits( $slug . '.jpg', null, $bytes );
    if ( ! empty( $file['error'] ) ) {
        return new WP_Error( 'rowhome_photo', "Photo $name: " . $file['error'] );
    }

    $id = wp_insert_attachment( array(
        'post_mime_type' => 'image/jpeg',
        'post_title'     => $photos[ $name ]['alt'],
        'post_name'      => $slug,
        'post_excerpt'   => $photos[ $name ]['caption'] ?? 'AI-generated image', // Shown as the photo credit.
        'post_status'    => 'inherit',
        'meta_input'     => array(
            '_wp_attachment_image_alt' => $photos[ $name ]['alt'],
            '_rowhome_content_key'     => 'photo:' . $name,
            '_rowhome_photo_focus'     => empty( $photos[ $name ]['top'] ) ? '' : 'top',
        ),
    ), $file['file'], 0, true );
    if ( is_wp_error( $id ) ) {
        return $id;
    }

    require_once ABSPATH . 'wp-admin/includes/image.php';
    wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $file['file'] ) );
    return $id;
}

/** Crop from the top for photos marked that way. */
function rowhome_photo_focus_sizes( $sizes, $meta = array(), $attachment_id = 0 ) {
    if ( $attachment_id && 'top' === get_post_meta( $attachment_id, '_rowhome_photo_focus', true ) ) {
        foreach ( $sizes as $name => $size ) {
            if ( ! empty( $size['crop'] ) ) {
                $sizes[ $name ]['crop'] = array( 'center', 'top' );
            }
        }
    }
    return $sizes;
}
add_filter( 'intermediate_image_sizes_advanced', 'rowhome_photo_focus_sizes', 10, 3 );

/**
 * Create one story or page.
 *
 * @return int|WP_Error Post ID, or 0 when the slug already belongs to something else.
 */
function rowhome_content_add_post( $type, $slug, $item ) {
    $key  = $type . ':' . $slug;
    $post = rowhome_content_find( $type, $slug );
    if ( $post && get_post_meta( $post->ID, '_rowhome_content_key', true ) !== $key ) {
        return 0;
    }

    $term = null;
    if ( 'post' === $type ) {
        $term = get_term_by( 'slug', $item['dept'], 'department_category' );
        if ( ! $term ) {
            return new WP_Error( 'rowhome_content', "Section {$item['dept']} does not exist yet." );
        }
    }

    $photo_id = 0;
    if ( ! empty( $item['photo'] ) ) {
        $photo_id = rowhome_content_add_photo( $item['photo'] );
        if ( is_wp_error( $photo_id ) ) {
            return $photo_id;
        }
    }

    if ( $post ) {
        $id = $post->ID; // An interrupted run created it; finish the rest below.
    } else {
        $content = '';
        if ( empty( $item['section'] ) ) {
            $file    = get_template_directory() . '/inc/content/' . ( 'post' === $type ? 'stories/' : 'pages/' ) . $slug . '.html';
            $content = is_readable( $file ) ? file_get_contents( $file ) : '';
            if ( ! $content ) {
                return new WP_Error( 'rowhome_content', "Text for $slug is missing from the theme." );
            }
        }
        $new = array(
            'post_type'    => $type,
            'post_status'  => 'publish',
            'post_title'   => $item['title'],
            'post_name'    => $slug,
            'post_excerpt' => $item['excerpt'],
            'post_content' => $content,
            'meta_input'   => array( '_rowhome_content_key' => $key ),
        );
        if ( 'post' === $type ) {
            // Never in the future, or WordPress would schedule it instead of publishing.
            $new['post_date_gmt']                 = min( $item['date'], gmdate( 'Y-m-d H:i:s' ) );
            $new['post_date']                     = get_date_from_gmt( $new['post_date_gmt'] );
            $new['meta_input']['_rowhome_byline'] = 'RowHome Staff';
            foreach ( array( 'ribbon' => '_rowhome_ribbon', 'subtitle' => '_rowhome_subtitle', 'short' => '_rowhome_short_title' ) as $field => $meta_key ) {
                if ( ! empty( $item[ $field ] ) ) {
                    $new['meta_input'][ $meta_key ] = $item[ $field ];
                }
            }
        } else {
            $new['comment_status'] = 'closed';
            $new['ping_status']    = 'closed';
        }
        if ( ! empty( $item['section'] ) ) {
            $new['meta_input']['_wp_page_template'] = 'template-section.php';
            $new['meta_input']['_section_category'] = $item['section'];
        }
        $id = wp_insert_post( wp_slash( $new ), true );
        if ( is_wp_error( $id ) ) {
            return $id;
        }
    }

    if ( $term ) {
        wp_set_object_terms( $id, array( (int) $term->term_id ), 'department_category' );
        wp_set_post_tags( $id, $item['tags'] );
    }
    if ( $photo_id ) {
        set_post_thumbnail( $id, $photo_id );
    }
    return $id;
}

/** Give an existing page or post a photo, unless it already has one that works. */
function rowhome_content_set_photo( $type, $slug, $photo ) {
    $page = rowhome_content_find( $type, $slug );
    if ( ! $page || get_the_post_thumbnail_url( $page->ID, 'full' ) ) {
        return 0;
    }
    $photo_id = rowhome_content_add_photo( $photo );
    if ( ! is_wp_error( $photo_id ) ) {
        set_post_thumbnail( $page->ID, $photo_id );
    }
    return $photo_id;
}

/** Unpublish a post as long as it still holds the given old text. It stays in wp-admin as a draft. */
function rowhome_content_hide( $slug, $old_text ) {
    $post = rowhome_content_find( 'post', $slug );
    if ( ! $post || 'publish' !== $post->post_status || false === strpos( $post->post_content, $old_text ) ) {
        return 0;
    }
    return wp_update_post( array( 'ID' => $post->ID, 'post_status' => 'draft' ), true );
}

/**
 * Replace the text of a post and publish it. Keeps the post's ID, and its section and photo unless new ones are given.
 * When the address changes, WordPress redirects the old one. Without a date or tags, those stay as they are.
 *
 * @param string $old_text Words only the old version has.
 * @return int|WP_Error Post ID, or 0 when the old text is gone because someone edited the post.
 */
function rowhome_content_rewrite( $old_slug, $item, $old_text ) {
    $slug = $item['slug'] ?? $old_slug;
    $post = rowhome_content_find( 'post', $old_slug );
    if ( ! $post || false === strpos( $post->post_content, $old_text ) ) {
        return 0;
    }
    if ( $slug !== $old_slug && rowhome_content_find( 'post', $slug ) ) {
        return new WP_Error( 'rowhome_content', "The address $slug is already in use." );
    }
    $file    = get_template_directory() . '/inc/content/stories/' . $slug . '.html';
    $content = is_readable( $file ) ? file_get_contents( $file ) : '';
    if ( ! $content ) {
        return new WP_Error( 'rowhome_content', "Text for $slug is missing from the theme." );
    }

    if ( isset( $item['tags'] ) ) {
        wp_set_post_tags( $post->ID, $item['tags'] );
    }
    if ( isset( $item['dept'] ) ) {
        $term = get_term_by( 'slug', $item['dept'], 'department_category' );
        if ( ! $term ) {
            return new WP_Error( 'rowhome_content', "Section {$item['dept']} does not exist yet." );
        }
        wp_set_object_terms( $post->ID, array( (int) $term->term_id ), 'department_category' );
    }
    if ( isset( $item['photo'] ) ) {
        $photo_id = rowhome_content_add_photo( $item['photo'] );
        if ( is_wp_error( $photo_id ) ) {
            return $photo_id;
        }
        set_post_thumbnail( $post->ID, $photo_id );
    }
    $photo_id = get_post_thumbnail_id( $post->ID );
    if ( $photo_id && isset( $item['caption'] ) ) {
        wp_update_post( wp_slash( array( 'ID' => $photo_id, 'post_excerpt' => $item['caption'] ) ) );
    }

    $meta = array( '_rowhome_byline' => 'RowHome Staff' );
    foreach ( array( 'subtitle' => '_rowhome_subtitle', 'short' => '_rowhome_short_title' ) as $field => $meta_key ) {
        if ( ! empty( $item[ $field ] ) ) {
            $meta[ $meta_key ] = $item[ $field ];
        }
    }

    $new = array(
        'ID'           => $post->ID,
        'post_status'  => 'publish',
        'post_title'   => $item['title'] ?? $post->post_title,
        'post_name'    => $slug,
        'post_excerpt' => $item['excerpt'] ?? $post->post_excerpt,
        'post_content' => $content,
        'meta_input'   => $meta,
    );
    if ( isset( $item['date'] ) ) {
        $new['post_date_gmt'] = min( $item['date'], gmdate( 'Y-m-d H:i:s' ) ); // Never in the future.
        $new['post_date']     = get_date_from_gmt( $new['post_date_gmt'] );
        $new['edit_date']     = true;
    }

    // Last, because replacing the text is what marks this post as finished.
    return wp_update_post( wp_slash( $new ), true );
}

/** Every item to import: key => function that adds it. */
function rowhome_content_steps() {
    $steps = array();
    foreach ( rowhome_content_stories() as $slug => $item ) {
        $steps[ 'post:' . $slug ] = function () use ( $slug, $item ) {
            return rowhome_content_add_post( 'post', $slug, $item );
        };
    }
    foreach ( rowhome_upcoming_events( false ) as $event ) {
        $photo                       = $event['photo'];
        $steps[ 'photo:' . $photo ] = function () use ( $photo ) {
            return rowhome_content_add_photo( $photo );
        };
    }
    foreach ( rowhome_content_pages() as $slug => $item ) {
        $steps[ 'page:' . $slug ] = function () use ( $slug, $item ) {
            return rowhome_content_add_post( 'page', $slug, $item );
        };
    }
    foreach ( rowhome_content_section_photos() as $slug => $photo ) {
        $steps[ 'section:' . $slug ] = function () use ( $slug, $photo ) {
            return rowhome_content_set_photo( 'page', $slug, $photo );
        };
    }
    foreach ( rowhome_content_post_photos() as $slug => $photo ) {
        $steps[ 'postphoto:' . $slug ] = function () use ( $slug, $photo ) {
            return rowhome_content_set_photo( 'post', $slug, $photo );
        };
    }
    foreach ( rowhome_content_demo_posts() as $slug ) {
        $steps[ 'hide:' . $slug ] = function () use ( $slug ) {
            return rowhome_content_hide( $slug, 'This is placeholder content for the demo.' );
        };
    }
    foreach ( rowhome_content_rewrites() as $slug => $item ) {
        $steps[ 'rewrite:' . $slug ] = function () use ( $slug, $item ) {
            return rowhome_content_rewrite( $slug, $item, 'This is placeholder content for the demo.' );
        };
    }
    foreach ( rowhome_content_corrections() as $slug => $item ) {
        $steps[ 'correct:' . $slug ] = function () use ( $slug, $item ) {
            return rowhome_content_rewrite( $slug, $item, $item['was'] );
        };
    }
    foreach ( rowhome_content_unconfirmed_posts() as $slug => $item ) {
        $steps[ 'pull:' . $slug ] = function () use ( $slug, $item ) {
            return rowhome_content_hide( $slug, $item['was'] );
        };
        $steps[ 'replace:' . $slug ] = function () use ( $slug, $item ) {
            return rowhome_content_rewrite( $slug, $item, $item['was'] );
        };
    }
    return $steps;
}

/**
 * Import whatever is still missing. Stops after about 15 seconds and carries on with the next
 * admin request, so slow image resizing can't hit the server's time limit.
 */
function rowhome_magazine_import_content() {
    if ( (int) get_option( 'rowhome_content_version', 0 ) >= ROWHOME_CONTENT_VERSION ) {
        return;
    }

    // One run at a time. A lock older than five minutes belongs to a run that died.
    $lock = (int) get_option( 'rowhome_content_lock', 0 );
    if ( $lock > time() - 300 ) {
        return;
    }
    if ( $lock ) {
        delete_option( 'rowhome_content_lock' );
    }
    if ( ! add_option( 'rowhome_content_lock', time(), '', false ) ) {
        return;
    }

    $steps = rowhome_content_steps();
    $done  = (array) get_option( 'rowhome_content_done', array() );
    $start = microtime( true );
    $error = '';
    foreach ( $steps as $key => $step ) {
        if ( isset( $done[ $key ] ) ) {
            continue;
        }
        if ( microtime( true ) - $start > 15 ) {
            break;
        }
        $result = $step();
        if ( is_wp_error( $result ) ) {
            $error = $result->get_error_message();
            break;
        }
        $done[ $key ] = (int) $result; // 0 = already there, left alone.
        update_option( 'rowhome_content_done', $done, false );
    }

    if ( $error ) {
        update_option( 'rowhome_content_error', $error, false );
    } else {
        delete_option( 'rowhome_content_error' );
        if ( ! array_diff_key( $steps, $done ) ) {
            update_option( 'rowhome_content_version', ROWHOME_CONTENT_VERSION );
            do_action( 'litespeed_purge_all' ); // Show the new content to visitors right away.
        }
    }
    delete_option( 'rowhome_content_lock' );
}
add_action( 'admin_init', 'rowhome_magazine_import_content', 20 ); // After the page and section seeders.

/**
 * Clear the page cache once after each theme release. Otherwise visitors keep getting pages built
 * by the old templates. Does nothing when LiteSpeed Cache isn't installed. Runs on the first page
 * WordPress builds after the release, for a visitor or in the admin, so it doesn't wait for a sign-in.
 */
function rowhome_magazine_purge_after_release() {
    if ( get_option( 'rowhome_released_version' ) === ROWHOME_THEME_VERSION ) {
        return;
    }
    update_option( 'rowhome_released_version', ROWHOME_THEME_VERSION );
    do_action( 'litespeed_purge_all' );
}
add_action( 'admin_init', 'rowhome_magazine_purge_after_release', 30 );
add_action( 'wp', 'rowhome_magazine_purge_after_release' );

/** Tell administrators if the import is stuck. */
function rowhome_content_notice() {
    $error = get_option( 'rowhome_content_error' );
    if ( $error && current_user_can( 'manage_options' ) ) {
        echo '<div class="notice notice-error"><p>' . esc_html( 'RowHome content import stopped: ' . $error ) . '</p></div>';
    }
}
add_action( 'admin_notices', 'rowhome_content_notice' );

/* ------------------------------------------------------------------
 * Used by the templates
 * ---------------------------------------------------------------- */

/** Link to a published page, or the fallback while the page doesn't exist. */
function rowhome_page_url( $slug, $fallback = '' ) {
    $page = get_page_by_path( $slug );
    return $page && 'publish' === $page->post_status ? get_permalink( $page ) : $fallback;
}

/** Credit for a post's main photo: the image's caption in the media library. */
function rowhome_photo_credit( $post_id = null ) {
    $photo_id = get_post_thumbnail_id( $post_id );
    return $photo_id ? trim( (string) wp_get_attachment_caption( $photo_id ) ) : '';
}

/** [rowhome_events]: the list on the Events page. Events are in inc/content/items.php. */
function rowhome_events_shortcode() {
    $events = rowhome_upcoming_events();
    if ( ! $events ) {
        return '<p>We don’t have any events listed right now. Try the calendars below.</p>';
    }
    $day = function ( $date ) {
        return gmdate( 'F j, Y', strtotime( $date . ' 12:00:00 UTC' ) );
    };
    $out = '<div class="rh-events">';
    foreach ( $events as $event ) {
        $when  = $event['start'] === $event['end'] ? $day( $event['start'] ) : $day( $event['start'] ) . ' to ' . $day( $event['end'] );
        $photo = rowhome_content_find( 'attachment', 'rowhome-photo-' . $event['photo'] );
        $out  .= '<article class="rh-event">';
        if ( $photo ) {
            $credit = wp_get_attachment_caption( $photo->ID );
            $out   .= '<figure class="rh-event__photo">' . wp_get_attachment_image( $photo->ID, 'rowhome-article-card' );
            if ( $credit ) {
                $out .= '<figcaption class="rh-photo-credit">' . esc_html( $credit ) . '</figcaption>';
            }
            $out .= '</figure>';
        }
        $out .= '<div class="rh-event__body">'
            . '<h2 class="rh-event__title">' . esc_html( $event['title'] ) . '</h2>'
            . '<p class="rh-event__when"><time datetime="' . esc_attr( $event['start'] ) . '">' . esc_html( $when ) . '</time><br>'
            . esc_html( $event['time'] ) . '<br>' . esc_html( $event['place'] ) . '</p>';
        foreach ( $event['text'] as $text ) {
            $out .= '<p>' . esc_html( $text ) . '</p>';
        }
        $out .= '<p><a href="' . esc_url( $event['url'] ) . '" target="_blank" rel="noopener">Official event page<span class="screen-reader-text"> for ' . esc_html( $event['title'] ) . '</span></a></p>'
            . '</div></article>';
    }
    return $out . '</div>';
}
add_shortcode( 'rowhome_events', 'rowhome_events_shortcode' );
