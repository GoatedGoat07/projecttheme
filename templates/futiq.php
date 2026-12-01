<?php
$screen = futiq_screen();
$navigation = array( 'home' => 'Home', 'tactics' => 'Meta Tactics', 'squads' => 'Meta Squads', 'tiers' => 'Tier List' );
?>
<!doctype html>
<html <?php language_attributes(); ?>><head>
<meta charset="<?php bloginfo( 'charset' ); ?>"><meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?></head>
<body <?php body_class( 'fq fq-' . $screen ); ?>><?php wp_body_open(); ?>
<header class="fq-nav"><?php get_template_part( 'template-parts/components/logo' ); ?>
<button class="fq-menu" aria-expanded="false" aria-controls="fq-links" aria-label="Menu"><img src="<?php echo futiq_asset('menu.svg'); ?>" width="40" height="35" alt=""></button>
<nav id="fq-links" aria-label="FUTIQ"><?php foreach ( $navigation as $key => $label ) : ?>
<a href="<?php echo esc_url( futiq_url( $key ) ); ?>" <?php if ( $key === $screen || ( 'player' === $screen && 'home' === $key ) ) echo 'aria-current="page"'; ?>><?php echo esc_html( $label ); ?></a>
<?php endforeach; ?></nav></header>
<main class="fq-main"><?php
if ( 'player' === $screen && is_front_page() ) {
	$profile = get_post( futiq_page_id('player') );
	if ($profile) echo apply_filters('the_content', $profile->post_content);
} else {
	while (have_posts()) { the_post(); the_content(); }
}
?></main>
<footer class="fq-footer"><div class="fq-social"><strong>Follow FUTIQ on social media!</strong><img src="<?php echo futiq_asset('social.svg'); ?>" alt="Social media"></div>
<strong class="fq-brand">FUT<span>IQ</span></strong>
<p>FUTIQ is an independent fan-made platform and is not affiliated with, endorsed by, or sponsored by Electronic Arts Inc. or EA SPORTS. All EA SPORTS FC trademarks, player images, game assets, and related materials are the property of their respective owners.</p>
<p><?php if ( get_privacy_policy_url() ) : ?><a href="<?php echo esc_url(get_privacy_policy_url()); ?>">Privacy Policy</a> · <?php endif; ?><a href="<?php echo esc_url(get_permalink(get_page_by_path('imprint'))); ?>">Imprint</a></p>
<p>© 2026 FUTIQ. All rights reserved.</p></footer>
<?php wp_footer(); ?></body></html>
