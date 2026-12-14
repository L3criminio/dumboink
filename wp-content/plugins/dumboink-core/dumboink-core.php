<?php
/**
 * Plugin Name: DUMBOINK Core
 * Description: Fonctionnalité sur mesure du site DUMBOINK : types de contenus, demandes de rendez-vous, API pour les automatisations.
 * Version: 0.2.0
 * Author: Groupe 3 — Digital Builders
 * Requires at least: 6.9
 * Requires PHP: 8.5
 * Text Domain: dumboink-core
 *
 * @package dumboink-core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'DUMBOINK_CORE_VERSION', '0.2.0' );
define( 'DUMBOINK_CORE_PATH', plugin_dir_path( __FILE__ ) );

require_once DUMBOINK_CORE_PATH . 'includes/class-types-de-contenus.php';
require_once DUMBOINK_CORE_PATH . 'includes/class-import-instagram.php';

Dumboink\Core\TypesDeContenus::init();
Dumboink\Core\ImportInstagram::init();

/**
 * Régénère les adresses (permaliens) une fois après chaque nouvelle version du plugin,
 * pour que /realisations/ fonctionne sans passer par Réglages → Permaliens.
 */
add_action(
	'init',
	static function (): void {
		if ( get_option( 'dumboink_core_version' ) !== DUMBOINK_CORE_VERSION ) {
			flush_rewrite_rules( false );
			update_option( 'dumboink_core_version', DUMBOINK_CORE_VERSION );
		}
	},
	99
);
