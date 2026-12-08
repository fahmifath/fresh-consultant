<?php
/**
 * Theme footer template.
 *
 * @package Fresh_Consultant
 */

defined( 'ABSPATH' ) || exit;

$fresh_site_info  = fresh_get_site_info();
$fresh_badges     = $fresh_site_info['badges'] ?? array();
$fresh_footer_nav = $fresh_site_info['footer_nav'] ?? array();
$fresh_socials    = $fresh_site_info['socials'] ?? array();
$fresh_contacts   = array(
	array(
		'key'   => 'phone',
		'icon'  => 'phone',
		'label' => $fresh_site_info['phone_label'] ?? __( 'Kontak', 'fresh-consultant' ),
		'value' => $fresh_site_info['phone'] ?? '',
		'href'  => $fresh_site_info['phone_href'] ?? '#',
	),
	array(
		'key'   => 'email',
		'icon'  => 'mail',
		'label' => $fresh_site_info['email_label'] ?? __( 'Email', 'fresh-consultant' ),
		'value' => $fresh_site_info['email'] ?? '',
		'href'  => $fresh_site_info['email_href'] ?? '#',
	),
);
?>
<footer class="site-footer">
	<div class="container site-footer__inner">
		<div class="site-footer__brand">
			<?php
			get_template_part(
				'template-parts/global/logo',
				null,
				array(
					'variant' => 'light',
					'context' => 'footer',
				)
			);
			?>
		</div>
		<div class="site-footer__company">
			<?php echo esc_html( $fresh_site_info['company_name'] ?? '' ); ?>
		</div>
		<address class="site-footer__address">
			<?php echo esc_html( $fresh_site_info['address'] ?? '' ); ?>
		</address>

		<div class="site-footer__badge-label site-footer__badge-label--registered">
			<?php echo esc_html( $fresh_site_info['registered_label'] ?? '' ); ?>
		</div>
		<div class="site-footer__badge-label site-footer__badge-label--certified">
			<?php echo esc_html( $fresh_site_info['certified_label'] ?? '' ); ?>
		</div>

		<?php if ( ! empty( $fresh_badges['registered'] ) ) : ?>
			<div class="site-footer__badges site-footer__badges--registered">
				<?php foreach ( $fresh_badges['registered'] as $fresh_badge ) : ?>
					<span class="site-footer__badge site-footer__badge--alpk3">
						<img
							src="<?php echo esc_url( $fresh_badge['image'] ); ?>"
							alt="<?php echo esc_attr( $fresh_badge['label'] ); ?>"
							width="<?php echo esc_attr( (string) $fresh_badge['width'] ); ?>"
							height="<?php echo esc_attr( (string) $fresh_badge['height'] ); ?>"
							loading="lazy"
						>
					</span>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<?php if ( ! empty( $fresh_badges['certified'] ) ) : ?>
			<div class="site-footer__badges site-footer__badges--certified">
				<?php foreach ( $fresh_badges['certified'] as $fresh_badge ) : ?>
					<span class="site-footer__badge site-footer__badge--iso">
						<img
							src="<?php echo esc_url( $fresh_badge['image'] ); ?>"
							alt="<?php echo esc_attr( $fresh_badge['label'] ); ?>"
							width="<?php echo esc_attr( (string) $fresh_badge['width'] ); ?>"
							height="<?php echo esc_attr( (string) $fresh_badge['height'] ); ?>"
							loading="lazy"
						>
					</span>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<div class="site-footer__nav">
			<h2 class="site-footer__heading"><?php echo esc_html( $fresh_site_info['footer_nav_title'] ?? '' ); ?></h2>
			<ul class="site-footer__nav-list">
				<?php foreach ( $fresh_footer_nav as $fresh_nav_item ) : ?>
					<li class="site-footer__nav-item">
						<a class="site-footer__nav-link" href="<?php echo esc_url( $fresh_nav_item['url'] ); ?>">
							<?php echo esc_html( $fresh_nav_item['label'] ); ?>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>

		<div class="site-footer__help">
			<h2 class="site-footer__heading"><?php echo esc_html( $fresh_site_info['footer_help_title'] ?? '' ); ?></h2>
			<div class="site-footer__contacts">
				<?php foreach ( $fresh_contacts as $fresh_contact ) : ?>
					<div class="site-footer__contact site-footer__contact--<?php echo esc_attr( $fresh_contact['key'] ); ?>">
						<span class="site-footer__contact-icon">
							<?php fresh_icon( $fresh_contact['icon'] ); ?>
						</span>
						<div class="site-footer__contact-body">
							<strong class="site-footer__contact-label"><?php echo esc_html( $fresh_contact['label'] ); ?></strong>
							<a class="site-footer__contact-value" href="<?php echo esc_url( $fresh_contact['href'] ); ?>">
								<?php echo esc_html( $fresh_contact['value'] ); ?>
							</a>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>

		<div class="site-footer__divider" aria-hidden="true"></div>
		<div class="site-footer__copyright">
			<?php echo esc_html( $fresh_site_info['copyright'] ?? '' ); ?>
		</div>

		<?php if ( ! empty( $fresh_socials ) ) : ?>
			<div class="site-footer__socials">
				<?php foreach ( $fresh_socials as $fresh_social ) : ?>
					<a
						class="site-footer__social-link"
						href="<?php echo esc_url( $fresh_social['url'] ); ?>"
						aria-label="<?php echo esc_attr( $fresh_social['label'] ); ?>"
					>
						<?php fresh_icon( $fresh_social['icon'] ); ?>
					</a>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</footer>
<?php
get_template_part( 'template-parts/global/icon-sprite' );
wp_footer();
?>
</body>
</html>
