<?php
/**
 * Front page: hero, collections, product drops, promo, brand story, newsletter.
 *
 * Product sections fall back to clearly labelled sample products when
 * WooCommerce is inactive or has no published products yet.
 *
 * @package StolenYouth
 */

get_header();

$sy_hero_id  = absint( get_theme_mod( 'sy_hero_image' ) );
$sy_title    = trim( sy_mod( 'sy_hero_title', __( 'Stolen Youth', 'stolen-youth' ) ) );
$sy_words    = preg_split( '/\s+/', $sy_title );
$sy_last     = array_pop( $sy_words );
$sy_lead     = sy_mod( 'sy_hero_lead' );
$sy_demo     = ! sy_is_woocommerce_active();
$sy_shop_url = sy_shop_url();
?>
<main id="primary" class="sy-main">

	<section class="sy-hero">
		<?php if ( $sy_hero_id ) : ?>
			<div class="sy-hero__media">
				<?php echo wp_get_attachment_image( $sy_hero_id, 'full', false, array( 'loading' => 'eager' ) ); ?>
			</div>
		<?php endif; ?>

		<div class="sy-container sy-hero__inner">
			<p class="sy-kicker"><?php echo esc_html( sy_mod( 'sy_hero_kicker' ) ); ?></p>

			<h1 class="sy-hero__title">
				<?php if ( $sy_words ) : ?>
					<?php echo esc_html( implode( ' ', $sy_words ) ); ?>
				<?php endif; ?>
				<em><?php echo esc_html( $sy_last ); ?></em>
			</h1>

			<?php if ( $sy_lead ) : ?>
				<p class="sy-hero__lead"><?php echo esc_html( $sy_lead ); ?></p>
			<?php endif; ?>

			<div class="sy-hero__actions">
				<a class="sy-btn" href="<?php echo esc_url( $sy_shop_url ); ?>">
					<?php esc_html_e( 'Shop now', 'stolen-youth' ); ?>
				</a>
				<a class="sy-btn sy-btn--ghost" href="<?php echo esc_url( home_url( '/collections/' ) ); ?>">
					<?php esc_html_e( 'View collections', 'stolen-youth' ); ?>
				</a>
			</div>
		</div>
	</section>

	<?php
	$sy_collections = array(
		array(
			'label' => __( 'Drop 01', 'stolen-youth' ),
			'title' => __( 'Tees', 'stolen-youth' ),
			'count' => __( 'Oversized · Boxy fits', 'stolen-youth' ),
			'slug'  => 't-shirts',
		),
		array(
			'label' => __( 'Drop 02', 'stolen-youth' ),
			'title' => __( 'Hoodies', 'stolen-youth' ),
			'count' => __( 'Heavyweight · Fleece', 'stolen-youth' ),
			'slug'  => 'hoodies',
		),
		array(
			'label' => __( 'Drop 03', 'stolen-youth' ),
			'title' => __( 'Accessories', 'stolen-youth' ),
			'count' => __( 'Caps · Bags · Essentials', 'stolen-youth' ),
			'slug'  => 'accessories',
		),
	);
	?>

	<section class="sy-section">
		<div class="sy-container">
			<div class="sy-section__head">
				<h2 class="sy-section__title"><?php esc_html_e( 'Featured collections', 'stolen-youth' ); ?></h2>
				<a class="sy-section__link" href="<?php echo esc_url( $sy_shop_url ); ?>">
					<?php esc_html_e( 'View all', 'stolen-youth' ); ?>
				</a>
			</div>

			<div class="sy-collections">
				<?php foreach ( $sy_collections as $sy_collection ) : ?>
					<a class="sy-collection" href="<?php echo esc_url( add_query_arg( 'product_cat', $sy_collection['slug'], $sy_shop_url ) ); ?>">
						<span>
							<span class="sy-collection__label"><?php echo esc_html( $sy_collection['label'] ); ?></span>
							<span class="sy-collection__title"><?php echo esc_html( $sy_collection['title'] ); ?></span>
							<span class="sy-collection__count"><?php echo esc_html( $sy_collection['count'] ); ?></span>
						</span>
					</a>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section class="sy-section">
		<div class="sy-container">
			<div class="sy-section__head">
				<h2 class="sy-section__title"><?php esc_html_e( 'New arrivals', 'stolen-youth' ); ?></h2>
				<a class="sy-section__link" href="<?php echo esc_url( add_query_arg( 'orderby', 'date', $sy_shop_url ) ); ?>">
					<?php esc_html_e( 'Shop new in', 'stolen-youth' ); ?>
				</a>
			</div>

			<?php if ( $sy_demo ) : ?>
				<p class="sy-notice">
					<?php esc_html_e( 'WooCommerce is not active, so sample products are shown. Prices and stock are demo data until products are published in WooCommerce.', 'stolen-youth' ); ?>
				</p>
			<?php endif; ?>

			<div class="sy-grid">
				<?php
				foreach ( sy_front_page_products( array( 'limit' => 4, 'orderby' => 'date' ) ) as $sy_product ) {
					sy_product_card( $sy_product );
				}
				?>
			</div>
		</div>
	</section>

	<section class="sy-section">
		<div class="sy-container">
			<div class="sy-section__head">
				<h2 class="sy-section__title"><?php esc_html_e( 'Best sellers', 'stolen-youth' ); ?></h2>
				<a class="sy-section__link" href="<?php echo esc_url( add_query_arg( 'orderby', 'popularity', $sy_shop_url ) ); ?>">
					<?php esc_html_e( 'Shop best sellers', 'stolen-youth' ); ?>
				</a>
			</div>

			<div class="sy-grid">
				<?php
				foreach ( sy_front_page_products( array( 'limit' => 4, 'orderby' => 'popularity', 'offset' => 2 ) ) as $sy_product ) {
					sy_product_card( $sy_product );
				}
				?>
			</div>
		</div>
	</section>

	<section class="sy-promo">
		<div class="sy-container sy-promo__inner">
			<div>
				<h2 class="sy-promo__title">
					<?php esc_html_e( 'Mid-season', 'stolen-youth' ); ?><br>
					<span><?php esc_html_e( 'sale', 'stolen-youth' ); ?></span>
				</h2>
				<p class="sy-promo__text">
					<?php esc_html_e( 'Selected tees and hoodies reduced while stock lasts. Local delivery across South Africa.', 'stolen-youth' ); ?>
				</p>
			</div>
			<a class="sy-btn" href="<?php echo esc_url( add_query_arg( 'on_sale', '1', $sy_shop_url ) ); ?>">
				<?php esc_html_e( 'Shop the sale', 'stolen-youth' ); ?>
			</a>
		</div>
	</section>

	<section class="sy-section sy-section--cream">
		<div class="sy-container sy-story">
			<div>
				<p class="sy-kicker"><?php esc_html_e( 'The brand', 'stolen-youth' ); ?></p>
				<h2 class="sy-story__title"><?php esc_html_e( 'Built for the bold', 'stolen-youth' ); ?></h2>
				<div class="sy-story__body">
					<p>
						<?php esc_html_e( 'Stolen Youth is a South African streetwear label creating heavyweight, limited-run pieces for people who refuse to blend in. Every drop is designed around bold silhouettes, honest materials and a look that only belongs to the wearer.', 'stolen-youth' ); ?>
					</p>
					<p>
						<?php esc_html_e( 'Placeholder brand story — replace with the client-approved copy before launch.', 'stolen-youth' ); ?>
					</p>
				</div>
				<a class="sy-btn sy-btn--ghost" href="<?php echo esc_url( home_url( '/about/' ) ); ?>">
					<?php esc_html_e( 'About us', 'stolen-youth' ); ?>
				</a>
			</div>
			<div class="sy-story__panel">
				<blockquote>
					<?php esc_html_e( 'Streetwear is not a uniform. It is a statement.', 'stolen-youth' ); ?>
				</blockquote>
			</div>
		</div>
	</section>

	<section class="sy-newsletter" id="newsletter">
		<div class="sy-container">
			<h2 class="sy-newsletter__title"><?php esc_html_e( 'Join the drop list', 'stolen-youth' ); ?></h2>
			<p class="sy-newsletter__text">
				<?php esc_html_e( 'Be first to know when a new collection lands. No spam, only releases.', 'stolen-youth' ); ?>
			</p>

			<form class="sy-newsletter__form" action="<?php echo esc_url( home_url( '/#newsletter' ) ); ?>" method="post">
				<label class="sy-screen-reader-text" for="sy-newsletter-email">
					<?php esc_html_e( 'Email address', 'stolen-youth' ); ?>
				</label>
				<input class="sy-field" id="sy-newsletter-email" name="sy_newsletter_email" type="email" placeholder="<?php esc_attr_e( 'Email address', 'stolen-youth' ); ?>" required>
				<button class="sy-btn" type="submit"><?php esc_html_e( 'Subscribe', 'stolen-youth' ); ?></button>
			</form>

			<p class="sy-newsletter__note">
				<?php esc_html_e( 'Demo form — no newsletter provider is connected yet.', 'stolen-youth' ); ?>
			</p>
		</div>
	</section>

</main>

<?php
get_footer();
