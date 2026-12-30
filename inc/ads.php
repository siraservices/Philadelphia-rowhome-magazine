<?php
/**
 * Advertising.
 *
 * Every ad space on the site is a "spot" with a name. Each spot shows the first of these it can:
 *   1. a sponsor's ad booked for it (WordPress admin > Ads),
 *   2. a network ad: Google AdSense, or another network's code (Ads > Google and networks),
 *   3. one of RowHome's own promos, so no space is ever blank.
 *
 * Use rowhome_ad( 'home_top' ) in a template to place a spot.
 *
 * @package RowHome_Magazine
 * @since 2.5.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/* ------------------------------------------------------------------
 * Spots and settings
 * ---------------------------------------------------------------- */

/**
 * Spot => shape (leader: wide, tall, square, article: between paragraphs), name in the admin and
 * the promo that fills it when nothing is booked. No promo means the spot disappears instead.
 */
function rowhome_ad_spots() {
    return array(
        'home_top'       => array( 'shape' => 'leader', 'name' => 'Homepage: top banner', 'promo' => 'subscribe' ),
        'home_tall'      => array( 'shape' => 'tall', 'name' => 'Homepage: tall ad beside Life and Hot Spots', 'promo' => 'issue' ),
        'home_middle'    => array( 'shape' => 'leader', 'name' => 'Homepage: banner above Menu', 'promo' => 'events' ),
        'home_brides'    => array( 'shape' => 'square', 'name' => 'Homepage: Brides Guide', 'promo' => 'advertise' ),
        'home_music'     => array( 'shape' => 'square', 'name' => 'Homepage: Music & Art', 'promo' => 'submit' ),
        'home_bottom'    => array( 'shape' => 'leader', 'name' => 'Homepage: banner above Writers Block', 'promo' => 'news' ),
        'section_side'   => array( 'shape' => 'square', 'name' => 'Section pages: sidebar', 'promo' => 'issue' ),
        'article_middle' => array( 'shape' => 'article', 'name' => 'Articles: in the middle of the story', 'promo' => '' ),
        'article_side_1' => array( 'shape' => 'square', 'name' => 'Articles: sidebar, top', 'promo' => 'subscribe' ),
        'article_side_2' => array( 'shape' => 'square', 'name' => 'Articles: sidebar, bottom', 'promo' => 'advertise' ),
        'article_end'    => array( 'shape' => 'leader', 'name' => 'Articles: banner at the end', 'promo' => 'events' ),
        'directory'      => array( 'shape' => 'tile', 'name' => 'Homepage: Magazine Ad’s Directory', 'promo' => '' ),
    );
}

/** Shapes a network ad can fill: name, best image size for sponsors, Google's format. */
function rowhome_ad_shapes() {
    return array(
        'leader'  => array( 'name' => 'Wide banner', 'size' => '970 × 250 or 728 × 90', 'format' => 'horizontal' ),
        'tall'    => array( 'name' => 'Tall ad', 'size' => '300 × 600', 'format' => 'vertical' ),
        'square'  => array( 'name' => 'Sidebar ad', 'size' => '300 × 250 or 600 × 600', 'format' => 'rectangle' ),
        'article' => array( 'name' => 'In-article ad', 'size' => '728 × 90 or 600 × 500', 'format' => 'fluid' ),
    );
}

/** RowHome's AdSense account, used until something is saved under Ads > Google and networks. Not a secret: it's in every page's code. */
define( 'ROWHOME_ADSENSE_PUBLISHER', 'pub-6329830361302081' );

/** The ad units made in that account: "RowHome wide banner", "tall", "sidebar" and "in-article". */
define( 'ROWHOME_ADSENSE_UNITS', array( 'leader' => '4431426210', 'tall' => '3118344542', 'square' => '8236664653', 'article' => '7913919389' ) );

/** Saved settings, with every key present. A publisher ID in wp-config.php still works. */
function rowhome_ad_settings() {
    $s = wp_parse_args(
        (array) get_option( 'rowhome_ads', array() ),
        array( 'publisher' => ROWHOME_ADSENSE_PUBLISHER, 'units' => ROWHOME_ADSENSE_UNITS, 'codes' => array(), 'head' => '', 'adstxt' => '' )
    );
    if ( ! $s['publisher'] && defined( 'GOOGLE_ADSENSE_PUBLISHER_ID' ) ) {
        $s['publisher'] = rowhome_ad_clean_publisher( GOOGLE_ADSENSE_PUBLISHER_ID );
    }
    return $s;
}

/** "ca-pub-123…", "pub-123…" or a pasted snippet => "pub-123…". */
function rowhome_ad_clean_publisher( $value ) {
    return preg_match( '/pub-(\d{10,20})/', (string) $value, $m ) ? 'pub-' . $m[1] : '';
}

/** Pages where network ads don't belong: errors, searches, account pages, and pages with nothing on them yet. */
function rowhome_ad_networks_allowed() {
    return ! is_404() && ! is_search() && ! is_feed() && ! is_preview() && ! rowhome_is_unfinished()
        && ! is_page( array( 'my-account', 'welcome', 'login', 'register' ) )
        && ! is_page_template( array( 'template-my-account.php', 'template-welcome.php' ) );
}

/* ------------------------------------------------------------------
 * Showing a spot
 * ---------------------------------------------------------------- */

function rowhome_ad( $spot ) {
    echo rowhome_ad_html( $spot ); // Escaped where it's built.
}

function rowhome_ad_html( $spot ) {
    $spots = rowhome_ad_spots();
    if ( ! isset( $spots[ $spot ] ) ) {
        return '';
    }
    $shape    = $spots[ $spot ]['shape'];
    $sponsors = rowhome_ad_sponsors( $spot );
    $promo    = rowhome_ad_promo_html( $spots[ $spot ]['promo'] );

    if ( $sponsors ) {
        $inner = '<span class="rh-ad__label">Advertisement</span>' . rowhome_ad_sponsors_html( $sponsors, $spot );
        $kind  = 'sponsor';
    } else {
        $network = rowhome_ad_network_html( $shape );
        $inner   = $network ? '<span class="rh-ad__label">Advertisements</span>' . $network . $promo : $promo;
        $kind    = $network ? 'network' : 'promo';
    }
    if ( ! $inner ) {
        return '';
    }
    return '<div class="rh-ad rh-ad--' . esc_attr( $shape ) . ' rh-ad--' . $kind . '" data-spot="' . esc_attr( $spot ) . '">' . $inner . '</div>';
}

/** Google's ad (or the other network's code) for a shape, or '' if it isn't set up. */
function rowhome_ad_network_html( $shape ) {
    $s = rowhome_ad_settings();
    if ( ! rowhome_ad_networks_allowed() ) {
        return '';
    }
    $code = trim( $s['codes'][ $shape ] ?? '' );
    $unit = $s['units'][ $shape ] ?? '';
    if ( ! $code && ( ! $unit || ! $s['publisher'] ) ) {
        return '';
    }
    // Staff clicking on their own ads can get a Google account closed, so staff see a stand-in.
    if ( current_user_can( 'edit_posts' ) ) {
        return '<span class="rh-ad__staff">A network ad runs here. You see this note because you’re logged in.</span>';
    }
    if ( $code ) {
        return '<div class="rh-ad__code">' . $code . '</div>'; // Only administrators can save this.
    }
    $shapes = rowhome_ad_shapes();
    $layout = 'article' === $shape ? ' data-ad-layout="in-article"' : '';
    return '<ins class="adsbygoogle" style="display:block" data-ad-client="ca-' . esc_attr( $s['publisher'] ) . '" data-ad-slot="' . esc_attr( $unit ) . '" data-ad-format="' . esc_attr( $shapes[ $shape ]['format'] ) . '"' . $layout . '></ins>'
        . '<script>(window.adsbygoogle=window.adsbygoogle||[]).push({});</script>';
}

/** Google's site tag, which also proves to Google that RowHome owns the site. */
function rowhome_ad_head() {
    $s = rowhome_ad_settings();
    if ( $s['publisher'] ) {
        echo '<meta name="google-adsense-account" content="ca-' . esc_attr( $s['publisher'] ) . '">' . "\n";
    }
    if ( ! rowhome_ad_networks_allowed() || current_user_can( 'edit_posts' ) ) {
        return;
    }
    if ( $s['publisher'] ) {
        echo '<script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-' . esc_attr( $s['publisher'] ) . '" crossorigin="anonymous"></script>' . "\n";
    }
    if ( trim( $s['head'] ) ) {
        echo $s['head'] . "\n"; // Only administrators can save this.
    }
}
add_action( 'wp_head', 'rowhome_ad_head', 5 );

/**
 * Google marks each ad "filled" or "unfilled", but says nothing if its script is blocked or the site isn't approved yet.
 * If a spot on screen is still waiting after three seconds, show RowHome's promo. A late ad still replaces it (ads.css).
 */
function rowhome_ad_fallback_script() {
    ?>
<script>
(function () {
    var spots = document.querySelectorAll('.rh-ad--network');
    function wait(spot) {
        setTimeout(function () {
            var ad = spot.querySelector('ins.adsbygoogle');
            if (ad && !ad.getAttribute('data-ad-status')) spot.classList.add('is-house');
        }, 3000);
    }
    if (!spots.length) return;
    if (!('IntersectionObserver' in window)) { spots.forEach(wait); return; }
    var seen = new IntersectionObserver(function (entries) {
        entries.forEach(function (e) {
            if (e.isIntersecting) { seen.unobserve(e.target); wait(e.target); }
        });
    }, { rootMargin: '600px 0px' });
    spots.forEach(function (s) { seen.observe(s); });
})();
</script>
    <?php
}
add_action( 'wp_footer', 'rowhome_ad_fallback_script', 50 );

/** /ads.txt: tells ad buyers which networks may sell this site's space. */
function rowhome_ad_txt() {
    $path = wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH );
    if ( '/ads.txt' !== $path ) {
        return;
    }
    $s     = rowhome_ad_settings();
    $lines = $s['publisher'] ? array( 'google.com, ' . $s['publisher'] . ', DIRECT, f08c47fec0942fa0' ) : array();
    if ( trim( $s['adstxt'] ) ) {
        $lines[] = trim( $s['adstxt'] );
    }
    if ( ! $lines ) {
        return;
    }
    do_action( 'litespeed_control_set_nocache', 'ads.txt' );
    status_header( 200 );
    header( 'Content-Type: text/plain; charset=utf-8' );
    header( 'X-Content-Type-Options: nosniff' );
    echo implode( "\n", $lines ) . "\n";
    exit;
}
add_action( 'init', 'rowhome_ad_txt', 20 );

/** Put the in-article spot before the heading nearest the middle of longer stories. */
function rowhome_ad_in_article( $content ) {
    if ( ! is_singular( 'post' ) || ! in_the_loop() || ! is_main_query() || substr_count( $content, '</p>' ) < 8 ) {
        return $content;
    }
    $ad = rowhome_ad_html( 'article_middle' );
    if ( ! $ad || ! preg_match_all( '/<h2[\s>]/', $content, $m, PREG_OFFSET_CAPTURE ) ) {
        return $content;
    }
    $middle = strlen( $content ) / 2;
    $at     = null;
    foreach ( array_slice( $m[0], 1 ) as $h ) { // Never above the first heading.
        if ( null === $at || abs( $h[1] - $middle ) < abs( $at - $middle ) ) {
            $at = $h[1];
        }
    }
    return null === $at ? $content : substr( $content, 0, $at ) . $ad . "\n" . substr( $content, $at );
}
add_filter( 'the_content', 'rowhome_ad_in_article', 30 );

/* ------------------------------------------------------------------
 * RowHome's own promos
 * ---------------------------------------------------------------- */

function rowhome_ad_promos() {
    $issues = include get_template_directory() . '/inc/content/issues.php';
    return array(
        'subscribe' => array(
            'tone'  => 'red',
            'title' => 'The neighborhood, at your door',
            'text'  => 'Four print issues a year.',
            'cta'   => 'Subscribe',
            'url'   => '/subscribe/',
            'cover' => $issues[0],
        ),
        'issue'     => array(
            'tone'  => 'black',
            'title' => 'The new issue is out',
            'text'  => 'Read ' . $issues[0]['season'] . ' cover to cover. It’s free online.',
            'cta'   => 'Start reading',
            'url'   => '/issues/',
            'cover' => $issues[0],
        ),
        'events'    => array(
            'tone'  => 'yellow',
            'title' => 'Got plans this weekend?',
            'text'  => 'Parades, markets and nights out around Philly.',
            'cta'   => 'See what’s on',
            'url'   => '/events/',
        ),
        'submit'    => array(
            'tone'  => 'paper',
            'title' => 'Know a good story?',
            'text'  => 'The band, the block, the neighbor who runs everything. Tell us.',
            'cta'   => 'Send it in',
            'url'   => '/submit/',
        ),
        'advertise' => array(
            'tone'  => 'teal',
            'title' => 'Your business could be right here',
            'text'  => 'Put it in front of people who live around the corner.',
            'cta'   => 'Advertise with us',
            'url'   => '/advertise/',
        ),
        'news'      => array(
            'tone'  => 'black',
            'title' => 'Grand opening? Open house? Big sale?',
            'text'  => 'Tell the whole neighborhood right here.',
            'cta'   => 'Get your ad in',
            'url'   => '/advertise/',
        ),
    );
}

function rowhome_ad_promo_html( $key ) {
    $promos = rowhome_ad_promos();
    if ( ! isset( $promos[ $key ] ) ) {
        return '';
    }
    $p    = $promos[ $key ];
    $html = '<a class="rh-promo rh-promo--' . esc_attr( $p['tone'] ) . '" href="' . esc_url( home_url( $p['url'] ) ) . '"><span class="rh-promo__in">';
    if ( ! empty( $p['cover'] ) ) {
        $html .= '<span class="rh-promo__cover"><img src="' . esc_url( get_template_directory_uri() . '/assets/images/issues/' . $p['cover']['cover'] ) . '" alt="' . esc_attr( 'Cover of RowHome’s ' . $p['cover']['season'] . ' issue' ) . '" width="640" height="830" loading="lazy"></span>';
    }
    return $html . '<span class="rh-promo__copy"><span class="rh-promo__title">' . esc_html( $p['title'] ) . '</span>'
        . '<span class="rh-promo__text">' . esc_html( $p['text'] ) . '</span></span>'
        . '<span class="rh-promo__cta">' . esc_html( $p['cta'] ) . '</span></span></a>';
}

/* ------------------------------------------------------------------
 * Sponsor ads
 * ---------------------------------------------------------------- */

function rowhome_ad_register() {
    register_post_type( 'rowhome_ad', array(
        'labels'          => array(
            'name'               => 'Ads',
            'singular_name'      => 'Ad',
            'menu_name'          => 'Ads',
            'all_items'          => 'Sponsor ads',
            'add_new'            => 'Add sponsor ad',
            'add_new_item'       => 'Add sponsor ad',
            'edit_item'          => 'Edit sponsor ad',
            'search_items'       => 'Search ads',
            'not_found'          => 'No sponsor ads yet.',
            'featured_image'     => 'Ad image',
            'set_featured_image' => 'Choose the ad image',
            'remove_featured_image' => 'Remove the ad image',
        ),
        'public'          => false,
        'show_ui'         => true,
        'menu_icon'       => 'dashicons-megaphone',
        'menu_position'   => 26,
        'capability_type' => 'page',
        'map_meta_cap'    => true,
        'supports'        => array( 'title', 'thumbnail' ),
    ) );
}
add_action( 'init', 'rowhome_ad_register' );

/** Published sponsor ads: id, name, link, spots, dates. */
function rowhome_ad_all_sponsors() {
    static $ads = null;
    if ( null === $ads ) {
        $ads = array();
        foreach ( get_posts( array( 'post_type' => 'rowhome_ad', 'numberposts' => 200, 'post_status' => 'publish', 'orderby' => 'date', 'order' => 'ASC' ) ) as $post ) {
            if ( ! get_post_thumbnail_id( $post ) ) {
                continue;
            }
            $ads[] = array(
                'id'    => $post->ID,
                'name'  => get_the_title( $post ),
                'url'   => (string) get_post_meta( $post->ID, '_rh_ad_url', true ),
                'spots' => (array) get_post_meta( $post->ID, '_rh_ad_spots', true ),
                'start' => (string) get_post_meta( $post->ID, '_rh_ad_start', true ),
                'end'   => (string) get_post_meta( $post->ID, '_rh_ad_end', true ),
                'phone' => (int) get_post_meta( $post->ID, '_rh_ad_phone', true ),
            );
        }
    }
    return $ads;
}

/** 'on', 'later' or 'over' for today. The end date counts as a full day. */
function rowhome_ad_state( $start, $end ) {
    $today = current_time( 'Y-m-d' );
    if ( $end && $end < $today ) {
        return 'over';
    }
    return $start && $start > $today ? 'later' : 'on';
}

/** Sponsor ads running today in a spot. */
function rowhome_ad_sponsors( $spot ) {
    return array_values( array_filter( rowhome_ad_all_sponsors(), function ( $ad ) use ( $spot ) {
        return in_array( $spot, $ad['spots'], true ) && 'on' === rowhome_ad_state( $ad['start'], $ad['end'] );
    } ) );
}

/** The advertiser's link, tagged so visits from RowHome show up in their own statistics. */
function rowhome_ad_link( $ad, $spot ) {
    if ( ! $ad['url'] || false !== strpos( $ad['url'], 'utm_' ) || ! preg_match( '#^https?://#', $ad['url'] ) ) {
        return $ad['url'];
    }
    return add_query_arg( array( 'utm_source' => 'rowhomemag', 'utm_medium' => 'display', 'utm_campaign' => $spot ), $ad['url'] );
}

/** If several sponsors share a spot, one is picked at random on each visit. */
function rowhome_ad_sponsors_html( $ads, $spot ) {
    $html = '';
    foreach ( $ads as $i => $ad ) {
        $image = wp_get_attachment_image_src( get_post_thumbnail_id( $ad['id'] ), 'full' );
        if ( ! $image ) {
            continue;
        }
        $phone = $ad['phone'] ? wp_get_attachment_image_src( $ad['phone'], 'full' ) : false;
        $img   = '<picture>' . ( $phone ? '<source media="(max-width: 640px)" srcset="' . esc_url( $phone[0] ) . '" width="' . (int) $phone[1] . '" height="' . (int) $phone[2] . '">' : '' )
            . '<img src="' . esc_url( $image[0] ) . '" width="' . (int) $image[1] . '" height="' . (int) $image[2] . '" alt="' . esc_attr( $ad['name'] ) . '" loading="lazy"></picture>';
        $hide  = $i ? ' hidden' : '';
        $html .= $ad['url']
            ? '<a class="rh-sponsor" href="' . esc_url( rowhome_ad_link( $ad, $spot ) ) . '" target="_blank" rel="sponsored noopener"' . $hide . '>' . $img . '</a>'
            : '<span class="rh-sponsor"' . $hide . '>' . $img . '</span>';
    }
    if ( count( $ads ) > 1 ) {
        $html .= '<script>(function(s){var a=s.parentNode.querySelectorAll(".rh-sponsor"),n=Math.floor(Math.random()*a.length);a.forEach(function(e,i){e.hidden=i!==n})})(document.currentScript);</script>';
    }
    return $html;
}

/** Saved pages must not outlive a sponsor's start or end date. */
function rowhome_ad_cache_until_next_change() {
    $next = 0;
    foreach ( is_admin() ? array() : rowhome_ad_all_sponsors() as $ad ) {
        $state = rowhome_ad_state( $ad['start'], $ad['end'] );
        $day   = 'later' === $state ? $ad['start'] : ( 'on' === $state && $ad['end'] ? $ad['end'] . ' +1 day' : '' );
        $time  = $day ? ( new DateTimeImmutable( $day, wp_timezone() ) )->getTimestamp() : 0;
        if ( $time && ( ! $next || $time < $next ) ) {
            $next = $time;
        }
    }
    if ( $next && $next - time() < WEEK_IN_SECONDS ) {
        do_action( 'litespeed_control_set_ttl', max( 60, $next - time() ) );
    }
}
add_action( 'wp', 'rowhome_ad_cache_until_next_change' );

/** Tiles for the homepage directory strip: sponsors first, then open spaces. */
function rowhome_ad_directory_tiles( $n = 8 ) {
    $out = array();
    foreach ( array_slice( rowhome_ad_sponsors( 'directory' ), 0, $n ) as $ad ) {
        $out[] = array(
            'name' => $ad['name'],
            'url'  => $ad['url'] ? rowhome_ad_link( $ad, 'directory' ) : '',
            'img'  => get_the_post_thumbnail_url( $ad['id'], 'large' ),
        );
    }
    foreach ( array( 'restaurant', 'corner store', 'open house', 'salon', 'gallery', 'crew', 'wedding hall', 'grand opening' ) as $what ) {
        if ( count( $out ) < $n ) {
            $out[] = array( 'name' => $what, 'url' => home_url( '/advertise/' ), 'img' => '' );
        }
    }
    return $out;
}

/* ------------------------------------------------------------------
 * Admin: sponsor ads
 * ---------------------------------------------------------------- */

function rowhome_ad_boxes() {
    add_meta_box( 'rh-ad-details', 'Where, when and link', 'rowhome_ad_box', 'rowhome_ad', 'normal', 'high' );
}
add_action( 'add_meta_boxes_rowhome_ad', 'rowhome_ad_boxes' );

function rowhome_ad_box( $post ) {
    $get    = function ( $k ) use ( $post ) { return get_post_meta( $post->ID, '_rh_ad_' . $k, true ); };
    $chosen = (array) $get( 'spots' );
    $shapes = rowhome_ad_shapes();
    $phone  = (int) $get( 'phone' );
    wp_nonce_field( 'rowhome_ad_save', 'rowhome_ad_nonce' );
    ?>
    <p>Type the advertiser’s name in the title, then choose the ad image in the “Ad image” box.</p>
    <p><label><strong>Link when someone clicks</strong><br>
        <input type="url" name="rh_ad[url]" value="<?php echo esc_attr( $get( 'url' ) ); ?>" class="widefat" placeholder="https://"></label></p>
    <p><label><strong>First day</strong> <input type="date" name="rh_ad[start]" value="<?php echo esc_attr( $get( 'start' ) ); ?>"></label>
        &nbsp; <label><strong>Last day</strong> <input type="date" name="rh_ad[end]" value="<?php echo esc_attr( $get( 'end' ) ); ?>"></label><br>
        <span class="description">Leave blank to start now or run until you remove it.</span></p>
    <fieldset><legend><strong>Where it shows</strong></legend>
        <?php foreach ( rowhome_ad_spots() as $key => $spot ) : ?>
            <label style="display:block;margin:6px 0"><input type="checkbox" name="rh_ad[spots][]" value="<?php echo esc_attr( $key ); ?>" <?php checked( in_array( $key, $chosen, true ) ); ?>>
                <?php echo esc_html( $spot['name'] ); ?>
                <span class="description">(<?php echo esc_html( 'tile' === $spot['shape'] ? '600 × 800' : $shapes[ $spot['shape'] ]['size'] ); ?>)</span></label>
        <?php endforeach; ?>
        <p class="description">If two advertisers share a spot, visitors see one or the other at random.</p>
    </fieldset>
    <p><strong>Phone version of the image</strong> (optional, 320 × 50 or 320 × 100)<br>
        <input type="hidden" name="rh_ad[phone]" id="rh-ad-phone" value="<?php echo $phone ? (int) $phone : ''; ?>">
        <span id="rh-ad-phone-preview"><?php echo $phone ? wp_get_attachment_image( $phone, 'medium' ) : ''; ?></span><br>
        <button type="button" class="button" id="rh-ad-phone-pick">Choose image</button>
        <button type="button" class="button-link" id="rh-ad-phone-clear">Remove</button></p>
    <script>
    jQuery(function($){
        var frame;
        $('#rh-ad-phone-pick').on('click',function(){
            frame=frame||wp.media({title:'Phone version',library:{type:'image'},multiple:false}).on('select',function(){
                var a=frame.state().get('selection').first().toJSON();
                $('#rh-ad-phone').val(a.id);$('#rh-ad-phone-preview').empty().append($('<img>',{src:a.url,css:{maxWidth:320}}));
            });
            frame.open();
        });
        $('#rh-ad-phone-clear').on('click',function(){$('#rh-ad-phone').val('');$('#rh-ad-phone-preview').empty();});
    });
    </script>
    <?php
}

function rowhome_ad_admin_media() {
    $screen = get_current_screen();
    if ( $screen && 'rowhome_ad' === $screen->id ) {
        wp_enqueue_media();
    }
}
add_action( 'admin_enqueue_scripts', 'rowhome_ad_admin_media' );

function rowhome_ad_save( $post_id ) {
    if ( ! isset( $_POST['rowhome_ad_nonce'], $_POST['rh_ad'] ) || ! wp_verify_nonce( sanitize_key( $_POST['rowhome_ad_nonce'] ), 'rowhome_ad_save' )
        || ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }
    $in   = (array) wp_unslash( $_POST['rh_ad'] );
    $date = function ( $v ) { return preg_match( '/^\d{4}-\d{2}-\d{2}$/', (string) $v ) ? $v : ''; };
    update_post_meta( $post_id, '_rh_ad_url', esc_url_raw( $in['url'] ?? '', array( 'http', 'https', 'mailto', 'tel' ) ) );
    update_post_meta( $post_id, '_rh_ad_start', $date( $in['start'] ?? '' ) );
    update_post_meta( $post_id, '_rh_ad_end', $date( $in['end'] ?? '' ) );
    update_post_meta( $post_id, '_rh_ad_phone', absint( $in['phone'] ?? 0 ) );
    update_post_meta( $post_id, '_rh_ad_spots', array_values( array_intersect( (array) ( $in['spots'] ?? array() ), array_keys( rowhome_ad_spots() ) ) ) );
}
add_action( 'save_post_rowhome_ad', 'rowhome_ad_save' );

/** Show ad changes to visitors right away, including when an ad is trashed. */
function rowhome_ad_purge( $post_id, $post ) {
    if ( 'rowhome_ad' === $post->post_type && ! wp_is_post_revision( $post_id ) && 'auto-draft' !== $post->post_status ) {
        do_action( 'litespeed_purge_all' );
    }
}
add_action( 'save_post', 'rowhome_ad_purge', 99, 2 );

function rowhome_ad_columns( $columns ) {
    return array( 'cb' => $columns['cb'], 'title' => 'Advertiser', 'rh_state' => 'Status', 'rh_spots' => 'Where', 'rh_dates' => 'Dates' );
}
add_filter( 'manage_rowhome_ad_posts_columns', 'rowhome_ad_columns' );

function rowhome_ad_column( $column, $id ) {
    $start = (string) get_post_meta( $id, '_rh_ad_start', true );
    $end   = (string) get_post_meta( $id, '_rh_ad_end', true );
    $spots = array_filter( (array) get_post_meta( $id, '_rh_ad_spots', true ) );
    if ( 'rh_state' === $column ) {
        $state = array( 'on' => 'Running', 'later' => 'Starts later', 'over' => 'Ended' )[ rowhome_ad_state( $start, $end ) ];
        if ( 'publish' !== get_post_status( $id ) ) {
            $state = 'Not published';
        } elseif ( ! has_post_thumbnail( $id ) ) {
            $state = 'Needs an image';
        } elseif ( ! $spots ) {
            $state = 'Needs a spot';
        }
        echo esc_html( $state );
    } elseif ( 'rh_spots' === $column ) {
        echo wp_kses_post( implode( '<br>', array_map( 'esc_html', wp_list_pluck( array_intersect_key( rowhome_ad_spots(), array_flip( $spots ) ), 'name' ) ) ) );
    } elseif ( 'rh_dates' === $column ) {
        echo esc_html( ( $start ? $start : 'Now' ) . ' to ' . ( $end ? $end : 'no end date' ) );
    }
}
add_action( 'manage_rowhome_ad_posts_custom_column', 'rowhome_ad_column', 10, 2 );

/* ------------------------------------------------------------------
 * Admin: Google and other networks
 * ---------------------------------------------------------------- */

function rowhome_ad_menu() {
    add_submenu_page( 'edit.php?post_type=rowhome_ad', 'Google and networks', 'Google and networks', 'manage_options', 'rowhome-ads', 'rowhome_ad_settings_page' );
}
add_action( 'admin_menu', 'rowhome_ad_menu' );

function rowhome_ad_settings_init() {
    register_setting( 'rowhome_ads', 'rowhome_ads', array( 'type' => 'array', 'sanitize_callback' => 'rowhome_ad_sanitize' ) );
}
add_action( 'admin_init', 'rowhome_ad_settings_init' );

function rowhome_ad_sanitize( $in ) {
    $in  = (array) $in;
    $old = (array) get_option( 'rowhome_ads', array() );
    $out = array( 'publisher' => rowhome_ad_clean_publisher( $in['publisher'] ?? '' ), 'units' => array(), 'codes' => array() );
    if ( ! empty( $in['publisher'] ) && ! $out['publisher'] ) {
        add_settings_error( 'rowhome_ads', 'publisher', 'That publisher ID doesn’t look right. It should look like pub-1234567890123456.' );
    }
    foreach ( array_keys( rowhome_ad_shapes() ) as $shape ) {
        $out['units'][ $shape ] = preg_replace( '/\D/', '', (string) ( $in['units'][ $shape ] ?? '' ) );
    }
    $out['adstxt'] = sanitize_textarea_field( $in['adstxt'] ?? '' );
    // Raw code runs on every page, so only people allowed to post raw code may change it.
    $may           = current_user_can( 'unfiltered_html' );
    $out['codes']  = $may ? array_map( 'trim', array_intersect_key( (array) ( $in['codes'] ?? array() ), rowhome_ad_shapes() ) ) : ( $old['codes'] ?? array() );
    $out['head']   = $may ? trim( (string) ( $in['head'] ?? '' ) ) : ( $old['head'] ?? '' );
    return $out;
}

add_action( 'update_option_rowhome_ads', function () { do_action( 'litespeed_purge_all' ); } );
add_action( 'add_option_rowhome_ads', function () { do_action( 'litespeed_purge_all' ); } );

function rowhome_ad_settings_page() {
    $s = rowhome_ad_settings();
    ?>
    <div class="wrap">
        <h1>Google and networks</h1>
        <?php settings_errors(); ?>
        <p>Sponsor ads you add yourself always come first. Google fills the spots nobody has booked, and RowHome’s own promos fill the rest.</p>
        <form method="post" action="options.php">
            <?php settings_fields( 'rowhome_ads' ); ?>
            <h2>Google AdSense</h2>
            <table class="form-table" role="presentation">
                <tr><th scope="row"><label for="rh-pub">Publisher ID</label></th>
                    <td><input id="rh-pub" class="regular-text" name="rowhome_ads[publisher]" value="<?php echo esc_attr( $s['publisher'] ); ?>" placeholder="pub-1234567890123456">
                    <p class="description">In AdSense: Account, then Settings, then Account information. Saving this adds Google’s code and your <a href="<?php echo esc_url( home_url( '/ads.txt' ) ); ?>" target="_blank">ads.txt</a> file to the site, which is what Google checks when it reviews you.</p></td></tr>
                <?php foreach ( rowhome_ad_shapes() as $key => $shape ) : ?>
                <tr><th scope="row"><label for="rh-unit-<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $shape['name'] ); ?>: ad unit number</label></th>
                    <td><input id="rh-unit-<?php echo esc_attr( $key ); ?>" class="regular-text" name="rowhome_ads[units][<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( $s['units'][ $key ] ?? '' ); ?>" placeholder="1234567890"></td></tr>
                <?php endforeach; ?>
            </table>
            <p>These are already filled in for RowHome’s account. Only change them if you switch accounts or make new ad units. In AdSense the number is under Ads, then By ad unit, and is called <code>data-ad-slot</code>.</p>

            <h2>Another ad network (optional)</h2>
            <p>Paste code from a different network here. If a box has code in it, it’s used instead of Google for that shape.</p>
            <table class="form-table" role="presentation">
                <?php foreach ( rowhome_ad_shapes() as $key => $shape ) : ?>
                <tr><th scope="row"><label for="rh-code-<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $shape['name'] ); ?></label></th>
                    <td><textarea id="rh-code-<?php echo esc_attr( $key ); ?>" class="large-text code" rows="3" name="rowhome_ads[codes][<?php echo esc_attr( $key ); ?>]"><?php echo esc_textarea( $s['codes'][ $key ] ?? '' ); ?></textarea></td></tr>
                <?php endforeach; ?>
                <tr><th scope="row"><label for="rh-head">Code for the page head</label></th>
                    <td><textarea id="rh-head" class="large-text code" rows="3" name="rowhome_ads[head]"><?php echo esc_textarea( $s['head'] ); ?></textarea></td></tr>
                <tr><th scope="row"><label for="rh-adstxt">Extra ads.txt lines</label></th>
                    <td><textarea id="rh-adstxt" class="large-text code" rows="3" name="rowhome_ads[adstxt]"><?php echo esc_textarea( $s['adstxt'] ); ?></textarea></td></tr>
            </table>
            <?php submit_button( 'Save' ); ?>
        </form>
    </div>
    <?php
}
