<?php
/**
 * Single training detail template.
 *
 * @package Fresh_Consultant
 */

defined( 'ABSPATH' ) || exit;

$fresh_slug = (string) get_query_var( 'fresh_training', '' );
if ( '' === $fresh_slug && is_singular( 'training' ) ) {
	$fresh_slug = (string) get_post_field( 'post_name', get_queried_object_id() );
}

$fresh_training = '' !== $fresh_slug ? fresh_get_training_repository()->find_by_slug( $fresh_slug ) : null;

get_header();
?>
<main id="main-content" style="padding:140px 0 80px;">
	<div class="container">
		<?php if ( $fresh_training instanceof Fresh_Training ) : ?>
			<h1><?php echo esc_html( $fresh_training->title ); ?></h1>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();
