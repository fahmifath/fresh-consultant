<?php
/**
 * Theme header template.
 *
 * @package Fresh_Consultant
 */

defined( 'ABSPATH' ) || exit;

$fresh_site_info     = fresh_get_site_info();
$fresh_is_overlay    = is_front_page();
$fresh_logo_variant  = $fresh_is_overlay ? 'light' : 'dark';
$fresh_cta           = $fresh_site_info['cta'] ?? array();
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="sr-only" href="#main-content"><?php esc_html_e( 'Langsung ke konten utama', 'fresh-consultant' ); ?></a>
<header class="site-header">
	<div class="container site-header__inner">
		<?php
		get_template_part(
			'template-parts/global/logo',
			null,
			array(
				'variant' => $fresh_logo_variant,
				'context' => 'header',
			)
		);

		get_template_part( 'template-parts/global/primary-nav' );
		?>
		<div class="site-header__actions">
			<a class="site-header__search" href="<?php echo esc_url( home_url( '/#training-search' ) ); ?>" aria-label="<?php echo esc_attr__( 'Cari pelatihan', 'fresh-consultant' ); ?>">
				<?php fresh_icon( 'search' ); ?>
			</a>
			<a class="button button--header" href="<?php echo esc_url( $fresh_cta['url'] ?? home_url( '/registration/' ) ); ?>">
				<?php echo esc_html( $fresh_cta['label'] ?? __( 'Hubungi Kami', 'fresh-consultant' ) ); ?>
			</a>
			<button
				type="button"
				class="site-header__menu-toggle"
				aria-controls="site-primary-nav"
				aria-expanded="false"
				aria-label="<?php echo esc_attr__( 'Buka menu navigasi', 'fresh-consultant' ); ?>"
			>
				<span class="site-header__menu-bars" aria-hidden="true"></span>
			</button>
		</div>
	</div>
</header>
