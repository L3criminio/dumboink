<?php
/**
 * Gabarit par défaut (provisoire, en attendant les maquettes).
 *
 * @package dumboink
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<main id="contenu">
	<?php
	if ( have_posts() ) {
		while ( have_posts() ) {
			the_post();
			the_title( '<h1>', '</h1>' );
			the_content();
		}
	} else {
		echo '<p>' . esc_html__( 'Aucun contenu.', 'dumboink' ) . '</p>';
	}
	?>
</main>
<?php wp_footer(); ?>
</body>
</html>
