<?php
/**
 * Site footer, floating WhatsApp button and closing markup.
 *
 * @package StolenYouth
 */

$sy_whatsapp = sy_whatsapp_url();
$sy_socials  = sy_social_links();
$sy_email    = sy_mod( 'sy_store_email' );
$sy_phone    = sy_mod( 'sy_store_phone' );
$sy_address  = sy_mod( 'sy_store_address' );
$sy_shop     = sy_shop_url();
?>
<footer class="sy-footer">
	<div class="sy-container">
		<div class="sy-footer__grid">

			<div class="sy-footer__brand">
				<p class="sy-footer__heading"><?php bloginfo( 'name' ); ?></p>
				<p>
					<?php esc_html_e( 'Premium streetwear from South Africa. Limited drops, heavyweight fabrics, no compromises.', 'stolen-youth' ); ?>
				</p>

				<?php if ( $sy_socials ) : ?>
					<div class="sy-footer__socials">
						<?php foreach ( $sy_socials as $sy_social ) : ?>
							<a href="<?php echo esc_url( $sy_social['url'] ); ?>" target="_blank" rel="noopener noreferrer">
								<?php echo esc_html( $sy_social['label'] ); ?>
							</a>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>

			<div>
				<p class="sy-footer__heading"><?php esc_html_e( 'Shop', 'stolen-youth' ); ?></p>
				<ul>
					<li><a href="<?php echo esc_url( $sy_shop ); ?>"><?php esc_html_e( 'All products', 'stolen-youth' ); ?></a></li>
					<li><a href="<?php echo esc_url( add_query_arg( 'orderby', 'date', $sy_shop ) ); ?>"><?php esc_html_e( 'New arrivals', 'stolen-youth' ); ?></a></li>
					<li><a href="<?php echo esc_url( add_query_arg( 'orderby', 'popularity', $sy_shop ) ); ?>"><?php esc_html_e( 'Best sellers', 'stolen-youth' ); ?></a></li>
					<li><a href="<?php echo esc_url( add_query_arg( 'on_sale', '1', $sy_shop ) ); ?>"><?php esc_html_e( 'Sale', 'stolen-youth' ); ?></a></li>
				</ul>
			</div>

			<div>
				<p class="sy-footer__heading"><?php esc_html_e( 'Help', 'stolen-youth' ); ?></p>
				<ul>
					<li><a href="<?php echo esc_url( home_url( '/delivery/' ) ); ?>"><?php esc_html_e( 'Delivery', 'stolen-youth' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/returns/' ) ); ?>"><?php esc_html_e( 'Returns', 'stolen-youth' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/privacy/' ) ); ?>"><?php esc_html_e( 'Privacy policy', 'stolen-youth' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/terms/' ) ); ?>"><?php esc_html_e( 'Terms & conditions', 'stolen-youth' ); ?></a></li>
				</ul>
			</div>

			<div>
				<p class="sy-footer__heading"><?php esc_html_e( 'Contact', 'stolen-youth' ); ?></p>
				<ul>
					<?php if ( $sy_email ) : ?>
						<li><a href="mailto:<?php echo esc_attr( antispambot( $sy_email ) ); ?>"><?php echo esc_html( antispambot( $sy_email ) ); ?></a></li>
					<?php endif; ?>

					<?php if ( $sy_phone ) : ?>
						<li><a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $sy_phone ) ); ?>"><?php echo esc_html( $sy_phone ); ?></a></li>
					<?php endif; ?>

					<?php if ( $sy_address ) : ?>
						<li><?php echo esc_html( $sy_address ); ?></li>
					<?php endif; ?>

					<li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Contact form', 'stolen-youth' ); ?></a></li>
				</ul>
			</div>

		</div>

		<div class="sy-footer__bottom">
			<span>
				<?php
				printf(
					/* translators: %s: current year. */
					esc_html__( '© %s Stolen Youth. All rights reserved.', 'stolen-youth' ),
					esc_html( wp_date( 'Y' ) )
				);
				?>
			</span>
			<span><?php esc_html_e( 'Demo storefront — payments are not live.', 'stolen-youth' ); ?></span>
		</div>
	</div>
</footer>

<?php if ( $sy_whatsapp ) : ?>
	<a class="sy-whatsapp" href="<?php echo esc_url( $sy_whatsapp ); ?>" target="_blank" rel="noopener noreferrer">
		<?php esc_html_e( 'WhatsApp us', 'stolen-youth' ); ?>
	</a>
<?php endif; ?>

<?php wp_footer(); ?>
</body>
</html>
