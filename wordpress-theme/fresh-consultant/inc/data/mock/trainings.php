<?php
/**
 * Deterministic mock training data generator.
 *
 * @package Fresh_Consultant
 */

defined( 'ABSPATH' ) || exit;

/**
 * Generates a URL-safe slug from a title and sequential number.
 *
 * @param string $title  Training title.
 * @param int    $number Unique sequence number.
 * @return string
 */
function fresh_build_mock_slug( string $title, int $number ): string {
	$slug = strtolower( $title );
	$slug = preg_replace( '/[^a-z0-9]+/', '-', $slug );
	$slug = trim( (string) $slug, '-' );

	return $slug . '-' . $number;
}

/**
 * Returns the shared prototype curriculum, requirements, facilities, methods, and schedules.
 *
 * @param string $about_text         Introductory description text.
 * @param string $location           City name for schedule row.
 * @param string $certification_note Certification notice text.
 * @return array
 */
function fresh_get_mock_detail_template( string $about_text, string $location, string $certification_note ): array {
	return array(
		'certification_note' => $certification_note,
		'about'              => $about_text,
		'modules'            => array(
			array(
				'title' => __( 'Kelompok Dasar', 'fresh-consultant' ),
				'items' => array(
					__( 'Peraturan Perundang-Undangan K3 dalam Pekerjaan Pada Ketinggian (2JP)', 'fresh-consultant' ),
				),
			),
			array(
				'title' => __( 'Kelompok Dasar', 'fresh-consultant' ),
				'items' => array(
					__( 'Karakteristik Lantai Kerja Tetap dan Lantai Kerja Sementara (1JP)', 'fresh-consultant' ),
					__( 'Alat Pencegah dan Penahan Jatuh Kolektif serta Alat Pembatas Gerak (1JP)', 'fresh-consultant' ),
					__( 'Prinsip Penerapan Faktor Jatuh (1JP)', 'fresh-consultant' ),
					__( 'Teori dan Praktek Bergerak Horizontal atau Vertikal Menggunakan Struktur Bangunan (4JP)', 'fresh-consultant' ),
					__( 'Teori dan Praktek Teknik Bekerja Aman pada Struktur Bangunan dan Bekerja dengan Posisi Miring (1JP)', 'fresh-consultant' ),
					__( 'Teori dan Praktek Teknik Menaikkan dan Menurunkan Barang dengan Sistem Katrol (1JP)', 'fresh-consultant' ),
				),
			),
			array(
				'title' => __( 'Kelompok Penunjang', 'fresh-consultant' ),
				'items' => array(
					__( 'Teori dan Praktek Upaya Penyelamatan dalam Keadaan Darurat (2JP)', 'fresh-consultant' ),
				),
			),
		),
		'requirements'       => array(
			__( 'Berpendidikan sekurang-kurangnya berpendidikan SD', 'fresh-consultant' ),
			__( 'Berbadan sehat', 'fresh-consultant' ),
			__( 'Berkelakuan baik', 'fresh-consultant' ),
			__( 'Bekerja penuh di instansi yang bersangkutan', 'fresh-consultant' ),
		),
		'facilities'         => array(
			__( 'Training Kit', 'fresh-consultant' ),
			__( 'Handout', 'fresh-consultant' ),
			__( 'Sertifikat', 'fresh-consultant' ),
			__( '1x Makan Siang & 2x Coffee Break', 'fresh-consultant' ),
			__( 'Souvenir', 'fresh-consultant' ),
		),
		'training_methods'   => array(
			__( 'Pre Test', 'fresh-consultant' ),
			__( 'Presentation', 'fresh-consultant' ),
			__( 'Discussion', 'fresh-consultant' ),
			__( 'Case Study', 'fresh-consultant' ),
			__( 'Post Test', 'fresh-consultant' ),
			__( 'Evaluation', 'fresh-consultant' ),
		),
		'schedules'          => array(
			array(
				'date_label' => __( '12 – 16 Agustus 2026', 'fresh-consultant' ),
				'venue'      => '-',
				'city'       => $location,
			),
		),
	);
}

/**
 * Builds and caches 60 certified and 60 non-certified mock trainings deterministically.
 *
 * @return Fresh_Training[]
 */
function fresh_get_mock_trainings(): array {
	static $cached = null;

	if ( null !== $cached ) {
		return $cached;
	}

	$thumbnail_url  = get_theme_file_uri( 'assets/images/placeholders/card-thumbnail.svg' );
	$hero_image_url = get_theme_file_uri( 'assets/images/placeholders/hero-detail.svg' );

	$tkbt_about = __( 'Terjatuh dari ketinggian adalah salah satu penyebab kematian paling umum di lokasi konstruksi, tetapi dalam setiap jenis usaha, bekerja di ketinggian adalah kegiatan berisiko tinggi. Bekerja dari tangga, perancah dan platform adalah contoh yang jelas, tetapi ada banyak kegiatan yang lebih di mana orang dituntut untuk bekerja di ketinggian. Contohnya termasuk bekerja pada atap dan di atas tangki, lubang dan struktur. Pelatihan ini dirancang untuk membekali pekerja dengan pengetahuan dan keterampilan untuk bekerja dengan aman dalam setiap situasi ketinggian. Peserta akan mempelajari identifikasi bahaya, pengendalian risiko, penggunaan alat pelindung diri, serta prosedur kerja aman dan penyelamatan darurat sesuai ketentuan yang berlaku di lingkungan proyek bangunan bertingkat.', 'fresh-consultant' );

	$base_programs = array(
		array(
			'title'    => __( 'Pelatihan Ahli K3 Umum', 'fresh-consultant' ),
			'category' => __( 'K3 Umum', 'fresh-consultant' ),
		),
		array(
			'title'    => __( 'Pelatihan Ahli K3 Listrik', 'fresh-consultant' ),
			'category' => __( 'K3 Listrik', 'fresh-consultant' ),
		),
		array(
			'title'    => __( 'Pelatihan Ahli K3 Konstruksi', 'fresh-consultant' ),
			'category' => __( 'K3 Konstruksi', 'fresh-consultant' ),
		),
		array(
			'title'    => __( 'Pelatihan Petugas P3K', 'fresh-consultant' ),
			'category' => __( 'K3 Umum', 'fresh-consultant' ),
		),
		array(
			'title'    => __( 'Pelatihan Pesawat Angkat dan Angkut', 'fresh-consultant' ),
			'category' => __( 'K3 Konstruksi', 'fresh-consultant' ),
		),
		array(
			'title'    => __( 'Pelatihan Penanggulangan Kebakaran', 'fresh-consultant' ),
			'category' => __( 'K3 Kebakaran', 'fresh-consultant' ),
		),
	);

	$methods   = array( 'online', 'online', 'online', 'offline', 'hybrid' );
	$locations = array( 'Yogyakarta', 'Yogyakarta', 'Yogyakarta', 'Jakarta', 'Semarang', 'Surabaya' );
	$base_date = new DateTimeImmutable( '2026-09-12' );
	$trainings = array();
	$sequence  = 1;

	$groups = array(
		'certified'     => 60,
		'non_certified' => 60,
	);

	foreach ( $groups as $certification_type => $count ) {
		for ( $i = 0; $i < $count; $i++ ) {
			if ( 'certified' === $certification_type && 0 === $i ) {
				$title    = __( 'Pembinaan dan Sertifikasi Tenaga Kerja Bangunan Tinggi (TKBT) Tingkat 2 by KEMNAKER RI', 'fresh-consultant' );
				$category = __( 'K3 Konstruksi', 'fresh-consultant' );
				$about    = $tkbt_about;
			} else {
				$program_index = ( 'certified' === $certification_type ) ? ( $i - 1 ) % count( $base_programs ) : $i % count( $base_programs );
				$program       = $base_programs[ $program_index ];
				$title         = $program['title'];
				$category      = $program['category'];
				$about         = sprintf(
					/* translators: %s: Training program title. */
					__( '%s dirancang untuk membekali peserta dengan pemahaman regulasi, identifikasi bahaya, serta prosedur kerja aman sesuai standar keselamatan dan kesehatan kerja di lingkungan industri.', 'fresh-consultant' ),
					$title
				);
			}

			// Keep page 1 (first 12 items per section) aligned with the reference visual layout.
			if ( $i < 12 ) {
				$method   = 'online';
				$location = 'Yogyakarta';
			} else {
				$method   = $methods[ $i % count( $methods ) ];
				$location = $locations[ $i % count( $locations ) ];
			}

			$start_dt = $base_date->modify( '-' . $i . ' days' );
			$duration = $i % 5; // 1 to 5 days total (0 to 4 added days).
			$end_dt   = $start_dt->modify( '+' . $duration . ' days' );

			$cert_note = ( 'certified' === $certification_type )
				? __( 'Termasuk Sertifikat Kompetensi KEMNAKER RI (Lulus Ujian Evaluasi)', 'fresh-consultant' )
				: __( 'Termasuk Sertifikat Keikutsertaan Resmi PT Fresh Galang Mandiri', 'fresh-consultant' );

			$detail = fresh_get_mock_detail_template( $about, $location, $cert_note );

			$trainings[] = new Fresh_Training(
				array_merge(
					array(
						'id'                 => sprintf( 'tr-%03d', $sequence ),
						'slug'               => fresh_build_mock_slug( $title, $sequence ),
						'title'              => $title,
						'category'           => $category,
						'delivery_method'    => $method,
						'certification_type' => $certification_type,
						'location'           => $location,
						'start_date'         => $start_dt->format( 'Y-m-d' ),
						'end_date'           => $end_dt->format( 'Y-m-d' ),
						'thumbnail_url'      => $thumbnail_url,
						'hero_image_url'     => $hero_image_url,
					),
					$detail
				)
			);

			$sequence++;
		}
	}

	$cached = $trainings;

	return $cached;
}
