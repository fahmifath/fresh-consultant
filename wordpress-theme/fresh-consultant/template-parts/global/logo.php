<?php
/**
 * Global site logo component.
 *
 * Expects optional $args['variant'] ('light'|'dark') and $args['context'] ('header'|'footer').
 *
 * @package Fresh_Consultant
 */

defined( 'ABSPATH' ) || exit;

$fresh_variant   = ( isset( $args['variant'] ) && 'light' === $args['variant'] ) ? 'light' : 'dark';
$fresh_context   = ( isset( $args['context'] ) && 'footer' === $args['context'] ) ? 'footer' : 'header';
$fresh_logo_file = ( 'light' === $fresh_variant ) ? 'assets/images/brand/logo-light.png' : 'assets/images/brand/logo-dark.png';
$fresh_logo_uri  = get_theme_file_uri( $fresh_logo_file );

$fresh_classes = sprintf(
	'site-logo site-logo--%s site-logo--%s',
	$fresh_variant,
	$fresh_context
);
?>
<a class="<?php echo esc_attr( $fresh_classes ); ?>" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr__( 'Beranda Fresh Consultant', 'fresh-consultant' ); ?>">
	<img
		class="site-logo__image"
		src="<?php echo esc_url( $fresh_logo_uri ); ?>"
		alt=""
		width="126"
		height="64"
	>
</a>
