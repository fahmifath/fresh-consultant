<?php
/**
 * Global primary navigation component.
 *
 * Uses the assigned WordPress 'primary' menu when configured, falling back to
 * structured navigation items from fresh_get_site_info().
 *
 * @package Fresh_Consultant
 */

defined( 'ABSPATH' ) || exit;
?>
<nav class="site-nav" id="site-primary-nav" aria-label="<?php echo esc_attr__( 'Navigasi Utama', 'fresh-consultant' ); ?>">
	<?php
	if ( has_nav_menu( 'primary' ) ) {
		wp_nav_menu(
			array(
				'theme_location' => 'primary',
				'container'      => false,
				'menu_class'     => 'site-nav__list',
				'fallback_cb'    => false,
				'depth'          => 2,
			)
		);
	} else {
		$fresh_site_info = fresh_get_site_info();
		$fresh_nav_items = $fresh_site_info['primary_nav'] ?? array();
		?>
		<ul class="site-nav__list">
			<?php foreach ( $fresh_nav_items as $fresh_item ) : ?>
				<?php $fresh_has_children = ! empty( $fresh_item['children'] ); ?>
				<li class="site-nav__item<?php echo $fresh_has_children ? ' site-nav__item--has-children' : ''; ?>">
					<a
						class="site-nav__link"
						href="<?php echo esc_url( $fresh_item['url'] ); ?>"
						<?php if ( $fresh_has_children ) : ?>
							aria-haspopup="true"
							aria-expanded="false"
						<?php endif; ?>
					>
						<span><?php echo esc_html( $fresh_item['label'] ); ?></span>
						<?php if ( $fresh_has_children ) : ?>
							<?php fresh_icon( 'chevron', array( 'class' => 'site-nav__chevron' ) ); ?>
						<?php endif; ?>
					</a>
					<?php if ( $fresh_has_children ) : ?>
						<ul class="site-nav__dropdown">
							<?php foreach ( $fresh_item['children'] as $fresh_child ) : ?>
								<li class="site-nav__dropdown-item">
									<a class="site-nav__dropdown-link" href="<?php echo esc_url( $fresh_child['url'] ); ?>">
										<?php echo esc_html( $fresh_child['label'] ); ?>
									</a>
								</li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
				</li>
			<?php endforeach; ?>
		</ul>
	<?php } ?>
</nav>
