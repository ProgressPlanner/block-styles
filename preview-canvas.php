<?php
/**
 * Preview canvas for a block style.
 *
 * @package Block_Styles
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$block_styles_block = isset( $_GET['block'] ) ? sanitize_text_field( wp_unslash( $_GET['block'] ) ) : '';
$block_styles_style = isset( $_GET['style'] ) ? sanitize_key( wp_unslash( $_GET['style'] ) ) : '';
$block_styles_nonce = isset( $_GET['_wpnonce'] ) ? sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ) : '';

if ( ! wp_verify_nonce( $block_styles_nonce, 'block-styles-preview' ) ) {
	exit;
}

$block_styles_template_html = ( new \Block_Styles\Preview( $block_styles_block, $block_styles_style ) )->get_html();
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<?php echo wp_kses_post( $block_styles_template_html ); ?>

<?php wp_footer(); ?>
</body>
</html>
