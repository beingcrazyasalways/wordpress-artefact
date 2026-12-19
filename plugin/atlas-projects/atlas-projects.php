<?php
/**
 * Plugin Name: Atlas Projects
 * Plugin URI: https://github.com/beingcrazyasalways/wordpress-artefact
 * Description: Adds a Projects custom post type with a project-type taxonomy, a [atlas_projects] shortcode grid, and a small settings page. Built as a public proof artefact for portfolio-style WordPress work.
 * Version: 1.0.0
 * Author: Suryansh Thakur
 * Author URI: https://github.com/beingcrazyasalways
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: atlas-projects
 * Domain Path: /languages
 * Requires at least: 6.0
 * Requires PHP: 7.4
 *
 * @package Atlas_Projects
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ATLAS_PROJECTS_VERSION', '1.0.0' );
define( 'ATLAS_PROJECTS_OPTION', 'atlas_projects_options' );

/**
 * Load translations.
 */
function atlas_projects_load_textdomain() {
	load_plugin_textdomain( 'atlas-projects', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
}
add_action( 'plugins_loaded', 'atlas_projects_load_textdomain' );

/**
 * Register the Projects custom post type and its taxonomy.
 */
function atlas_projects_register_types() {
	$labels = array(
		'name'                  => esc_html_x( 'Projects', 'post type general name', 'atlas-projects' ),
		'singular_name'         => esc_html_x( 'Project', 'post type singular name', 'atlas-projects' ),
		'menu_name'             => esc_html_x( 'Projects', 'admin menu', 'atlas-projects' ),
		'name_admin_bar'        => esc_html_x( 'Project', 'add new on admin bar', 'atlas-projects' ),
		'add_new'               => esc_html__( 'Add New', 'atlas-projects' ),
		'add_new_item'          => esc_html__( 'Add New Project', 'atlas-projects' ),
		'new_item'              => esc_html__( 'New Project', 'atlas-projects' ),
		'edit_item'             => esc_html__( 'Edit Project', 'atlas-projects' ),
		'view_item'             => esc_html__( 'View Project', 'atlas-projects' ),
		'all_items'             => esc_html__( 'All Projects', 'atlas-projects' ),
		'search_items'          => esc_html__( 'Search Projects', 'atlas-projects' ),
		'parent_item_colon'     => esc_html__( 'Parent Project:', 'atlas-projects' ),
		'not_found'             => esc_html__( 'No projects found.', 'atlas-projects' ),
		'not_found_in_trash'    => esc_html__( 'No projects found in Trash.', 'atlas-projects' ),
		'featured_image'        => esc_html__( 'Project cover image', 'atlas-projects' ),
		'set_featured_image'    => esc_html__( 'Set cover image', 'atlas-projects' ),
		'remove_featured_image' => esc_html__( 'Remove cover image', 'atlas-projects' ),
		'use_featured_image'    => esc_html__( 'Use as cover image', 'atlas-projects' ),
	);

	$args = array(
		'labels'             => $labels,
		'public'             => true,
		'publicly_queryable' => true,
		'show_ui'            => true,
		'show_in_menu'       => true,
		'query_var'          => true,
		'rewrite'            => array( 'slug' => 'projects' ),
		'capability_type'    => 'post',
		'has_archive'        => true,
		'hierarchical'       => false,
		'menu_position'      => 20,
		'menu_icon'          => 'dashicons-portfolio',
		'supports'           => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions' ),
		'show_in_rest'       => true, // Exposes the CPT to the block editor + REST API.
	);

	register_post_type( 'atlas_project', $args );

	$tax_labels = array(
		'name'              => esc_html_x( 'Project Types', 'taxonomy general name', 'atlas-projects' ),
		'singular_name'     => esc_html_x( 'Project Type', 'taxonomy singular name', 'atlas-projects' ),
		'search_items'      => esc_html__( 'Search Project Types', 'atlas-projects' ),
		'all_items'         => esc_html__( 'All Project Types', 'atlas-projects' ),
		'parent_item'       => esc_html__( 'Parent Project Type', 'atlas-projects' ),
		'parent_item_colon' => esc_html__( 'Parent Project Type:', 'atlas-projects' ),
		'edit_item'         => esc_html__( 'Edit Project Type', 'atlas-projects' ),
		'update_item'       => esc_html__( 'Update Project Type', 'atlas-projects' ),
		'add_new_item'      => esc_html__( 'Add New Project Type', 'atlas-projects' ),
		'new_item_name'     => esc_html__( 'New Project Type Name', 'atlas-projects' ),
		'menu_name'         => esc_html__( 'Project Types', 'atlas-projects' ),
	);

	register_taxonomy(
		'project_type',
		array( 'atlas_project' ),
		array(
			'hierarchical'      => true, // Categories-style, not tags.
			'labels'            => $tax_labels,
			'show_ui'           => true,
			'show_admin_column' => true,
			'query_var'         => true,
			'rewrite'           => array( 'slug' => 'project-type' ),
			'show_in_rest'      => true,
		)
	);
}
add_action( 'init', 'atlas_projects_register_types' );

/**
 * On activation: register types first, then flush rewrite rules so the
 * /projects/ URLs work immediately without a manual permalink save.
 */
function atlas_projects_activate() {
	atlas_projects_register_types();
	flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'atlas_projects_activate' );

/**
 * On deactivation: flush rewrite rules to remove our routes cleanly.
 */
function atlas_projects_deactivate() {
	flush_rewrite_rules();
}
register_deactivation_hook( __FILE__, 'atlas_projects_deactivate' );

/**
 * Default options, merged with saved values.
 *
 * @return array{columns:int, show_excerpt:bool}
 */
function atlas_projects_get_options() {
	$defaults = array(
		'columns'      => 3,
		'show_excerpt' => true,
	);

	$saved = get_option( ATLAS_PROJECTS_OPTION, array() );
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}

	return wp_parse_args( $saved, $defaults );
}

/**
 * Sanitize the options array before saving.
 *
 * This is the sanitize_callback passed to register_setting(); WordPress
 * runs it on every save, so nothing unsanitised ever reaches the database.
 *
 * @param mixed $input Raw input from the settings form.
 * @return array
 */
function atlas_projects_sanitize_options( $input ) {
	$clean = array();

	if ( ! is_array( $input ) ) {
		$input = array();
	}

	$columns = isset( $input['columns'] ) ? absint( $input['columns'] ) : 3;
	// Clamp to a sensible range: 1–4 columns.
	$clean['columns'] = min( 4, max( 1, $columns ) );

	$clean['show_excerpt'] = ! empty( $input['show_excerpt'] );

	return $clean;
}

/**
 * Register the settings group, section and fields.
 */
function atlas_projects_register_settings() {
	register_setting(
		'atlas_projects_settings_group',
		ATLAS_PROJECTS_OPTION,
		array(
			'type'              => 'array',
			'sanitize_callback' => 'atlas_projects_sanitize_options',
			'default'           => array(
				'columns'      => 3,
				'show_excerpt' => true,
			),
		)
	);

	add_settings_section(
		'atlas_projects_main_section',
		esc_html__( 'Display settings', 'atlas-projects' ),
		'atlas_projects_section_callback',
		'atlas-projects-settings'
	);

	add_settings_field(
		'atlas_projects_columns',
		esc_html__( 'Grid columns', 'atlas-projects' ),
		'atlas_projects_columns_field',
		'atlas-projects-settings',
		'atlas_projects_main_section'
	);

	add_settings_field(
		'atlas_projects_show_excerpt',
		esc_html__( 'Show excerpt', 'atlas-projects' ),
		'atlas_projects_show_excerpt_field',
		'atlas-projects-settings',
		'atlas_projects_main_section'
	);
}
add_action( 'admin_init', 'atlas_projects_register_settings' );

/**
 * Section intro text.
 */
function atlas_projects_section_callback() {
	echo '<p>' . esc_html__( 'Control how the [atlas_projects] shortcode grid is displayed.', 'atlas-projects' ) . '</p>';
}

/**
 * Columns field renderer.
 */
function atlas_projects_columns_field() {
	$options = atlas_projects_get_options();
	?>
	<select name="<?php echo esc_attr( ATLAS_PROJECTS_OPTION ); ?>[columns]" id="atlas-projects-columns">
		<?php for ( $i = 1; $i <= 4; $i++ ) : ?>
			<option value="<?php echo esc_attr( (string) $i ); ?>" <?php selected( $options['columns'], $i ); ?>>
				<?php echo esc_html( (string) $i ); ?>
			</option>
		<?php endfor; ?>
	</select>
	<p class="description"><?php esc_html_e( 'Number of columns in the project grid (1–4).', 'atlas-projects' ); ?></p>
	<?php
}

/**
 * Show-excerpt field renderer.
 */
function atlas_projects_show_excerpt_field() {
	$options = atlas_projects_get_options();
	?>
	<label for="atlas-projects-show-excerpt">
		<input
			type="checkbox"
			name="<?php echo esc_attr( ATLAS_PROJECTS_OPTION ); ?>[show_excerpt]"
			id="atlas-projects-show-excerpt"
			value="1"
			<?php checked( $options['show_excerpt'] ); ?>
		>
		<?php esc_html_e( 'Show the project excerpt on each card', 'atlas-projects' ); ?>
	</label>
	<?php
}

/**
 * Add the settings page under Settings → Atlas Projects.
 *
 * manage_options capability restricts it to administrators.
 */
function atlas_projects_add_settings_page() {
	add_options_page(
		esc_html__( 'Atlas Projects Settings', 'atlas-projects' ),
		esc_html__( 'Atlas Projects', 'atlas-projects' ),
		'manage_options',
		'atlas-projects-settings',
		'atlas_projects_render_settings_page'
	);
}
add_action( 'admin_menu', 'atlas_projects_add_settings_page' );

/**
 * Render the settings page.
 *
 * settings_fields() outputs the nonce + hidden fields and handles the
 * referer check on save via options.php; we also gate the whole screen
 * behind current_user_can as defence in depth.
 */
function atlas_projects_render_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have sufficient permissions to access this page.', 'atlas-projects' ) );
	}
	?>
	<div class="wrap">
		<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
		<form method="post" action="options.php">
			<?php
			settings_fields( 'atlas_projects_settings_group' );
			do_settings_sections( 'atlas-projects-settings' );
			submit_button();
			?>
		</form>
	</div>
	<?php
}

/**
 * Enqueue the shortcode stylesheet — only on pages that actually use it.
 *
 * Checking has_shortcode on the current post avoids loading CSS site-wide
 * for a component that appears on a handful of pages.
 */
function atlas_projects_enqueue_assets() {
	global $post;

	if ( ! ( $post instanceof WP_Post ) ) {
		return;
	}

	if ( has_shortcode( $post->post_content, 'atlas_projects' ) ) {
		wp_enqueue_style(
			'atlas-projects',
			plugin_dir_url( __FILE__ ) . 'assets/css/atlas-projects.css',
			array(),
			ATLAS_PROJECTS_VERSION
		);
	}
}
add_action( 'wp_enqueue_scripts', 'atlas_projects_enqueue_assets' );

/**
 * Shortcode: [atlas_projects count="6" type=""]
 *
 * @param array|string $atts Shortcode attributes.
 * @return string Escaped HTML grid, or a friendly empty-state message.
 */
function atlas_projects_shortcode( $atts ) {
	// WordPress passes an empty string when a shortcode has no attributes.
	if ( ! is_array( $atts ) ) {
		$atts = array();
	}

	$atts = shortcode_atts(
		array(
			'count' => 6,
			'type'  => '',
		),
		$atts,
		'atlas_projects'
	);

	$count = absint( $atts['count'] );
	if ( $count < 1 ) {
		$count = 6;
	}
	// Cap the count so a typo can't request an unbounded query.
	$count = min( $count, 24 );

	$type = sanitize_text_field( $atts['type'] );

	$options = atlas_projects_get_options();
	$columns = min( 4, max( 1, absint( $options['columns'] ) ) );

	$query_args = array(
		'post_type'           => 'atlas_project',
		'post_status'         => 'publish',
		'posts_per_page'      => $count,
		'orderby'             => 'date',
		'order'               => 'DESC',
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true, // We don't paginate the shortcode; skip the count query.
	);

	if ( '' !== $type ) {
		$query_args['tax_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- taxonomy filter is the point of this shortcode.
			array(
				'taxonomy' => 'project_type',
				'field'    => 'slug',
				'terms'    => sanitize_title( $type ),
			),
		);
	}

	$query = new WP_Query( $query_args );

	if ( ! $query->have_posts() ) {
		return '<p class="atlas-projects-empty">' . esc_html__( 'No projects to show yet.', 'atlas-projects' ) . '</p>';
	}

	ob_start();
	?>
	<div class="atlas-projects-grid atlas-projects-cols-<?php echo esc_attr( (string) $columns ); ?>">
		<?php
		while ( $query->have_posts() ) :
			$query->the_post();
			?>
			<article class="atlas-project-card">
				<?php if ( has_post_thumbnail() ) : ?>
					<a class="atlas-project-thumb" href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
						<?php the_post_thumbnail( 'medium_large' ); ?>
					</a>
				<?php endif; ?>

				<div class="atlas-project-body">
					<?php
					$terms = get_the_terms( get_the_ID(), 'project_type' );
					if ( $terms && ! is_wp_error( $terms ) ) :
						?>
						<p class="atlas-project-type">
							<?php echo esc_html( implode( ', ', wp_list_pluck( $terms, 'name' ) ) ); ?>
						</p>
					<?php endif; ?>

					<h3 class="atlas-project-title">
						<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
					</h3>

					<?php if ( ! empty( $options['show_excerpt'] ) ) : ?>
						<div class="atlas-project-excerpt">
							<?php the_excerpt(); ?>
						</div>
					<?php endif; ?>

					<a class="atlas-project-link" href="<?php the_permalink(); ?>">
						<?php
						printf(
							/* translators: %s: project title. */
							esc_html__( 'View %s', 'atlas-projects' ),
							esc_html( get_the_title() )
						);
						?>
						<span aria-hidden="true">→</span>
					</a>
				</div>
			</article>
		<?php endwhile; ?>
	</div>
	<?php
	wp_reset_postdata();

	return ob_get_clean();
}
add_shortcode( 'atlas_projects', 'atlas_projects_shortcode' );
