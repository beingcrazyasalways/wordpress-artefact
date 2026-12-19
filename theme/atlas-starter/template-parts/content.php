<?php
/**
 * Template part for displaying a post card in grids and archives.
 *
 * Used by index.php via get_template_part( 'template-parts/content' ).
 *
 * @package Atlas_Starter
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'card' ); ?>>
	<?php if ( has_post_thumbnail() ) : ?>
		<a class="card-thumb" href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
			<?php the_post_thumbnail( 'medium_large' ); ?>
		</a>
	<?php endif; ?>

	<div class="card-body">
		<div class="card-meta">
			<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
				<?php echo esc_html( get_the_date() ); ?>
			</time>
			<?php
			$atlas_categories = get_the_category_list( ', ' );
			if ( $atlas_categories ) :
				?>
				<span aria-hidden="true">·</span>
				<span><?php echo wp_kses_post( $atlas_categories ); ?></span>
			<?php endif; ?>
		</div>

		<h2 class="card-title">
			<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
		</h2>

		<div class="card-excerpt">
			<?php the_excerpt(); ?>
		</div>

		<a class="card-link" href="<?php the_permalink(); ?>">
			<?php
			printf(
				/* translators: %s: post title. */
				esc_html__( 'Read more about %s', 'atlas-starter' ),
				esc_html( get_the_title() )
			);
			?>
			<span aria-hidden="true">→</span>
		</a>
	</div>
</article>
