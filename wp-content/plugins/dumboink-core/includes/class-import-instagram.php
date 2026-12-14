<?php
/**
 * Règles pour l'import des posts Instagram par l'automatisation (Make).
 *
 * @package dumboink-core
 */

namespace Dumboink\Core;

use WP_Error;
use WP_REST_Request;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Rôle dédié à l'automatisation et refus des doublons à l'import.
 */
class ImportInstagram {

	public const ROLE = 'dumboink_automatisation';

	public static function init(): void {
		add_action( 'init', array( self::class, 'creer_role' ) );
		add_filter( 'rest_pre_insert_realisation', array( self::class, 'refuser_doublon' ), 10, 2 );
	}

	/**
	 * Rôle « Automatisation » : peut créer des réalisations en attente de relecture
	 * et envoyer des images, mais ne peut rien publier ni modifier ce qui ne vient pas de lui.
	 */
	public static function creer_role(): void {
		if ( null !== get_role( self::ROLE ) ) {
			return;
		}
		add_role(
			self::ROLE,
			__( 'Automatisation (Make / n8n)', 'dumboink-core' ),
			array(
				'read'         => true,
				'edit_posts'   => true,
				'upload_files' => true,
			)
		);
	}

	/**
	 * À la création d'une réalisation par l'API, refuse un identifiant Instagram déjà connu,
	 * même si la réalisation existante est en attente, refusée (corbeille) ou publiée.
	 *
	 * @param \stdClass|WP_Error $article Article préparé par l'API.
	 * @param WP_REST_Request    $requete Requête reçue.
	 * @return \stdClass|WP_Error
	 */
	public static function refuser_doublon( $article, WP_REST_Request $requete ) {
		if ( is_wp_error( $article ) || ! empty( $requete['id'] ) ) {
			return $article; // Erreur déjà présente ou modification d'une réalisation existante.
		}

		$meta         = $requete['meta'] ?? array();
		$instagram_id = is_array( $meta ) ? (string) ( $meta[ TypesDeContenus::META_INSTAGRAM_ID ] ?? '' ) : '';
		if ( '' === $instagram_id ) {
			return $article;
		}

		$existantes = get_posts(
			array(
				'post_type'        => 'realisation',
				'post_status'      => array( 'publish', 'pending', 'draft', 'future', 'private', 'trash' ),
				'meta_key'         => TypesDeContenus::META_INSTAGRAM_ID,
				'meta_value'       => $instagram_id,
				'fields'           => 'ids',
				'numberposts'      => 1,
				'suppress_filters' => true,
			)
		);

		if ( ! empty( $existantes ) ) {
			return new WP_Error(
				'dumboink_doublon_instagram',
				__( 'Ce post Instagram a déjà été importé.', 'dumboink-core' ),
				array(
					'status'      => 409,
					'existant_id' => (int) $existantes[0],
				)
			);
		}

		return $article;
	}
}
