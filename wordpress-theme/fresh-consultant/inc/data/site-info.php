<?php
/**
 * Single source of truth for site-wide company info, navigation, badges, and social links.
 *
 * @package Fresh_Consultant
 */

defined( 'ABSPATH' ) || exit;

/**
 * Returns structured site metadata for header, footer, and global components.
 *
 * @return array
 */
function fresh_get_site_info(): array {
	return array(
		'company_name'      => __( 'PT FRESH GALANG MANDIRI', 'fresh-consultant' ),
		'address'           => __( 'No. 41/B1, Perum Nitikan Jaya Residence Jl. Nitikan Baru, Sorosutan, Kec. Umbulharjo, Kota Yogyakarta, Daerah Istimewa Yogyakarta 55162', 'fresh-consultant' ),
		'phone_label'       => __( 'Kontak', 'fresh-consultant' ),
		'phone'             => '(0274) 422-1986',
		'phone_href'        => 'tel:+622744221986',
		'email_label'       => __( 'Email', 'fresh-consultant' ),
		'email'             => 'fresh_consultant@yahoo.com',
		'email_href'        => 'mailto:fresh_consultant@yahoo.com',
		'copyright'         => __( 'Copyright 2026. PT FRESH GALANG MANDIRI', 'fresh-consultant' ),
		'cta'               => array(
			'label' => __( 'Hubungi Kami', 'fresh-consultant' ),
			'url'   => home_url( '/registration/' ),
		),
		'primary_nav'       => array(
			array(
				'label' => __( 'Beranda', 'fresh-consultant' ),
				'url'   => home_url( '/' ),
			),
			array(
				'label' => __( 'Tentang Kami', 'fresh-consultant' ),
				'url'   => '#',
			),
			array(
				'label'    => __( 'Pelatihan', 'fresh-consultant' ),
				'url'      => home_url( '/' ),
				'children' => array(
					array(
						'label' => __( 'Sertifikasi', 'fresh-consultant' ),
						'url'   => home_url( '/#certified' ),
					),
					array(
						'label' => __( 'Non Sertifikasi', 'fresh-consultant' ),
						'url'   => home_url( '/#non-certified' ),
					),
				),
			),
			array(
				'label' => __( 'Artikel', 'fresh-consultant' ),
				'url'   => '#',
			),
			array(
				'label' => __( 'Aktivitas', 'fresh-consultant' ),
				'url'   => '#',
			),
			array(
				'label' => __( 'Kontak', 'fresh-consultant' ),
				'url'   => '#',
			),
		),
		'footer_nav_title'  => __( 'Navigasi', 'fresh-consultant' ),
		'footer_nav'        => array(
			array(
				'label' => __( 'Beranda', 'fresh-consultant' ),
				'url'   => home_url( '/' ),
			),
			array(
				'label' => __( 'Tentang Kami', 'fresh-consultant' ),
				'url'   => '#',
			),
			array(
				'label' => __( 'Kontak', 'fresh-consultant' ),
				'url'   => '#',
			),
			array(
				'label' => __( 'Artikel', 'fresh-consultant' ),
				'url'   => '#',
			),
			array(
				'label' => __( 'Aktivitas', 'fresh-consultant' ),
				'url'   => '#',
			),
		),
		'footer_help_title' => __( 'Butuh bantuan?', 'fresh-consultant' ),
		'registered_label'  => __( 'Terdaftar di', 'fresh-consultant' ),
		'certified_label'   => __( 'Tersertifikasi', 'fresh-consultant' ),
		'badges'            => array(
			'registered' => array(
				array(
					'label'  => __( 'ALPK3 INDONESIA', 'fresh-consultant' ),
					'image'  => get_theme_file_uri( 'assets/images/placeholders/badge-alpk3.svg' ),
					'width'  => 138,
					'height' => 47,
				),
			),
			'certified'  => array(
				array(
					'label'  => __( 'ISO', 'fresh-consultant' ),
					'image'  => get_theme_file_uri( 'assets/images/placeholders/badge-iso.svg' ),
					'width'  => 47,
					'height' => 47,
				),
				array(
					'label'  => __( 'ISO', 'fresh-consultant' ),
					'image'  => get_theme_file_uri( 'assets/images/placeholders/badge-iso.svg' ),
					'width'  => 47,
					'height' => 47,
				),
			),
		),
		'socials'           => array(
			array(
				'key'   => 'linkedin',
				'label' => __( 'LinkedIn', 'fresh-consultant' ),
				'icon'  => 'linkedin',
				'url'   => '#',
			),
			array(
				'key'   => 'instagram',
				'label' => __( 'Instagram', 'fresh-consultant' ),
				'icon'  => 'instagram',
				'url'   => '#',
			),
			array(
				'key'   => 'facebook',
				'label' => __( 'Facebook', 'fresh-consultant' ),
				'icon'  => 'facebook',
				'url'   => '#',
			),
			array(
				'key'   => 'youtube',
				'label' => __( 'YouTube', 'fresh-consultant' ),
				'icon'  => 'youtube',
				'url'   => '#',
			),
			array(
				'key'   => 'tiktok',
				'label' => __( 'TikTok', 'fresh-consultant' ),
				'icon'  => 'tiktok',
				'url'   => '#',
			),
		),
	);
}
