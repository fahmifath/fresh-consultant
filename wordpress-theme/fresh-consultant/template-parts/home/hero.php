<?php
/**
 * Front page hero section.
 *
 * @package Fresh_Consultant
 */

defined( 'ABSPATH' ) || exit;

$fresh_hero_image = get_theme_file_uri( 'assets/images/placeholders/hero-home.svg' );
?>
<section class="home-hero">
	<img
		class="home-hero__image"
		src="<?php echo esc_url( $fresh_hero_image ); ?>"
		alt=""
		width="1440"
		height="650"
	>
	<div class="container home-hero__content">
		<p class="home-hero__label"><?php esc_html_e( 'Program Pelatihan', 'fresh-consultant' ); ?></p>
		<h1 class="home-hero__title"><?php esc_html_e( 'Kembangkan Kompetensi, Siapkan Diri untuk Tantangan Profesional', 'fresh-consultant' ); ?></h1>
	</div>
</section>
