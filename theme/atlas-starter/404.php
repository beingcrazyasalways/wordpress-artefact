<?php
/**
 * The template for displaying 404 pages (not found).
 *
 * @package Atlas_Starter
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main id="main" class="site-main">
	<div class="container">
		<section class="error-404 not-found">
			<p class="error-code" aria-hidden="true">404</p>
			<h1><?php esc_html_e( 'Oops! That page can’t be found.', 'atlas-starter' ); ?></h1>
			<p><?php esc_html_e( 'It looks like nothing was found at this location. Try a search, or head back home.', 'atlas-starter' ); ?></p>

			<?php get_search_form(); ?>

			<p>
				<a class="btn btn-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<?php esc_html_e( 'Back to home', 'atlas-starter' ); ?>
				</a>
			</p>

			<?php
			// Recent posts give lost visitors somewhere useful to go.
			$atlas_recent = new WP_Query(
				array(
					'posts_per_page'      => 3,
					'post_status'         => 'publish',
					'ignore_sticky_posts' => true,
					'no_found_rows'       => true,
				)
			);

			if ( $atlas_recent->have_posts() ) :
				?>
				<h2><?php esc_html_e( 'Recent posts', 'atlas-starter' ); ?></h2>
				<div class="posts-grid">
					<?php
					while ( $atlas_recent->have_posts() ) :
						$atlas_recent->the_post();
						get_template_part( 'template-parts/content' );
					endwhile;
					?>
				</div>
				<?php
				wp_reset_postdata();
			endif;
			?>
		</section>
	</div>
</main>

<?php
get_footer();
