<?php
/**
 * Uninstall handler for Atlas Projects.
 *
 * Runs only when the plugin is deleted from the Plugins screen.
 * Removes the plugin's options so no orphaned data is left behind.
 * Project posts are intentionally kept — deleting user content on
 * uninstall would be destructive; they remain in the database and
 * reappear if the plugin is reinstalled.
 *
 * @package Atlas_Projects
 */

// WordPress defines this constant only during a genuine uninstall.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'atlas_projects_options' );

// Multisite: remove the option from every site on the network.
if ( is_multisite() ) {
	$atlas_site_ids = get_sites(
		array(
			'fields' => 'ids',
			'number' => 0,
		)
	);

	foreach ( $atlas_site_ids as $atlas_site_id ) {
		switch_to_blog( $atlas_site_id );
		delete_option( 'atlas_projects_options' );
		restore_current_blog();
	}
}
