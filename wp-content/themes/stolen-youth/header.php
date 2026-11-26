<?php
/**
 * Site header: announcement bar, wordmark, navigation and cart.
 *
 * @package StolenYouth
 */

$sy_announcement = sy_mod( 'sy_announcement_text' );
$sy_brand        = trim( get_bloginfo( 'name' ) );
$sy_brand_words  = preg_split( '/\s+/', $sy_brand );
$sy_brand_last   = count( $sy_brand_words ) > 1 ? array_pop( $sy_brand_words ) : '';
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="sy-screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'stolen-youth' ); ?></a>

<?php if ( $sy_announcement ) : ?>
	<div class="sy-announcement"><?php echo esc_html( $sy_announcement ); ?></div>
<?php endif; ?>

<header class="sy-header">
	<div class="sy-container sy-header__inner">

		<?php if ( has_custom_logo() ) : ?>
			<?php the_custom_logo(); ?>
		<?php else : ?>
			<a class="sy-wordmark" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
				<?php
				echo esc_html( $sy_brand_words ? implode( ' ', $sy_brand_words ) : $sy_brand );

				if ( $sy_brand_last ) {
					echo ' <span>' . esc_html( $sy_brand_last ) . '</span>';
				}
				?>
			</a>
		<?php endif; ?>

		<button class="sy-nav-toggle" type="button" aria-controls="sy-primary-nav" aria-expanded="false">
			<?php esc_html_e( 'Menu', 'stolen-youth' ); ?>
		</button>

		<nav class="sy-nav" id="sy-primary-nav" aria-label="<?php esc_attr_e( 'Primary', 'stolen-youth' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => '',
					'depth'          => 1,
					'fallback_cb'    => 'sy_nav_fallback',
				)
			);
			?>
		</nav>

		<div class="sy-header__tools">
			<a class="sy-tool sy-tool--secondary" href="<?php echo esc_url( home_url( '/?s=' ) ); ?>">
				<?php esc_html_e( 'Search', 'stolen-youth' ); ?>
			</a>
			<a class="sy-tool sy-tool--secondary" href="<?php echo esc_url( sy_account_url() ); ?>">
				<?php esc_html_e( 'Account', 'stolen-youth' ); ?>
			</a>
			<a class="sy-tool" href="<?php echo esc_url( sy_cart_url() ); ?>">
				<?php esc_html_e( 'Cart', 'stolen-youth' ); ?>
				<span class="sy-cart-count"><?php echo esc_html( sy_cart_count() ); ?></span>
			</a>
		</div>

	</div>
</header>
