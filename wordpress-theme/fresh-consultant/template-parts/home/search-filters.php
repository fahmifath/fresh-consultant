<?php
/**
 * Front page search bar and filter pills.
 *
 * @package Fresh_Consultant
 */

defined( 'ABSPATH' ) || exit;

$fresh_filter_labels = array(
	__( 'Kategori', 'fresh-consultant' ),
	__( 'Metode', 'fresh-consultant' ),
	__( 'Sertifikasi', 'fresh-consultant' ),
	__( 'Lokasi', 'fresh-consultant' ),
	__( 'Urutkan', 'fresh-consultant' ),
);
?>
<div class="container">
	<form class="home-controls" id="training-search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
		<div class="home-search">
			<label class="home-search__field" for="fresh-search-input">
				<?php fresh_icon( 'search' ); ?>
				<span class="sr-only"><?php esc_html_e( 'Cari pelatihan atau kompetensi', 'fresh-consultant' ); ?></span>
				<input
					id="fresh-search-input"
					class="home-search__input"
					type="search"
					name="q"
					placeholder="<?php echo esc_attr__( 'Cari pelatihan atau kompetensi...', 'fresh-consultant' ); ?>"
				>
			</label>
			<button type="submit" class="button button--search">
				<?php esc_html_e( 'Cari Pelatihan', 'fresh-consultant' ); ?>
			</button>
		</div>

		<div class="home-filters" aria-label="<?php echo esc_attr__( 'Filter pelatihan', 'fresh-consultant' ); ?>">
			<?php foreach ( $fresh_filter_labels as $fresh_filter_label ) : ?>
				<button type="button" class="pill">
					<span><?php echo esc_html( $fresh_filter_label ); ?></span>
					<?php fresh_icon( 'chevron' ); ?>
				</button>
			<?php endforeach; ?>
		</div>
	</form>
</div>
