<?php
/**
 * Plugin Name:       Elementor Archive Title Display Condition
 * Description:       Adds an "Archive Title" display condition to Elementor Pro, allowing widgets and containers to be shown or hidden based on the current taxonomy archive.
 * Version:           1.0.0
 * Author:            Luke Lanza
 * Requires Plugins:  elementor, elementor-pro
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       elementor-archive-title-condition
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Check that Elementor Pro is active before doing anything.
 */
function elp_atc_check_requirements() {
	if ( ! defined( 'ELEMENTOR_PRO_VERSION' ) ) {
		add_action( 'admin_notices', 'elp_atc_missing_elementor_pro_notice' );
		return false;
	}
	return true;
}

function elp_atc_missing_elementor_pro_notice() {
	echo '<div class="notice notice-error"><p>'
		. esc_html__( 'Elementor Archive Title Condition requires Elementor Pro to be installed and active.', 'elementor-archive-title-condition' )
		. '</p></div>';
}

/**
 * Register the custom condition via Elementor Pro's hook.
 *
 * @param \ElementorPro\Modules\DisplayConditions\Classes\Conditions_Manager $conditions_manager
 */
function elp_atc_register_condition( $conditions_manager ) {
	require_once __DIR__ . '/conditions/class-archive-title-condition.php';

	$conditions_manager->register_condition_instance(
		new \LukeLanza\ArchiveTitleCondition\Conditions\Archive_Title_Condition()
	);
}

add_action( 'plugins_loaded', function () {
	if ( ! elp_atc_check_requirements() ) {
		return;
	}

	add_action( 'elementor/display_conditions/register', 'elp_atc_register_condition' );
} );
