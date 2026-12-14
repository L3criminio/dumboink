<?php
/**
 * Types de contenus et taxonomies du site DUMBOINK.
 *
 * @package dumboink-core
 */

namespace Dumboink\Core;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Déclare le type « Réalisation », la taxonomie « Style » et les champs Instagram.
 */
class TypesDeContenus {

	/** Champs Instagram remplis par l'automatisation (Make). */
	public const META_INSTAGRAM_ID   = 'dumboink_instagram_id';
	public const META_INSTAGRAM_LIEN = 'dumboink_instagram_lien';
	public const META_INSTAGRAM_TYPE = 'dumboink_instagram_type';

	/** Types de publication Instagram acceptés (valeurs de l'API Instagram). */
	public const TYPES_INSTAGRAM = array( 'IMAGE', 'VIDEO', 'CAROUSEL_ALBUM' );

	public static function init(): void {
		add_action( 'init', array( self::class, 'enregistrer' ) );
	}

	public static function enregistrer(): void {
		register_post_type(
			'realisation',
			array(
				'labels'        => array(
					'name'               => __( 'Réalisations', 'dumboink-core' ),
					'singular_name'      => __( 'Réalisation', 'dumboink-core' ),
					'add_new_item'       => __( 'Ajouter une réalisation', 'dumboink-core' ),
					'edit_item'          => __( 'Modifier la réalisation', 'dumboink-core' ),
					'all_items'          => __( 'Toutes les réalisations', 'dumboink-core' ),
					'search_items'       => __( 'Rechercher une réalisation', 'dumboink-core' ),
					'not_found'          => __( 'Aucune réalisation.', 'dumboink-core' ),
					'not_found_in_trash' => __( 'Aucune réalisation dans la corbeille.', 'dumboink-core' ),
				),
				'public'        => true,
				'has_archive'   => true,
				'rewrite'       => array( 'slug' => 'realisations' ),
				'menu_icon'     => 'dashicons-format-gallery',
				'menu_position' => 5,
				'supports'      => array( 'title', 'editor', 'thumbnail', 'custom-fields' ),
				'show_in_rest'  => true,
				'rest_base'     => 'realisations',
			)
		);

		register_taxonomy(
			'style',
			'realisation',
			array(
				'labels'            => array(
					'name'          => __( 'Styles', 'dumboink-core' ),
					'singular_name' => __( 'Style', 'dumboink-core' ),
					'add_new_item'  => __( 'Ajouter un style', 'dumboink-core' ),
				),
				'hierarchical'      => true,
				'show_admin_column' => true,
				'rewrite'           => array( 'slug' => 'style' ),
				'show_in_rest'      => true,
			)
		);

		$peut_modifier = static fn(): bool => current_user_can( 'edit_posts' );

		register_post_meta(
			'realisation',
			self::META_INSTAGRAM_ID,
			array(
				'type'              => 'string',
				'description'       => 'Identifiant du post Instagram (clé anti-doublon).',
				'single'            => true,
				'show_in_rest'      => true,
				'sanitize_callback' => static fn( $valeur ): string => preg_replace( '/[^0-9A-Za-z_]/', '', (string) $valeur ),
				'auth_callback'     => $peut_modifier,
			)
		);

		register_post_meta(
			'realisation',
			self::META_INSTAGRAM_LIEN,
			array(
				'type'              => 'string',
				'description'       => 'Lien vers le post Instagram.',
				'single'            => true,
				'show_in_rest'      => true,
				'sanitize_callback' => 'esc_url_raw',
				'auth_callback'     => $peut_modifier,
			)
		);

		register_post_meta(
			'realisation',
			self::META_INSTAGRAM_TYPE,
			array(
				'type'              => 'string',
				'description'       => 'Type du post Instagram : IMAGE, VIDEO ou CAROUSEL_ALBUM.',
				'single'            => true,
				'show_in_rest'      => array(
					'schema' => array(
						'type' => 'string',
						'enum' => array_merge( array( '' ), self::TYPES_INSTAGRAM ),
					),
				),
				'auth_callback'     => $peut_modifier,
			)
		);
	}
}
