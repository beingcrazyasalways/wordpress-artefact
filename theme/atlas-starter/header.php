<?php
/**
 * The header for our theme.
 *
 * Displays the <head> section and the top navigation.
 *
 * @package Atlas_Starter
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php echo esc_attr( get_bloginfo( 'charset' ) ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link screen-reader-text" href="#main">
	<?php esc_html_e( 'Skip to content', 'atlas-starter' ); ?>
</a>

<header class="site-header">
	<div class="container header-inner">
		<div class="site-branding">
			<?php
			if ( has_custom_logo() ) {
				the_custom_logo();
			}
			?>
			<div class="site-branding-text">
				<?php if ( is_front_page() && is_home() ) : ?>
					<h1 class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></a></h1>
				<?php else : ?>
					<p class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></a></p>
				<?php endif; ?>

				<?php
				$atlas_description = get_bloginfo( 'description', 'display' );
				if ( $atlas_description || is_customize_preview() ) :
					?>
					<p class="site-description"><?php echo esc_html( $atlas_description ); ?></p>
				<?php endif; ?>
			</div>
		</div>

		<button class="menu-toggle" id="menu-toggle" aria-controls="site-navigation" aria-expanded="false">
			<?php esc_html_e( 'Menu', 'atlas-starter' ); ?>
		</button>

		<nav class="main-navigation" id="site-navigation" aria-label="<?php esc_attr_e( 'Primary', 'atlas-starter' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'menu_id'        => 'primary-menu',
					'container'      => false,
					'fallback_cb'    => 'atlas_starter_fallback_menu',
				)
			);
			?>
		</nav>
	</div>
</header>
