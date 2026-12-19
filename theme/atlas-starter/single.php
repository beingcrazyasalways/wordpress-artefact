<?php
/**
 * The template for displaying all single posts.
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
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
				<header class="entry-header">
					<h1 class="entry-title"><?php the_title(); ?></h1>
					<div class="entry-meta">
						<span>
							<?php
							printf(
								/* translators: %s: author name. */
								esc_html__( 'By %s', 'atlas-starter' ),
								esc_html( get_the_author() )
							);
							?>
						</span>
						<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
							<?php echo esc_html( get_the_date() ); ?>
						</time>
						<?php
						$atlas_categories = get_the_category_list( ', ' );
						if ( $atlas_categories ) :
							?>
							<span><?php echo wp_kses_post( $atlas_categories ); ?></span>
						<?php endif; ?>
					</div>
				</header>

				<?php if ( has_post_thumbnail() ) : ?>
					<figure class="post-thumbnail">
						<?php the_post_thumbnail( 'large' ); ?>
					</figure>
				<?php endif; ?>

				<div class="entry-content">
					<?php
					the_content();

					wp_link_pages(
						array(
							'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'atlas-starter' ),
							'after'  => '</div>',
						)
					);
					?>
				</div>

				<?php
				$atlas_tags = get_the_tag_list( '<div class="entry-tags"><span>' . esc_html__( 'Tagged:', 'atlas-starter' ) . '</span> ', ', ', '</div>' );
				if ( $atlas_tags ) :
					echo wp_kses_post( $atlas_tags );
				endif;
				?>
			</article>

			<nav class="post-navigation" aria-label="<?php esc_attr_e( 'Post navigation', 'atlas-starter' ); ?>">
				<div class="nav-previous"><?php previous_post_link( '%link', esc_html__( '← %title', 'atlas-starter' ) ); ?></div>
				<div class="nav-next"><?php next_post_link( '%link', esc_html__( '%title →', 'atlas-starter' ) ); ?></div>
			</nav>

			<?php
			// Comments: only load the template when comments are open or exist.
			if ( comments_open() || get_comments_number() ) {
				comments_template();
			}
			?>
		<?php endwhile; ?>
	</div>
</main>

<?php
get_footer();
