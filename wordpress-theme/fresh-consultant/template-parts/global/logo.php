<?php
/**
 * Global site logo component.
 *
 * Expects optional $args['variant'] ('light'|'dark') and $args['context'] ('header'|'footer').
 *
 * @package Fresh_Consultant
 */

defined( 'ABSPATH' ) || exit;

$fresh_variant = ( isset( $args['variant'] ) && 'light' === $args['variant'] ) ? 'light' : 'dark';
$fresh_context = ( isset( $args['context'] ) && 'footer' === $args['context'] ) ? 'footer' : 'header';

$fresh_classes = sprintf(
	'site-logo site-logo--%s site-logo--%s',
	$fresh_variant,
	$fresh_context
);
?>
<a class="<?php echo esc_attr( $fresh_classes ); ?>" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr__( 'Beranda Fresh Consultant', 'fresh-consultant' ); ?>">
	<span class="site-logo__mark" aria-hidden="true">FRESH</span>
	<span class="site-logo__sub" aria-hidden="true">Consultant</span>
</a>
