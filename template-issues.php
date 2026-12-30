<?php
/**
 * Template Name: Magazine Issues Archive
 *
 * Archive of Philadelphia RowHome Magazine print issues.
 * Covers and issue data come from the magazine's Issuu library
 * (https://issuu.com/philadelphiarowhomemagazine). Add a new issue to
 * the top of inc/content/issues.php and drop its cover in assets/images/issues/.
 *
 * @package RowHome_Magazine
 * @since 1.0.0
 */

get_header();

$rh_issuu_profile = 'https://issuu.com/philadelphiarowhomemagazine';
$rh_cover_base    = get_template_directory_uri() . '/assets/images/issues/';

$magazine_issues = include get_template_directory() . '/inc/content/issues.php'; // Newest first.

$rh_issue_url = function ( $issue ) use ( $rh_issuu_profile ) {
    return $rh_issuu_profile . '/docs/' . $issue['issuu'];
};
?>

<div id="primary" class="content-area">
    <main id="main" class="site-main">

        <!-- Page Hero -->
        <div class="issues-hero">
            <div class="container">
                <p class="issues-hero__eyebrow">Philadelphia RowHome Magazine</p>
                <h1 class="issues-hero__title">In the Magazine</h1>
                <p class="issues-hero__subtitle">Every issue since 2004 tells the story of Philadelphia one block at a time. Read recent issues online, or subscribe to get the print edition at home.</p>
                <a href="<?php echo esc_url( home_url( '/subscribe/' ) ); ?>" class="subscribe-btn">Subscribe to the Print Edition</a>
            </div>
        </div>

        <div class="container">

            <!-- Latest Issue Feature -->
            <?php $latest = $magazine_issues[0]; ?>
            <section class="issues-latest">
                <div class="section-header">
                    <h2 class="section-title">Current Issue</h2>
                </div>
                <div class="issues-latest__card">
                    <div class="issues-latest__cover">
                        <a href="<?php echo esc_url( $rh_issue_url( $latest ) ); ?>" target="_blank" rel="noopener">
                            <img
                                src="<?php echo esc_url( $rh_cover_base . $latest['cover'] ); ?>"
                                alt="<?php echo esc_attr( 'Philadelphia RowHome Magazine ' . $latest['season'] . ' cover' ); ?>"
                                width="640" height="831"
                            >
                        </a>
                        <span class="issues-latest__badge">Latest Issue</span>
                    </div>
                    <div class="issues-latest__content">
                        <p class="issues-latest__number"><?php echo esc_html( $latest['number'] ); ?> &mdash; <?php echo esc_html( $latest['months'] ); ?></p>
                        <h2 class="issues-latest__title"><?php echo wp_kses_post( $latest['title'] ); ?></h2>
                        <p class="issues-latest__desc"><?php echo wp_kses_post( $latest['blurb'] ); ?></p>
                        <div class="issues-latest__actions">
                            <a href="<?php echo esc_url( $rh_issue_url( $latest ) ); ?>" class="subscribe-btn-primary" target="_blank" rel="noopener">Read This Issue Online</a>
                            <a href="<?php echo esc_url( home_url( '/subscribe/' ) ); ?>" class="subscribe-btn-secondary">Get It in Print</a>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Past Issues Grid -->
            <section class="issues-archive">
                <div class="section-header">
                    <h2 class="section-title">Past Issues</h2>
                </div>

                <div class="issues-grid">
                    <?php foreach ( $magazine_issues as $index => $issue ) :
                        if ( $index === 0 ) {
                            continue; // Latest issue is shown above.
                        }
                    ?>
                    <div class="issue-card<?php echo ! empty( $issue['featured'] ) ? ' issue-card--featured' : ''; ?>">
                        <a href="<?php echo esc_url( $rh_issue_url( $issue ) ); ?>" class="issue-card__link" target="_blank" rel="noopener">
                            <div class="issue-card__cover">
                                <img
                                    src="<?php echo esc_url( $rh_cover_base . $issue['cover'] ); ?>"
                                    alt="<?php echo esc_attr( 'Philadelphia RowHome Magazine ' . $issue['season'] . ' cover' ); ?>"
                                    width="640" height="831"
                                    loading="lazy"
                                >
                                <?php if ( ! empty( $issue['featured'] ) ) : ?>
                                    <span class="issue-card__badge">Awards Issue</span>
                                <?php endif; ?>
                                <div class="issue-card__overlay">
                                    <span class="issue-card__read-btn">Read Online</span>
                                </div>
                            </div>
                            <div class="issue-card__meta">
                                <p class="issue-card__number"><?php echo esc_html( $issue['number'] ); ?></p>
                                <h3 class="issue-card__title"><?php echo wp_kses_post( $issue['title'] ); ?></h3>
                                <p class="issue-card__date"><?php echo esc_html( $issue['season'] ); ?></p>
                            </div>
                        </a>
                    </div>
                    <?php endforeach; ?>
                </div>

                <p class="issues-archive__more">Looking for something older? The full library of back issues is on <a href="<?php echo esc_url( $rh_issuu_profile ); ?>" target="_blank" rel="noopener">our Issuu page</a>.</p>
            </section>

            <!-- Subscribe CTA Banner -->
            <div class="issues-subscribe-cta">
                <div class="issues-subscribe-cta__content">
                    <h2>Never Miss an Issue</h2>
                    <p>Philadelphia RowHome Magazine is published four times a year. Subscribe to have the print edition delivered to your door.</p>
                </div>
                <div class="issues-subscribe-cta__actions">
                    <a href="<?php echo esc_url( home_url( '/subscribe/' ) ); ?>" class="subscribe-btn-primary">Subscribe</a>
                    <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="subscribe-btn-secondary">Contact Us</a>
                </div>
            </div>

        </div><!-- .container -->

    </main><!-- #main -->
</div><!-- #primary -->

<?php get_footer(); ?>
