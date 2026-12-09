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
$fresh_light_uri = get_theme_file_uri( 'assets/images/brand/logo-light.png' );
$fresh_dark_uri  = get_theme_file_uri( 'assets/images/brand/logo-dark.png' );
$fresh_logo_uri  = ( 'light' === $fresh_variant ) ? $fresh_light_uri : $fresh_dark_uri;

$fresh_classes = sprintf(
	'site-logo site-logo--%s site-logo--%s',
	$fresh_variant,
	$fresh_context
);
?>
<a class="<?php echo esc_attr( $fresh_classes ); ?>" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr__( 'Beranda Fresh Consultant', 'fresh-consultant' ); ?>">
	<?php if ( 'light' === $fresh_variant && 'header' === $fresh_context ) : ?>
		<img
			class="site-logo__image site-logo__image--light"
			src="<?php echo esc_url( $fresh_light_uri ); ?>"
			alt=""
			width="126"
			height="64"
		>
		<img
			class="site-logo__image site-logo__image--dark"
			src="<?php echo esc_url( $fresh_dark_uri ); ?>"
			alt=""
			width="126"
			height="64"
		>
	<?php else : ?>
		<img
			class="site-logo__image"
			src="<?php echo esc_url( $fresh_logo_uri ); ?>"
			alt=""
			width="126"
			height="64"
		>
	<?php endif; ?>
</a>
