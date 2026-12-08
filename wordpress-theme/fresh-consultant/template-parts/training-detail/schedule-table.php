<?php
/**
 * Training detail schedule table section.
 *
 * Expects $args['schedules'] (array of ['date_label' => string, 'venue' => string, 'city' => string]).
 *
 * @package Fresh_Consultant
 */

defined( 'ABSPATH' ) || exit;

$fresh_schedules = is_array( $args['schedules'] ?? null ) ? $args['schedules'] : array();
?>
<section id="schedule" class="detail-section detail-section--last reveal">
	<h2 class="detail-section__title"><?php esc_html_e( 'Jadwal Pelatihan Tersedia', 'fresh-consultant' ); ?></h2>
	<div class="schedule-table-wrap">
		<div class="schedule-table" role="table" aria-label="<?php echo esc_attr__( 'Jadwal Pelatihan Tersedia', 'fresh-consultant' ); ?>">
			<div class="schedule-table__row schedule-table__row--head" role="row">
				<span role="columnheader"><?php esc_html_e( 'Tanggal', 'fresh-consultant' ); ?></span>
				<span role="columnheader"><?php esc_html_e( 'Tempat', 'fresh-consultant' ); ?></span>
				<span role="columnheader"><?php esc_html_e( 'Kota', 'fresh-consultant' ); ?></span>
			</div>
			<?php foreach ( $fresh_schedules as $fresh_row ) : ?>
				<div class="schedule-table__row" role="row">
					<span role="cell"><?php echo esc_html( (string) ( $fresh_row['date_label'] ?? '-' ) ); ?></span>
					<span role="cell"><?php echo esc_html( (string) ( $fresh_row['venue'] ?? '-' ) ); ?></span>
					<span role="cell"><?php echo esc_html( (string) ( $fresh_row['city'] ?? '-' ) ); ?></span>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
