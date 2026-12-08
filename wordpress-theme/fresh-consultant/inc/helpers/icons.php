<?php
/**
 * SVG icon helper functions.
 *
 * @package Fresh_Consultant
 */

defined( 'ABSPATH' ) || exit;

/**
 * Builds the SVG markup referencing a symbol in the global icon sprite.
 *
 * @param string $name Symbol identifier without the "icon-" prefix.
 * @param array  $args Optional rendering arguments: class, width, height, aria_label.
 * @return string
 */
function fresh_get_icon( string $name, array $args = array() ): string {
	$icon_name = sanitize_key( $name );
	if ( '' === $icon_name ) {
		return '';
	}

	$class = 'icon icon-' . $icon_name;
	if ( ! empty( $args['class'] ) ) {
		$class .= ' ' . trim( (string) $args['class'] );
	}

	$attributes = array(
		'class' => $class,
	);

	if ( ! empty( $args['width'] ) ) {
		$attributes['width'] = (string) (int) $args['width'];
	}

	if ( ! empty( $args['height'] ) ) {
		$attributes['height'] = (string) (int) $args['height'];
	}

	if ( ! empty( $args['aria_label'] ) ) {
		$attributes['role']       = 'img';
		$attributes['aria-label'] = (string) $args['aria_label'];
	} else {
		$attributes['aria-hidden'] = 'true';
		$attributes['focusable']   = 'false';
	}

	$attr_html = '';
	foreach ( $attributes as $key => $value ) {
		$attr_html .= sprintf( ' %s="%s"', esc_attr( $key ), esc_attr( $value ) );
	}

	return sprintf(
		'<svg%s><use href="#icon-%s"/></svg>',
		$attr_html,
		esc_attr( $icon_name )
	);
}

/**
 * Renders an SVG icon referencing the global sprite.
 *
 * @param string $name Symbol identifier without the "icon-" prefix.
 * @param array  $args Optional rendering arguments: class, width, height, aria_label, echo.
 * @return string|void
 */
function fresh_icon( string $name, array $args = array() ) {
	$markup = fresh_get_icon( $name, $args );

	if ( isset( $args['echo'] ) && false === $args['echo'] ) {
		return $markup;
	}

	echo $markup; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped inside fresh_get_icon().
}
