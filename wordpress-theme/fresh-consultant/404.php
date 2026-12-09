<?php
/**
 * 404 Not Found template.
 *
 * @package Fresh_Consultant
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main-content" class="site-main">
	<section class="not-found">
		<div class="container not-found__inner">
			<h1 class="not-found__title"><?php esc_html_e( 'Halaman Tidak Ditemukan', 'fresh-consultant' ); ?></h1>
			<p class="not-found__text"><?php esc_html_e( 'Maaf, halaman atau pelatihan yang Anda cari tidak tersedia atau telah dipindahkan.', 'fresh-consultant' ); ?></p>
			<a class="button" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<?php esc_html_e( 'Kembali ke Beranda', 'fresh-consultant' ); ?>
			</a>
		</div>
	</section>
</main>
<?php
get_footer();
