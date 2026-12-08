<?php
/**
 * Reusable pagination component.
 *
 * Expects $args with keys: param, total_pages, current_page, anchor, and optional query_args.
 *
 * @package Fresh_Consultant
 */

defined( 'ABSPATH' ) || exit;

$fresh_param        = (string) ( $args['param'] ?? 'paged' );
$fresh_total_pages  = max( 1, (int) ( $args['total_pages'] ?? 1 ) );
$fresh_current_page = max( 1, min( $fresh_total_pages, (int) ( $args['current_page'] ?? 1 ) ) );
$fresh_anchor       = (string) ( $args['anchor'] ?? '' );
$fresh_query_args   = is_array( $args['query_args'] ?? null ) ? $args['query_args'] : array();

if ( $fresh_total_pages <= 1 ) {
	return;
}

$fresh_prev_page = max( 1, $fresh_current_page - 1 );
$fresh_next_page = min( $fresh_total_pages, $fresh_current_page + 1 );
$fresh_prev_url  = fresh_build_catalog_url( array_merge( $fresh_query_args, array( $fresh_param => $fresh_prev_page ) ), $fresh_anchor );
$fresh_next_url  = fresh_build_catalog_url( array_merge( $fresh_query_args, array( $fresh_param => $fresh_next_page ) ), $fresh_anchor );
?>
<nav class="pagination" aria-label="<?php echo esc_attr__( 'Navigasi halaman pelatihan', 'fresh-consultant' ); ?>">
	<?php if ( $fresh_current_page > 1 ) : ?>
		<a
			class="pagination__item pagination__arrow pagination__arrow--prev"
			href="<?php echo esc_url( $fresh_prev_url ); ?>"
			aria-label="<?php echo esc_attr__( 'Halaman sebelumnya', 'fresh-consultant' ); ?>"
		>
			<?php fresh_icon( 'chevron' ); ?>
		</a>
	<?php else : ?>
		<span
			class="pagination__item pagination__arrow pagination__arrow--prev is-disabled"
			aria-disabled="true"
			aria-label="<?php echo esc_attr__( 'Halaman sebelumnya', 'fresh-consultant' ); ?>"
		>
			<?php fresh_icon( 'chevron' ); ?>
		</span>
	<?php endif; ?>

	<?php for ( $fresh_page = 1; $fresh_page <= $fresh_total_pages; $fresh_page++ ) : ?>
		<?php
		$fresh_is_active = ( $fresh_page === $fresh_current_page );
		$fresh_page_url  = fresh_build_catalog_url( array_merge( $fresh_query_args, array( $fresh_param => $fresh_page ) ), $fresh_anchor );
		?>
		<a
			class="pagination__item<?php echo $fresh_is_active ? ' is-active' : ''; ?>"
			href="<?php echo esc_url( $fresh_page_url ); ?>"
			<?php echo $fresh_is_active ? 'aria-current="page"' : ''; ?>
		>
			<?php echo esc_html( (string) $fresh_page ); ?>
		</a>
	<?php endfor; ?>

	<?php if ( $fresh_current_page < $fresh_total_pages ) : ?>
		<a
			class="pagination__item pagination__arrow pagination__arrow--next"
			href="<?php echo esc_url( $fresh_next_url ); ?>"
			aria-label="<?php echo esc_attr__( 'Halaman berikutnya', 'fresh-consultant' ); ?>"
		>
			<?php fresh_icon( 'chevron' ); ?>
		</a>
	<?php else : ?>
		<span
			class="pagination__item pagination__arrow pagination__arrow--next is-disabled"
			aria-disabled="true"
			aria-label="<?php echo esc_attr__( 'Halaman berikutnya', 'fresh-consultant' ); ?>"
		>
			<?php fresh_icon( 'chevron' ); ?>
		</span>
	<?php endif; ?>
</nav>
