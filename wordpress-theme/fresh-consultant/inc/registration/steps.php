<?php
/**
 * Single source of truth for registration form steps, fields, and validation rules.
 *
 * @package Fresh_Consultant
 */

defined( 'ABSPATH' ) || exit;

/**
 * Returns the three-step registration wizard definition.
 *
 * @return array<int, array<string, mixed>>
 */
function fresh_get_registration_steps(): array {
	return array(
		array(
			'key'           => 'training',
			'number'        => 1,
			'step_name'     => __( 'Kebutuhan Pelatihan', 'fresh-consultant' ),
			'section_title' => __( 'Informasi Pelatihan', 'fresh-consultant' ),
			'fields'        => array(
				array(
					'name'        => 'training_title',
					'label'       => __( 'Judul Pelatihan', 'fresh-consultant' ),
					'type'        => 'text',
					'placeholder' => __( 'Masukkan judul pelatihan', 'fresh-consultant' ),
					'required'    => false,
					'max_length'  => 150,
					'width'       => 'half',
					'rules'       => array(),
				),
				array(
					'name'        => 'participant_count',
					'label'       => __( 'Jumlah Peserta', 'fresh-consultant' ),
					'type'        => 'text',
					'placeholder' => __( 'Contoh : 10 Peserta', 'fresh-consultant' ),
					'required'    => false,
					'max_length'  => 10,
					'width'       => 'half',
					'rules'       => array( 'positive_int' ),
				),
				array(
					'name'        => 'company_name',
					'label'       => __( 'Nama Perusahaan', 'fresh-consultant' ),
					'type'        => 'text',
					'placeholder' => __( 'Masukkan nama perusahaan', 'fresh-consultant' ),
					'required'    => true,
					'max_length'  => 150,
					'width'       => 'full',
					'rules'       => array( 'required' ),
				),
			),
		),
		array(
			'key'           => 'contact',
			'number'        => 2,
			'step_name'     => __( 'Kontak Anda', 'fresh-consultant' ),
			'section_title' => __( 'Informasi Kontak', 'fresh-consultant' ),
			'fields'        => array(
				array(
					'name'        => 'full_name',
					'label'       => __( 'Nama Lengkap', 'fresh-consultant' ),
					'type'        => 'text',
					'placeholder' => __( 'Masukkan nama lengkap Anda', 'fresh-consultant' ),
					'required'    => true,
					'max_length'  => 150,
					'width'       => 'full',
					'rules'       => array( 'required' ),
				),
				array(
					'name'        => 'email',
					'label'       => __( 'Email', 'fresh-consultant' ),
					'type'        => 'email',
					'placeholder' => __( 'Masukkan email Anda', 'fresh-consultant' ),
					'required'    => true,
					'max_length'  => 150,
					'width'       => 'half',
					'rules'       => array( 'required', 'email' ),
				),
				array(
					'name'        => 'phone',
					'label'       => __( 'No Hp', 'fresh-consultant' ),
					'type'        => 'tel',
					'placeholder' => __( 'Masukkan nomor HP Anda', 'fresh-consultant' ),
					'required'    => true,
					'max_length'  => 30,
					'width'       => 'half',
					'rules'       => array( 'required', 'phone' ),
				),
			),
		),
		array(
			'key'           => 'message',
			'number'        => 3,
			'step_name'     => __( 'Pesan', 'fresh-consultant' ),
			'section_title' => __( 'Pesan & Konfirmasi', 'fresh-consultant' ),
			'fields'        => array(
				array(
					'name'        => 'message',
					'label'       => __( 'Pesan', 'fresh-consultant' ),
					'type'        => 'text',
					'placeholder' => __( 'Tulis pesan Anda', 'fresh-consultant' ),
					'required'    => true,
					'max_length'  => 1000,
					'width'       => 'full',
					'rules'       => array( 'required' ),
				),
			),
		),
	);
}

/**
 * Returns a flat map of registration field definitions keyed by field name.
 *
 * @return array<string, array<string, mixed>>
 */
function fresh_get_registration_field_map(): array {
	$map = array();

	foreach ( fresh_get_registration_steps() as $step ) {
		foreach ( $step['fields'] as $field ) {
			$field['step']          = (int) $step['number'];
			$map[ $field['name'] ] = $field;
		}
	}

	return $map;
}

/**
 * Returns the quick-form field definitions derived from the central registration map.
 *
 * @return array<int, array<string, mixed>>
 */
function fresh_get_quick_form_fields(): array {
	$map   = fresh_get_registration_field_map();
	$order = array( 'full_name', 'company_name', 'email', 'phone', 'training_title', 'message' );
	$list  = array();

	foreach ( $order as $name ) {
		if ( ! isset( $map[ $name ] ) ) {
			continue;
		}

		$field = $map[ $name ];
		if ( 'training_title' === $name ) {
			$field['required'] = true;
			$field['rules']    = array( 'required' );
		}

		$list[] = $field;
	}

	return $list;
}

/**
 * Returns validation and submission messages shared between PHP and JavaScript.
 *
 * @return array<string, string>
 */
function fresh_get_registration_messages(): array {
	return array(
		/* translators: %s: Field label. */
		'required'       => __( '%s wajib diisi.', 'fresh-consultant' ),
		'positive_int'   => __( 'Jumlah peserta harus berupa angka.', 'fresh-consultant' ),
		'email'          => __( 'Format email tidak valid.', 'fresh-consultant' ),
		'phone'          => __( 'Nomor HP tidak valid.', 'fresh-consultant' ),
		/* translators: %s: Field label. */
		'max_length'     => __( '%s terlalu panjang.', 'fresh-consultant' ),
		'submit_error'   => __( 'Pendaftaran gagal dikirim. Silakan coba lagi.', 'fresh-consultant' ),
		'rate_limited'   => __( 'Terlalu banyak percobaan. Coba lagi beberapa saat lagi.', 'fresh-consultant' ),
		'quick_success'  => __( 'Pendaftaran berhasil dikirim. Tim kami akan segera menghubungi Anda.', 'fresh-consultant' ),
		'wizard_success' => __( 'Pendaftaran berhasil dikirim', 'fresh-consultant' ),
		'next_label'     => __( 'Selanjutnya', 'fresh-consultant' ),
		'submit_label'   => __( 'Kirim Pendaftaran', 'fresh-consultant' ),
		/* translators: 1: Current step number, 2: Total steps. */
		'step_counter'   => __( 'Langkah %1$d dari %2$d', 'fresh-consultant' ),
	);
}
