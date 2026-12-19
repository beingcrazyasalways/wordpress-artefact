<?php
/**
 * The main template file — blog index and fallback for all listings.
 *
 * @package Atlas_Starter
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main id="main">
	<?php if ( is_front_page() ) : ?>
		<section class="hero" aria-labelledby="hero-title">
			<div class="container">
				<p class="hero-eyebrow"><?php esc_html_e( 'Atlas Starter', 'atlas-starter' ); ?></p>
				<h1 class="hero-title" id="hero-title">
					<?php esc_html_e( 'A clean foundation for your next site.', 'atlas-starter' ); ?>
				</h1>
				<p class="hero-lead">
					<?php esc_html_e( 'Responsive, accessible and easy to customise — change the accent colour in the Customizer and make it yours.', 'atlas-starter' ); ?>
				</p>
				<div class="hero-actions">
					<a class="btn btn-primary" href="#latest">
						<?php esc_html_e( 'See the latest posts', 'atlas-starter' ); ?>
					</a>
					<?php
					$atlas_about_page = get_page_by_path( 'about' );
					if ( $atlas_about_page ) :
						?>
						<a class="btn btn-ghost" href="<?php echo esc_url( get_permalink( $atlas_about_page ) ); ?>">
							<?php esc_html_e( 'About', 'atlas-starter' ); ?>
						</a>
					<?php endif; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<div class="container">
		<div class="site-main">
			<div class="section-head" id="latest">
				<div>
					<h2 class="section-title">
						<?php
						if ( is_home() ) {
							esc_html_e( 'Latest posts', 'atlas-starter' );
						} elseif ( is_archive() ) {
							the_archive_title();
						} elseif ( is_search() ) {
							printf(
								/* translators: %s: search query. */
								esc_html__( 'Search results for: %s', 'atlas-starter' ),
								// false = raw query; we escape it ourselves to avoid double-escaping.
								esc_html( get_search_query( false ) )
							);
						} else {
							esc_html_e( 'Posts', 'atlas-starter' );
						}
						?>
					</h2>
					<?php if ( is_archive() && get_the_archive_description() ) : ?>
						<div class="section-lead"><?php the_archive_description(); ?></div>
					<?php endif; ?>
				</div>
			</div>

			<?php if ( have_posts() ) : ?>
				<div class="posts-grid">
					<?php
					while ( have_posts() ) :
						the_post();
						get_template_part( 'template-parts/content' );
					endwhile;
					?>
				</div>

				<?php
				the_posts_pagination(
					array(
						'mid_size'  => 2,
						'prev_text' => esc_html__( '← Previous', 'atlas-starter' ),
						'next_text' => esc_html__( 'Next →', 'atlas-starter' ),
					)
				);
				?>
			<?php else : ?>
				<section class="no-results">
					<h2><?php esc_html_e( 'Nothing found', 'atlas-starter' ); ?></h2>
					<p><?php esc_html_e( 'It looks like nothing was found here. Try a search instead.', 'atlas-starter' ); ?></p>
					<?php get_search_form(); ?>
				</section>
			<?php endif; ?>
		</div>
	</div>
</main>

<?php
get_footer();
